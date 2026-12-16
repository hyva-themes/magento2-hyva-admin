<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridSourceType\RepositorySourceType;

class HyvaGridEventContainer
{
    /**
     * @var mixed
     */
    private $hyvaGridEventObject;

    /**
     * Initialize the instance
     *
     * @param mixed $hyvaGridEventObject
     */
    public function __construct($hyvaGridEventObject)
    {
        $this->hyvaGridEventObject = $hyvaGridEventObject;
    }

    /**
     * Replace container data
     *
     * @param mixed $hyvaAdminEventObject
     */
    public function replaceContainerData($hyvaAdminEventObject): void
    {
        $this->hyvaGridEventObject = $hyvaAdminEventObject;
    }

    /**
     * Get container data
     */
    public function getContainerData()
    {
        return $this->hyvaGridEventObject;
    }
}
