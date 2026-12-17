<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\Shared;

use Hyva\Admin\ViewModel\HyvaGrid\GridActionInterface;
use Hyva\Admin\ViewModel\HyvaGrid\RowInterface;

interface JsEventInterface
{
    /**
     * Get event name
     */
    public function getEventName(): string;

    /**
     * Get on trigger
     */
    public function getOnTrigger(): string;

    /**
     * Get params json
     *
     * @param GridActionInterface $action
     * @param RowInterface $row
     */
    public function getParamsJson(GridActionInterface $action, RowInterface $row): string;
}
