<?php declare(strict_types=1);

namespace Hyva\Admin\Model;

use Magento\Framework\Event\ManagerInterface as EventManagerInterface;
use Hyva\Admin\Model\GridSourceType\RepositorySourceType\HyvaGridEventContainer;

class HyvaGridEventDispatcher
{
    /**
     * @var EventManagerInterface
     */
    private $eventManager;

    /**
     * Initialize the instance
     *
     * @param EventManagerInterface $eventManager
     */
    public function __construct(EventManagerInterface $eventManager)
    {
        $this->eventManager = $eventManager;
    }

    /**
     * Dispatch
     *
     * @param string $gridName
     * @param string $eventPrefix
     * @param mixed $data
     */
    public function dispatch(string $gridName, string $eventPrefix, $data)
    {
        $eventName = $eventPrefix . $this->getGridNameEventSuffix($gridName);

        return $this->dispatchEvent($gridName, $eventName, $data);
    }

    /**
     * Dispatch event
     *
     * @param string $gridName
     * @param string $eventName
     * @param mixed $data
     */
    private function dispatchEvent(string $gridName, string $eventName, $data)
    {
        $container = new HyvaGridEventContainer($data);

        $this->eventManager->dispatch($eventName, [
            'grid_name' => $gridName,
            'data_container' => $container
        ]);

        return $container->getContainerData();
    }

    /**
     * Get grid name event suffix
     *
     * @param string $gridName
     */
    private function getGridNameEventSuffix(string $gridName): string
    {
        return strtolower(preg_replace('/[^[:alpha:]]+/', '_', $gridName));
    }
}
