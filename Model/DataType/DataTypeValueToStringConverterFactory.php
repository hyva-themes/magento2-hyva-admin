<?php declare(strict_types=1);

namespace Hyva\Admin\Model\DataType;

use Hyva\Admin\Api\DataTypeValueToStringConverterInterface;
use Magento\Framework\ObjectManagerInterface;

class DataTypeValueToStringConverterFactory
{
    /**
     * @var ObjectManagerInterface
     */
    private $objectManager;

    /**
     * Initialize the instance
     *
     * @param ObjectManagerInterface $objectManager
     */
    public function __construct(ObjectManagerInterface $objectManager)
    {
        $this->objectManager = $objectManager;
    }

    /**
     * Get
     *
     * @param string $class
     */
    public function get(string $class): DataTypeValueToStringConverterInterface
    {
        return $this->objectManager->get($class);
    }
}
