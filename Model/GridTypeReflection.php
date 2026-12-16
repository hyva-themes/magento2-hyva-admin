<?php declare(strict_types=1);

namespace Hyva\Admin\Model;

use Hyva\Admin\Api\DataTypeGuesserInterface;
use Hyva\Admin\Model\TypeReflection\MagentoOrmReflection;

use function array_filter as filter;
use function array_merge as merge;
use function array_unique as unique;

class GridTypeReflection
{
    /**
     * @var TypeReflection\CustomAttributesExtractor
     */
    private $customAttributesExtractor;

    /**
     * @var TypeReflection\ExtensionAttributeTypeExtractor
     */
    private $extensionAttributeTypeExtractor;

    /**
     * @var TypeReflection\GetterMethodsExtractor
     */
    private $getterMethodsExtractor;

    /**
     * @var DataTypeGuesserInterface
     */
    private $dataTypeGuesser;

    /**
     * @var MagentoOrmReflection
     */
    private $magentoOrmReflection;

    /**
     * @var TypeReflection\TableColumnExtractor
     */
    private $tableColumnExtractor;

    /**
     * @var string[]
     */
    private $customAttributeKeys = [];

    /**
     * @var string[]
     */
    private $extensionAttributeKeys = [];

    /**
     * @var string[]
     */
    private $getMethodKeys = [];

    /**
     * @var string[]
     */
    private $memoizedColumnTypes = [];

    /**
     * Initialize the instance
     *
     * @param TypeReflection\CustomAttributesExtractor $customAttributesExtractor
     * @param TypeReflection\ExtensionAttributeTypeExtractor $extensionAttributeTypeExtractor
     * @param TypeReflection\GetterMethodsExtractor $getterMethodsExtractor
     * @param TypeReflection\TableColumnExtractor $tableReflection
     * @param DataTypeGuesserInterface $dataTypeGuesser
     * @param MagentoOrmReflection $magentoOrmReflection
     */
    public function __construct(
        TypeReflection\CustomAttributesExtractor $customAttributesExtractor,
        TypeReflection\ExtensionAttributeTypeExtractor $extensionAttributeTypeExtractor,
        TypeReflection\GetterMethodsExtractor $getterMethodsExtractor,
        TypeReflection\TableColumnExtractor $tableReflection,
        DataTypeGuesserInterface $dataTypeGuesser,
        MagentoOrmReflection $magentoOrmReflection
    ) {
        $this->customAttributesExtractor       = $customAttributesExtractor;
        $this->extensionAttributeTypeExtractor = $extensionAttributeTypeExtractor;
        $this->getterMethodsExtractor          = $getterMethodsExtractor;
        $this->tableColumnExtractor            = $tableReflection;
        $this->dataTypeGuesser                 = $dataTypeGuesser;
        $this->magentoOrmReflection            = $magentoOrmReflection;
    }

    /**
     * Get field names
     *
     * @param string $type
     */
    public function getFieldNames(string $type): array
    {
        return unique(merge(
            $this->getCustomAttributeKeys($type),
            $this->getExtensionAttributeKeys($type),
            $this->getGetMethodKeys($type),
            $this->getDbTableColumnKeys($type)
        ));
    }

    /**
     * Get custom attribute keys
     *
     * @param string $type
     */
    private function getCustomAttributeKeys(string $type): array
    {
        if (!isset($this->customAttributeKeys[$type])) {
            $this->customAttributeKeys[$type] = $this->customAttributesExtractor->attributesForTypeAsFieldNames($type);
        }
        return $this->customAttributeKeys[$type];
    }

    /**
     * Get extension attribute keys
     *
     * @param string $type
     */
    private function getExtensionAttributeKeys(string $type): array
    {
        if (!isset($this->extensionAttributeKeys[$type])) {
            $extensionAttributesType             = $this->extensionAttributeTypeExtractor->forType($type);
            $this->extensionAttributeKeys[$type] = $extensionAttributesType
                ? $this->getterMethodsExtractor->fromTypeAsFieldNames($extensionAttributesType)
                : [];
        }
        return $this->extensionAttributeKeys[$type];
    }

    /**
     * Get get method keys
     *
     * @param string $type
     */
    private function getGetMethodKeys(string $type): array
    {
        if (!isset($this->getMethodKeys[$type])) {
            $this->getMethodKeys[$type] = $this->getterMethodsExtractor->fromTypeAsFieldNames($type);
        }
        return $this->getMethodKeys[$type];
    }

    /**
     * Get db table column keys
     *
     * @param string $type
     */
    private function getDbTableColumnKeys(string $type): array
    {
        return $this->tableColumnExtractor->getTableColumns($type);
    }

    /**
     * Is system attribute
     *
     * @param string $type
     * @param string $key
     */
    public function isSystemAttribute(string $type, string $key): bool
    {
        return in_array($key, $this->getGetMethodKeys($type), true);
    }

    /**
     * Is extension attribute
     *
     * @param string $type
     * @param string $key
     */
    public function isExtensionAttribute(string $type, string $key): bool
    {
        return in_array($key, $this->getExtensionAttributeKeys($type), true);
    }

    /**
     * Is custom attribute
     *
     * @param string $type
     * @param string $key
     */
    public function isCustomAttribute(string $type, string $key): bool
    {
        return in_array($key, $this->getCustomAttributeKeys($type), true);
    }

    /**
     * Is table column attribute
     *
     * @param string $type
     * @param string $key
     */
    public function isTableColumnAttribute(string $type, string $key): bool
    {
        return in_array($key, $this->getDbTableColumnKeys($type));
    }

    /**
     * Get column type
     *
     * @param string $phpType
     * @param string $key
     */
    public function getColumnType(string $phpType, string $key): string
    {
        if (!isset($this->memoizedColumnTypes[$phpType][$key])) {
            $this->memoizedColumnTypes[$phpType][$key] = $this->determineColumnType($phpType, $key);
        }
        return $this->memoizedColumnTypes[$phpType][$key];
    }

    /**
     * Determine column type
     *
     * @param string $phpType
     * @param string $key
     */
    private function determineColumnType(string $phpType, string $key): string
    {
        if ($this->isSystemAttribute($phpType, $key)) {
            $columnType = $this->getterMethodsExtractor->getFieldType($phpType, $key);
        } elseif ($this->isExtensionAttribute($phpType, $key)) {
            $columnType = $this->extensionAttributeTypeExtractor->getExtensionAttributeType($phpType, $key);
        } elseif ($this->isCustomAttribute($phpType, $key)) {
            $columnType = $this->customAttributesExtractor->getAttributeBackendType($phpType, $key);
        } elseif ($this->isTableColumnAttribute($phpType, $key)) {
            $columnType = $this->tableColumnExtractor->getColumnType($phpType, $key);
        } else {
            $columnType = 'unknown';
        }
        return $this->dataTypeGuesser->typeToTypeCode($columnType);
    }

    /**
     * Extract value
     *
     * @param string $type
     * @param string $key
     * @param mixed $object
     */
    public function extractValue(string $type, string $key, $object)
    {
        if ($this->isSystemAttribute($type, $key)) {
            $value = $this->getterMethodsExtractor->getValue($object, $key);
        } elseif ($this->isExtensionAttribute($type, $key)) {
            $value = $this->extensionAttributeTypeExtractor->getValue($type, $key, $object);
        } elseif ($this->isCustomAttribute($type, $key)) {
            $value = $this->extractCustomAttributeValue($type, $key, $object);
        } elseif ($this->isTableColumnAttribute($type, $key)) {
            $value = $this->tableColumnExtractor->extractColumnValue($type, $key, $object);
        } else {
            $value = null;
        }
        return $value;
    }

    /**
     * Extract custom attribute value
     *
     * @param string $type
     * @param string $key
     * @param mixed $object
     */
    private function extractCustomAttributeValue(string $type, string $key, $object)
    {
        $value = $this->customAttributesExtractor->getValue($object, $key);
        return $this->getColumnType($type, $key) === 'array' && is_string($value)
            ? explode(',', $value)
            : $value;
    }

    /**
     * Extract label
     *
     * @param string $type
     * @param string $key
     */
    public function extractLabel(string $type, string $key): ?string
    {
        return $this->isCustomAttribute($type, $key)
            ? $this->customAttributesExtractor->getAttributeLabel($type, $key)
            : null;
    }

    /**
     * Extract options
     *
     * @param string $type
     * @param string $key
     */
    public function extractOptions(string $type, string $key): ?array
    {
        return $this->isCustomAttribute($type, $key)
            ? $this->getCustomAttributeOptions($type, $key)
            : null;
    }

    /**
     * Get custom attribute options
     *
     * @param string $type
     * @param string $key
     */
    private function getCustomAttributeOptions(string $type, string $key): ?array
    {
        $options = $this->customAttributesExtractor->getAttributeOptions($type, $key);
        return filter($options, function (array $option) {
            return $option['value'] !== '';
        });
    }

    /**
     * Get id field name
     *
     * @param string $type
     */
    public function getIdFieldName(string $type): ?string
    {
        return $this->magentoOrmReflection->getIdFieldNameForType($type);
    }
}
