<?php declare(strict_types=1);

namespace Hyva\Admin\Model\TypeReflection;

use Magento\Eav\Model\Config as EavConfig;
use Magento\Eav\Model\Entity\AbstractEntity as AbstractEavEntityResource;
use Magento\Eav\Model\Entity\AbstractEntity as AbstractEavResourceModel;
use Magento\Eav\Model\Entity\Attribute\AbstractAttribute;
use Magento\Framework\Api\CustomAttributesDataInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Data\Form\Element\Multiselect;
use Magento\Framework\Data\Form\Element\Select;
use Magento\Framework\DataObject;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\ObjectManager\ConfigInterface as DiConfigInterface;
use Magento\Framework\ObjectManagerInterface;

use function array_keys as keys;

class CustomAttributesExtractor
{
    /**
     * @var ResourceConnection
     */
    private $dbResource;

    /**
     * @var EavConfig
     */
    private $eavConfig;

    /**
     * @var DiConfigInterface
     */
    private $diConfig;

    /**
     * @var ObjectManagerInterface
     */
    private $objectManager;

    /**
     * @var MagentoOrmReflection
     */
    private $magentoOrmReflection;

    /**
     * @var EavAttributeGroups
     */
    private $eavAttributeGroups;

    /**
     * Initialize the instance
     *
     * @param DiConfigInterface $diConfig
     * @param ObjectManagerInterface $objectManager
     * @param ResourceConnection $dbResource
     * @param EavConfig $eavConfig
     * @param MagentoOrmReflection $magentoOrmReflection
     * @param EavAttributeGroups $eavAttributeGroups
     */
    public function __construct(
        DiConfigInterface $diConfig,
        ObjectManagerInterface $objectManager,
        ResourceConnection $dbResource,
        EavConfig $eavConfig,
        MagentoOrmReflection $magentoOrmReflection,
        EavAttributeGroups $eavAttributeGroups
    ) {
        $this->diConfig             = $diConfig;
        $this->dbResource           = $dbResource;
        $this->eavConfig            = $eavConfig;
        $this->objectManager        = $objectManager;
        $this->magentoOrmReflection = $magentoOrmReflection;
        $this->eavAttributeGroups   = $eavAttributeGroups;
    }

    /**
     * Attributes for type as field names
     *
     * @param string $type
     */
    public function attributesForTypeAsFieldNames(string $type): array
    {
        return keys($this->attributesForType($type));
    }

    /**
     * Attributes for type
     *
     * @param string $type
     * @return AbstractAttribute[]
     */
    private function attributesForType(string $type): array
    {
        $entityTypeCode = $this->getEntityTypeCodeForType($type);
        return $entityTypeCode
            ? $this->eavConfig->getEntityAttributes($entityTypeCode)
            : [];
    }

    /**
     * Attributes for instance as field names
     *
     * @param mixed $eavObject
     * @param string $type
     */
    public function attributesForInstanceAsFieldNames($eavObject, string $type): array
    {
        $entityTypeCode = $this->getEntityTypeCodeForType($type);
        return $entityTypeCode
            ? keys($this->eavConfig->getEntityAttributes($entityTypeCode, $eavObject))
            : [];
    }

    /**
     * Select entity type code
     *
     * @param string $resourceModelClass
     */
    private function selectEntityTypeCode(string $resourceModelClass): ?string
    {
        $db             = $this->dbResource->getConnection();
        $tableName      = $this->dbResource->getTableName('eav_entity_type');
        $select         = $db->select()->from($tableName, 'entity_type_code')
                             ->where('entity_model=?', ltrim($resourceModelClass, '\\'));
        $entityTypeCode = $db->fetchOne($select);

        return $entityTypeCode ? $entityTypeCode : null;
    }

    /**
     * Get entity type code for type
     *
     * @param string $type
     */
    private function getEntityTypeCodeForType(string $type): ?string
    {
        $resourceModelClass = $this->magentoOrmReflection->getResourceModelClassForType($type);

        if (is_subclass_of($resourceModelClass, AbstractEavEntityResource::class)) {
            /** @var AbstractEavEntityResource $resourceModel */
            $resourceModel = $this->objectManager->get($resourceModelClass);
            return $resourceModel->getEntityType()->getEntityTypeCode();
        }

        // fall back to eav entity type table for legacy eav types like order
        return $this->selectEntityTypeCode($resourceModelClass);
    }

    /**
     * Get attribute backend type
     *
     * @param mixed $type
     * @param mixed $code
     */
    public function getAttributeBackendType($type, $code): ?string
    {
        $entityTypeCode = $this->getEntityTypeCodeForType($type);
        $attribute      = $this->eavConfig->getAttribute($entityTypeCode, $code);
        return $this->isArrayAttribute($attribute) || !$attribute->getBackend()->isScalar()
            ? 'array'
            : ($attribute->getFrontendInput() === 'gallery' ? 'gallery' : $attribute->getBackendType());
    }

    /**
     * Is array attribute
     *
     * @param AbstractAttribute $attribute
     */
    private function isArrayAttribute(AbstractAttribute $attribute): bool
    {
        return $this->isAttributeWithSourceModel($attribute) || $this->isAttributeWithOptionsInputRenderer($attribute);
    }

    /**
     * Is attribute with options input renderer
     *
     * @param AbstractAttribute $attribute
     */
    private function isAttributeWithOptionsInputRenderer(AbstractAttribute $attribute): bool
    {
        if (!($frontendInputRenderer = $attribute->getFrontendInputRenderer())) {
            return false;
        }
        return
            is_subclass_of($frontendInputRenderer, Multiselect::class) ||
            is_subclass_of($frontendInputRenderer, Select::class);
    }

    /**
     * Is attribute with source model
     *
     * @param AbstractAttribute $attribute
     */
    private function isAttributeWithSourceModel(AbstractAttribute $attribute): bool
    {
        return
            $attribute->getSourceModel() ||
            in_array($attribute->getFrontendInput(), ['multiselect', 'select'], true);
    }

    /**
     * Get attribute label
     *
     * @param string $type
     * @param string $code
     */
    public function getAttributeLabel(string $type, string $code): ?string
    {
        $entityTypeCode = $this->getEntityTypeCodeForType($type);
        $attribute      = $this->eavConfig->getAttribute($entityTypeCode, $code);

        return $attribute->getDefaultFrontendLabel();
    }

    /**
     * Get value
     *
     * @param mixed $record
     * @param string $key
     */
    public function getValue($record, string $key)
    {
        if ($record instanceof CustomAttributesDataInterface && $record->getCustomAttribute($key)) {
            return $record->getCustomAttribute($key)->getValue();
        } elseif (method_exists($record, 'getData')) {
            return $record->getData($key);
        }
        // The attribute may not be set on the given entity instance
        return null;
    }

    /**
     * Get attribute options
     *
     * @param string $type
     * @param string $code
     */
    public function getAttributeOptions(string $type, string $code): array
    {
        $entityTypeCode = $this->getEntityTypeCodeForType($type);
        $attribute      = $this->eavConfig->getAttribute($entityTypeCode, $code);

        $sourceModel = $this->isArrayAttribute($attribute) ? $attribute->getSource() : null;

        return $sourceModel
            ? $sourceModel->getAllOptions()
            : [];
    }

    /**
     * Is eav entity
     *
     * @param AbstractModel|mixed $object
     * @return bool
     */
    public function isEavEntity($object): bool
    {
        return is_object($object) && $this->isEavModelInstance($object);
    }

    /**
     * Is eav model instance
     *
     * @param mixed $object
     */
    private function isEavModelInstance($object): bool
    {
        $resourceModelClass = $this->magentoOrmReflection->getResourceModelClassForType(get_class($object));
        return is_subclass_of($resourceModelClass, AbstractEavResourceModel::class);
    }

    /**
     * Get groups for entity attribute set
     *
     * @param DataObject $eavEntity
     * @return array[]
     */
    public function getGroupsForEntityAttributeSet(DataObject $eavEntity): array
    {
        $attributeSetId = $this->extractAttributeSetId($eavEntity);
        return $attributeSetId
            ? $this->eavAttributeGroups->getGroupsForAttributeSet($attributeSetId)
            : [];
    }

    /**
     * Extract attribute set id
     *
     * @param mixed $object
     */
    private function extractAttributeSetId($object): ?int
    {
        if (method_exists($object, 'getAttributeSetId')) {
            $attributeSetId = $object->getAttributeSetId();
        } elseif ($object instanceof DataObject) {
            $attributeSetId = $object->getData('attribute_set_id');
        }
        if (!isset($attributeSetId)) {
            $entityType     = $this->getEntityTypeCodeForType(get_class($object));
            $attributeSetId = $this->eavConfig->getEntityType($entityType)->getDefaultAttributeSetId();
        }
        return isset($attributeSetId) ? (int) $attributeSetId : null;
    }

    /**
     * Get attribute input type
     *
     * @param string $valueType
     * @param string $code
     */
    public function getAttributeInputType(string $valueType, string $code): ?string
    {
        $entityTypeCode = $this->getEntityTypeCodeForType($valueType);
        return $entityTypeCode
            ? $this->eavConfig->getAttribute($entityTypeCode, $code)->getFrontendInput()
            : null;
    }

    /**
     * Get attribute group
     *
     * @param mixed $value
     * @param string $code
     */
    public function getAttributeGroup($value, string $code): ?string
    {
        $attributeSetId = $this->extractAttributeSetId($value);
        $groups         = $attributeSetId
            ? $this->eavAttributeGroups->getAttributeToGroupCodeMapForSet($attributeSetId)
            : null;
        return $attributeSetId
            ? $this->eavAttributeGroups->getAttributeToGroupCodeMapForSet($attributeSetId)[$code] ?? null
            : null;
    }
}
