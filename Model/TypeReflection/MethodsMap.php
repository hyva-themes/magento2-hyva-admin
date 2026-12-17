<?php declare(strict_types=1);

namespace Hyva\Admin\Model\TypeReflection;

use Laminas\Code\Reflection\ParameterReflection;
use function array_column as pick;
use function array_combine as zip;
use function array_filter as filter;
use function array_keys as keys;
use function array_map as map;
use function array_merge as merge;
use function array_reduce as reduce;
use function array_slice as slice;
use function array_values as values;

use Laminas\Code\Reflection\ClassReflection;
use Laminas\Code\Reflection\DocBlock\Tag\MethodTag;
use Laminas\Code\Reflection\DocBlock\Tag\ReturnTag;
use Laminas\Code\Reflection\MethodReflection;
use Magento\Framework\Reflection\FieldNamer;

/**
 * This class is different from \Magento\Framework\Reflection\MethodsMap in several ways
 *
 * - Doesn't throw exceptions for missing return type phpdoc annotations
 * - Reads return types from method signatures
 * - attempts to return annotated type[] array return types when the signature return type is array
 * - qualifies relative namespaces in return annotations
 */
class MethodsMap
{
    /**
     * @var FieldNamer
     */
    private $fieldNamer;

    /**
     * @var array
     */
    private $memoizedMethodMaps = [];

    /**
     * @var array
     */
    private $memoizedParameterTypes = [];

    /**
     * @var NamespaceMapper
     */
    private $namespaceMapper;

    /**
     * Initialize the instance
     *
     * @param FieldNamer $fieldNamer
     * @param NamespaceMapper $namespaceMapper
     */
    public function __construct(FieldNamer $fieldNamer, NamespaceMapper $namespaceMapper)
    {
        $this->fieldNamer      = $fieldNamer;
        $this->namespaceMapper = $namespaceMapper;
    }

    /**
     * Return map of method name => return type for given type.
     *
     * The map includes annotated methods from the types PHPDoc block.
     * If a methods return type is unspecified, the map value is null.
     *
     * @param string $type
     */
    public function getMethodsReturnTypeMap(string $type): array
    {
        $this->initMethodMapForType($type);
        return zip(keys($this->memoizedMethodMaps[$type]), pick($this->memoizedMethodMaps[$type], 'return'));
    }

    /**
     * Init method map for type
     *
     * @param string $type
     */
    private function initMethodMapForType(string $type): void
    {
        if (!isset($this->memoizedMethodMaps[$type])) {
            $this->memoizedMethodMaps[$type] = $this->buildMethodMap($type);
        }
    }

    /**
     * Get method return type
     *
     * @param string $type
     * @param string $methodName
     */
    public function getMethodReturnType(string $type, string $methodName): ?string
    {
        return $this->getMethodsReturnTypeMap($type)[$methodName] ?? null;
    }

    /**
     * Is method valid getter
     *
     * @param string $type
     * @param string $methodName
     */
    public function isMethodValidGetter(string $type, string $methodName): bool
    {
        $this->initMethodMapForType($type);
        $methodInfo = $this->memoizedMethodMaps[$type][$methodName] ?? false;
        return $methodInfo &&
            $methodInfo['return'] !== 'void' &&
            $methodInfo['parameterCount'] === 0 &&
            $this->fieldNamer->getFieldNameForMethodName($methodName);
    }

    /**
     * Is method valid setter
     *
     * @param string $type
     * @param string $methodName
     */
    public function isMethodValidSetter(string $type, string $methodName): bool
    {
        $this->initMethodMapForType($type);
        $methodInfo = $this->memoizedMethodMaps[$type][$methodName] ?? false;
        // TODO: ignore optional parameters in parameter count validation
        return $methodInfo &&
            $methodInfo['parameterCount'] === 1 &&
            substr($methodName, 0, 3) === 'set' &&
            strlen($methodName) > 4;
    }

    /**
     * Build method map
     *
     * @param string $type
     */
    private function buildMethodMap(string $type): array
    {
        $class             = new ClassReflection($type);
        $realMethods       = $this->getRealMethods($class);
        $annotationMethods = $this->getAnnotationMethods($class);

        return merge([], $realMethods, $annotationMethods);
    }

    /**
     * Get annotation methods
     *
     * @param ClassReflection $class
     */
    private function getAnnotationMethods(ClassReflection $class): array
    {
        $methodAnnotations = $class->getDocBlock() ? $class->getDocBlock()->getTags('method') : [];
        // Methods annotations with params are returned as instances with a null method name, which we can ignore
        // because in the end we are only interested in getters without parameters.
        $methodsWithName = filter($methodAnnotations, function (MethodTag $method): bool {
            return (bool) $method->getMethodName();
        });

        return reduce($methodsWithName, function (array $map, MethodTag $tag) use ($class): array {
            $type = $this->reduceToSingleType($tag->getTypes());
            $type = $this->qualifyNamespace($type, $class);

            return merge($map, [rtrim($tag->getMethodName(), '()') => ['return' => $type, 'parameterCount' => 0]]);
        }, []);
    }

    /**
     * Reduce to single type
     *
     * @param array $returnTypes
     * @param string|null $default
     */
    private function reduceToSingleType(array $returnTypes, ?string $default = 'mixed'): ?string
    {
        return count($returnTypes) === 1 && $returnTypes[0] === 'null'
            ? 'void'
            : values(filter($returnTypes, function (string $type): bool {
                return $type !== 'null';
            }))[0] ?? $default;
    }

    /**
     * Get real methods
     *
     * @param ClassReflection $class
     */
    private function getRealMethods(ClassReflection $class): array
    {
        $publicMethods = $class->getMethods(\ReflectionMethod::IS_PUBLIC);

        return reduce($publicMethods, function (array $map, MethodReflection $method) use ($class): array {
            $returnType = $this->determineReturnType($method);
            $methodInfo = ['return' => $returnType ?? 'mixed', 'parameterCount' => $method->getNumberOfParameters()];
            return merge($map, [$method->getName() => $methodInfo]);
        }, []);
    }

    /**
     * Determine return type
     *
     * @param MethodReflection $method
     */
    private function determineReturnType(MethodReflection $method): ?string
    {
        return $this->getMethodSignatureReturnType($method) ?? $this->getAnnotatedReturnType($method);
    }

    /**
     * Get method signature return type
     *
     * @param MethodReflection $method
     */
    private function getMethodSignatureReturnType(MethodReflection $method): ?string
    {
        $type = $this->reflectionTypeToString($method->getReturnType());
        if ($type) {
            return $type === 'array' ? $this->getAnnotatedArrayType($method) : $type;
        }
        return null;
    }

    /**
     * Union and intersection types (PHP 8.0+) don't have a single type name.
     *
     * They are reduced to their first non-null member type, the same way union types in annotations are handled.
     *
     * @param \ReflectionType|null $type
     */
    private function reflectionTypeToString(?\ReflectionType $type): ?string
    {
        if ($type instanceof \ReflectionNamedType) {
            return $type->getName();
        }
        if ($type && method_exists($type, 'getTypes')) {
            $typeNames = map(function (\ReflectionType $memberType): string {
                return $this->reflectionTypeToString($memberType) ?? 'mixed';
            }, $type->getTypes());
            return $this->reduceToSingleType($typeNames, null);
        }
        return null;
    }

    /**
     * Detect parameter type
     *
     * @param ParameterReflection $parameter
     */
    private function detectParameterType(ParameterReflection $parameter): ?string
    {
        $type = $parameter->getType();

        // ParameterReflection::detectType() only supports named types
        return $type && !($type instanceof \ReflectionNamedType)
            ? $this->reflectionTypeToString($type)
            : $parameter->detectType();
    }

    /**
     * Get annotated array type
     *
     * @param MethodReflection $method
     */
    private function getAnnotatedArrayType(MethodReflection $method): string
    {
        $annotatedReturnType = $this->getAnnotatedReturnType($method);

        return $annotatedReturnType && substr($annotatedReturnType, -2) === '[]'
            ? $annotatedReturnType
            : 'mixed[]';
    }

    /**
     * Get annotated return type
     *
     * @param MethodReflection|null $method
     */
    private function getAnnotatedReturnType(?MethodReflection $method): ?string
    {
        if (!$method) {
            return null;
        }
        $returnType = $this->readAnnotatedReturnTypeFromMethod($method)
            ?? $this->getAnnotatedReturnType($this->getParentReflectionMethod($method));
        return $returnType
            ? $this->qualifyNamespace($returnType, $method->getDeclaringClass())
            : null;
    }

    /**
     * Get parent reflection method
     *
     * @param MethodReflection $method
     */
    private function getParentReflectionMethod(MethodReflection $method): ?MethodReflection
    {
        $parent = $this->determineMethodParent($method);
        return $parent && $parent->hasMethod($method->getName())
            ? $parent->getMethod($method->getName())
            : null;
    }

    /**
     * Determine method parent
     *
     * @param MethodReflection $method
     */
    private function determineMethodParent(MethodReflection $method): ?ClassReflection
    {
        return $method->getDeclaringClass()->getParentClass() ?: $this->findInterfaceForMethod($method);
    }

    /**
     * Find interface for method
     *
     * @param MethodReflection $method
     */
    private function findInterfaceForMethod(MethodReflection $method): ?ClassReflection
    {
        return values(filter(
            $method->getDeclaringClass()->getInterfaces(),
            function (ClassReflection $interface) use ($method): bool {
                return $interface->hasMethod($method->getName());
            }
        ))[0] ?? null;
    }

    /**
     * Read annotated return type from method
     *
     * @param MethodReflection $method
     */
    private function readAnnotatedReturnTypeFromMethod(MethodReflection $method): ?string
    {
        return ($tag = $this->getLastReturnTypeAnnotation($method))
            ? $this->reduceToSingleType($tag->getTypes())
            : null;
    }

    /**
     * Get last return type annotation
     *
     * @param MethodReflection $method
     */
    private function getLastReturnTypeAnnotation(MethodReflection $method): ?ReturnTag
    {
        return ($method->getDocBlock() && ($tags = $method->getDocBlock()->getTags('return')))
            ? slice(values($tags), -1)[0]
            : null;
    }

    /**
     * Is qualified type name
     *
     * @param string|null $type
     */
    private function isQualifiedTypeName(?string $type): bool
    {
        $nonArrayType = rtrim((string) $type, '[]');
        $pseudoTypes  = ['string', 'int', 'resource', 'null', 'void', 'decimal', 'float', 'bool', 'array', 'mixed'];
        return in_array($nonArrayType, $pseudoTypes) || class_exists($nonArrayType) || interface_exists($nonArrayType);
    }

    /**
     * Qualify namespace
     *
     * @param string|null $type
     * @param ClassReflection $class
     */
    private function qualifyNamespace(?string $type, ClassReflection $class): string
    {
        return $this->isQualifiedTypeName($type)
            ? $type
            : $this->namespaceMapper->forFile($class->getFileName())->qualify($type);
    }

    /**
     * Get real method parameters
     *
     * @param string $type
     * @param string $method
     */
    public function getRealMethodParameters(string $type, string $method): array
    {
        return map(function (array $p): ?string {
            return $p['type'];
        }, $this->getRealMethodParametersMap($type, $method));
    }

    /**
     * Get real method parameters map
     *
     * @param string $type
     * @param string $method
     */
    private function getRealMethodParametersMap(string $type, string $method): array
    {
        if (!isset($this->memoizedParameterTypes[$type][$method])) {
            $this->memoizedParameterTypes[$type][$method] = $this->buildRealMethodParametersMap($type, $method);
        }
        return $this->memoizedParameterTypes[$type][$method];
    }

    /**
     * Build real method parameters map
     *
     * @param string $type
     * @param string $method
     */
    private function buildRealMethodParametersMap(string $type, string $method): array
    {
        $class      = new ClassReflection($type);
        $parameters = $class->getMethod($method)->getParameters();
        return reduce($parameters, function (array $map, ParameterReflection $p) use ($class, $method): array {
            $paramType = $this->detectParameterType($p)
                ?? $this->reflectParamType($class->getParentClass() ?: null, $method, $p->getName());

            $map[$p->getName()] = [
                'type'       => $paramType ? $this->qualifyNamespace($paramType, $class) : null,
                'default'    => $p->isDefaultValueAvailable() ? $p->getDefaultValue() : null,
                'hasDefault' => $p->isDefaultValueAvailable(),
            ];
            return $map;
        }, []);
    }

    /**
     * Reflect param type
     *
     * @param ClassReflection|null $class
     * @param string $methodName
     * @param string $paramName
     */
    private function reflectParamType(?ClassReflection $class, string $methodName, string $paramName): ?string
    {
        if (!$class || !$class->hasMethod($methodName)) {
            return null;
        }
        $method              = $class->getMethod($methodName);
        $parent              = $class->getParentClass();
        $isMatchingParameter = function (ParameterReflection $p) use ($paramName): bool {
            return $p->getName() === $paramName;
        };
        /** @var ParameterReflection $parameter */
        $parameter = values(filter($method->getParameters(), $isMatchingParameter))[0] ?? null;
        return $parameter
            ? ($this->detectParameterType($parameter)
                ?? $this->reflectParamType($parent ?: null, $methodName, $paramName))
            : null;
    }

    /**
     * Get parameter type
     *
     * @param mixed $type
     * @param mixed $method
     * @param string $parameterName
     */
    public function getParameterType($type, $method, string $parameterName): ?string
    {
        $parameters = $this->getRealMethodParameters($type, $method);
        return $parameters[$parameterName] ?? null;
    }

    /**
     * Parameter has default value
     *
     * @param string $type
     * @param string $method
     * @param string $parameter
     */
    public function parameterHasDefaultValue(string $type, string $method, string $parameter): bool
    {
        return $this->getRealMethodParametersMap($type, $method)[$parameter]['hasDefault'] ?? false;
    }

    /**
     * Get parameter default value
     *
     * @param string $type
     * @param string $method
     * @param string $parameter
     */
    public function getParameterDefaultValue(string $type, string $method, string $parameter)
    {
        $map = $this->getRealMethodParametersMap($type, $method);
        return isset($map[$parameter]) ? $map[$parameter]['default'] : null;
    }
}
