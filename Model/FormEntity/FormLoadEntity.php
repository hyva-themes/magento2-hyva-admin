<?php declare(strict_types=1);

namespace Hyva\Admin\Model\FormEntity;

use Hyva\Admin\Model\TypeReflection\ArrayValueExtractor;
use Hyva\Admin\Model\TypeReflection\CustomAttributesExtractor;
use Hyva\Admin\Model\TypeReflection\EavAttributeGroups;
use Hyva\Admin\Model\TypeReflection\ExtensionAttributeTypeExtractor;
use Hyva\Admin\Model\TypeReflection\GetterMethodsExtractor;
use Hyva\Admin\ViewModel\HyvaForm\FormFieldDefinitionInterface;
use Hyva\Admin\ViewModel\HyvaForm\FormFieldDefinitionInterfaceFactory;

use function array_combine as zip;
use function array_map as map;
use function array_merge as merge;

class FormLoadEntity
{
    /**
     * @var mixed
     */
    private $value;

    /**
     * @var string
     */
    private $valueType;

    /**
     * @var array
     */
    private $customAttributes;

    /**
     * @var array
     */
    private $extensionAttributes;

    /**
     * @var array
     */
    private $getterMethodAttributes;

    /**
     * @var array
     */
    private $arrayKeyAttributes;

    /**
     * @var CustomAttributesExtractor
     */
    private $customAttributesExtractor;

    /**
     * @var ExtensionAttributeTypeExtractor
     */
    private $extensionAttributeTypeExtractor;

    /**
     * @var GetterMethodsExtractor
     */
    private $getterMethodsExtractor;

    /**
     * @var ArrayValueExtractor
     */
    private $arrayValueExtractor;

    /**
     * @var EavAttributeGroups
     */
    private $eavAttributeGroups;

    /**
     * @var FormFieldDefinitionInterfaceFactory
     */
    private $formFieldDefinitionFactory;

    /**
     * Initialize the instance
     *
     * @param mixed $value
     * @param string $valueType
     * @param CustomAttributesExtractor $customAttributesExtractor
     * @param ExtensionAttributeTypeExtractor $extensionAttributeTypeExtractor
     * @param GetterMethodsExtractor $getterMethodsExtractor
     * @param ArrayValueExtractor $arrayValueExtractor
     * @param EavAttributeGroups $eavAttributeGroups
     * @param FormFieldDefinitionInterfaceFactory $formFieldDefinitionFactory
     */
    public function __construct(
        $value,
        string $valueType,
        CustomAttributesExtractor $customAttributesExtractor,
        ExtensionAttributeTypeExtractor $extensionAttributeTypeExtractor,
        GetterMethodsExtractor $getterMethodsExtractor,
        ArrayValueExtractor $arrayValueExtractor,
        EavAttributeGroups $eavAttributeGroups,
        FormFieldDefinitionInterfaceFactory $formFieldDefinitionFactory
    ) {
        $this->value                           = $value;
        $this->valueType                       = $valueType;
        $this->customAttributesExtractor       = $customAttributesExtractor;
        $this->extensionAttributeTypeExtractor = $extensionAttributeTypeExtractor;
        $this->getterMethodsExtractor          = $getterMethodsExtractor;
        $this->arrayValueExtractor             = $arrayValueExtractor;
        $this->eavAttributeGroups              = $eavAttributeGroups;
        $this->formFieldDefinitionFactory      = $formFieldDefinitionFactory;
    }

    /**
     * Get value
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * Get field definitions
     *
     * @return FormFieldDefinitionInterface[]
     */
    public function getFieldDefinitions(): array
    {
        $this->initFields();
        $fieldCodes = $this->getFieldCodes();
        return zip($fieldCodes, map([$this, 'buildFieldDefinitionForAttribute'], $fieldCodes));
    }

    /**
     * Build field definition for attribute
     *
     * @param string $code
     */
    private function buildFieldDefinitionForAttribute(string $code): FormFieldDefinitionInterface
    {
        return $this->formFieldDefinitionFactory->create([
            'name'           => $code,
            'options'        => $this->getFieldOptions($code),
            'inputType'      => $this->getFieldInputType($code),
            'groupId'        => $this->getFieldGroup($code),
            'template'       => null,
            'isEnabled'      => true,
            'isExcluded'     => false,
            'valueProcessor' => null,
        ]);
    }

    /**
     * Get field codes
     */
    private function getFieldCodes(): array
    {
        return merge(
            $this->customAttributes,
            $this->extensionAttributes,
            $this->getterMethodAttributes,
            $this->arrayKeyAttributes
        );
    }

    /**
     * Get extension attributes as field names
     */
    private function getExtensionAttributesAsFieldNames(): array
    {
        $extensionAttributesType = $this->extensionAttributeTypeExtractor->forType($this->valueType);
        return $extensionAttributesType
            ? $this->getterMethodsExtractor->fromTypeAsFieldNames($extensionAttributesType)
            : [];
    }

    /**
     * Get field options
     *
     * @param string $code
     */
    private function getFieldOptions(string $code): ?array
    {
        return $this->isCustomAttribute($code)
            ? $this->customAttributesExtractor->getAttributeOptions($this->valueType, $code)
            : null;
    }

    /**
     * Get field input type
     *
     * @param string $code
     */
    private function getFieldInputType(string $code): ?string
    {
        return $this->isCustomAttribute($code)
            ? $this->customAttributesExtractor->getAttributeInputType($this->valueType, $code)
            : null;
    }

    /**
     * Get field group
     *
     * @param string $code
     */
    private function getFieldGroup(string $code): ?string
    {
        return $this->isCustomAttribute($code)
            ? $this->customAttributesExtractor->getAttributeGroup($this->value, $code)
            : null;
    }

    /**
     * Init fields
     */
    private function initFields(): void
    {
        if (!isset($this->customAttributes)) {
            $this->customAttributes = $this->customAttributesExtractor->attributesForInstanceAsFieldNames(
                $this->value,
                $this->valueType
            );
        }
        if (!isset($this->extensionAttributes)) {
            $this->extensionAttributes = $this->getExtensionAttributesAsFieldNames();
        }
        if (!isset($this->getterMethodAttributes)) {
            $this->getterMethodAttributes = $this->getterMethodsExtractor->fromTypeAsFieldNames($this->valueType);
        }
        if (!isset($this->arrayKeyAttributes)) {
            $this->arrayKeyAttributes = is_array($this->value)
                ? $this->arrayValueExtractor->forArray($this->value)
                : [];
        }
    }

    /**
     * Is custom attribute
     *
     * @param string $code
     */
    private function isCustomAttribute(string $code): bool
    {
        return in_array($code, $this->customAttributes, true);
    }
}
