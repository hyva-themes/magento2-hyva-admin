<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface EntityDefinitionInterface
{
    /**
     * Get label plural
     */
    public function getLabelPlural(): string;
}
