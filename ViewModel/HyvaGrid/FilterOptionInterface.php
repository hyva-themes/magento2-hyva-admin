<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface FilterOptionInterface
{
    /**
     * Get label
     */
    public function getLabel(): string;

    /**
     * Get values
     */
    public function getValues(): array;

    /**
     * Get value id
     */
    public function getValueId(): string;
}
