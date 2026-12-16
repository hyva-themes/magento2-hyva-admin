<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridFilter;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\ObjectManagerInterface;

class FilterSourceModelFactory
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
     * Create
     *
     * @param string $sourceModelType
     */
    public function create(string $sourceModelType): OptionSourceInterface
    {
        $sourceModel = $this->instantiate($sourceModelType);
        return new class($sourceModel) implements OptionSourceInterface {
            /**
             * @var object
             */
            private $sourceModel;

            /**
             * Initialize the instance
             *
             * @param mixed $sourceModel
             */
            public function __construct($sourceModel)
            {
                $this->sourceModel = $sourceModel;
            }

            /**
             * To option array
             */
            public function toOptionArray()
            {
                return $this->sourceModel->toOptionArray();
            }
        };
    }

    /**
     * Instantiate
     *
     * @param string $sourceModelType
     */
    private function instantiate(string $sourceModelType)
    {
        $sourceModel = $this->objectManager->create($sourceModelType);
        if (!method_exists($sourceModel, 'toOptionArray')) {
            throw new \RuntimeException();
        }
        return $sourceModel;
    }
}
