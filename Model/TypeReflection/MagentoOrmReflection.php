<?php declare(strict_types=1);

namespace Hyva\Admin\Model\TypeReflection;

use Magento\Eav\Model\Entity\AbstractEntity as AbstractEavResourceModel;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb as AbstractFlatTableResourceModel;
use Magento\Framework\ObjectManager\ConfigInterface as DiConfigInterface;
use Magento\Framework\ObjectManagerInterface;

class MagentoOrmReflection
{
    /**
     * @var DiConfigInterface
     */
    private $diConfig;

    /**
     * @var ObjectManagerInterface
     */
    private $objectManager;

    /**
     * Initialize the instance
     *
     * @param DiConfigInterface $diConfig
     * @param ObjectManagerInterface $objectManager
     */
    public function __construct(DiConfigInterface $diConfig, ObjectManagerInterface $objectManager)
    {
        $this->diConfig      = $diConfig;
        $this->objectManager = $objectManager;
    }

    /**
     * Get entity model class for type
     *
     * @param string $type
     */
    public function getEntityModelClassForType(string $type): string
    {
        $class = $this->diConfig->getPreference($type);

        return $this->removeProxySuffix($this->removeInterceptorSuffix($class));
    }

    /**
     * Get resource model class for type
     *
     * @param string $type
     */
    public function getResourceModelClassForType(string $type): string
    {
        $class = $this->getEntityModelClassForType($type);
        return $this->isResourceModelClass($class)
            ? $class
            : $this->modelClassToResourceModel($class);
    }

    /**
     * Is resource model class
     *
     * @param string $type
     */
    private function isResourceModelClass(string $type): bool
    {
        return strpos($type, 'ResourceModel') !== false;
    }

    /**
     * Model class to resource model
     *
     * @param string $type
     */
    private function modelClassToResourceModel(string $type): string
    {
        if (is_subclass_of($type, \Magento\Framework\Model\AbstractModel::class)) {
            /** @var \Magento\Framework\Model\AbstractModel $model */
            $model = $this->objectManager->create($type);
            return $model->getResourceName();
        }
        // The customer interface is not implemented by the customer ORM model, we handle that special case here.
        return is_subclass_of($type, \Magento\Customer\Api\Data\CustomerInterface::class)
            ? \Magento\Customer\Model\ResourceModel\Customer::class
            : preg_replace('#\\\Model\\\\#', '\Model\ResourceModel\\', $type);
    }

    /**
     * Remove proxy suffix
     *
     * @param string $type
     */
    private function removeProxySuffix(string $type): string
    {
        return $this->removeGeneratedClassSuffix($type, '\Proxy');
    }

    /**
     * Remove interceptor suffix
     *
     * @param string $type
     */
    private function removeInterceptorSuffix(string $type): string
    {
        return $this->removeGeneratedClassSuffix($type, '\Interceptor');
    }

    /**
     * Remove generated class suffix
     *
     * @param string $class
     * @param string $suffix
     */
    private function removeGeneratedClassSuffix(string $class, string $suffix): string
    {
        $suffixLength = strlen($suffix);
        return substr($class, $suffixLength * -1) === $suffix
            ? substr($class, 0, $suffixLength * -1)
            : $class;
    }

    /**
     * Get id field name for type
     *
     * @param string $type
     */
    public function getIdFieldNameForType(string $type): ?string
    {
        $class              = $this->diConfig->getPreference($type);
        $entityModelClass   = $this->removeProxySuffix($this->removeInterceptorSuffix($class));
        $resourceModelClass = $this->getResourceModelClassForType($entityModelClass);

        return $this->extendsAbstractResourceModel($resourceModelClass)
            ? $this->getIdFieldFromResourceModel($resourceModelClass)
            : null;
    }

    /**
     * Get id field from resource model
     *
     * @param string $resourceModelClass
     */
    private function getIdFieldFromResourceModel(string $resourceModelClass): string
    {
        /** @var AbstractFlatTableResourceModel|AbstractEavResourceModel $resourceModel */
        $resourceModel = $this->objectManager->get($resourceModelClass);

        return $resourceModel->getIdFieldName();
    }

    /**
     * Extends abstract resource model
     *
     * @param string $class
     */
    public function extendsAbstractResourceModel(string $class): bool
    {
        return is_subclass_of($class, AbstractResource::class);
    }
}
