<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface GridExportInterface
{
    /**
     * Get type
     */
    public function getType(): string;

    /**
     * Get label
     */
    public function getLabel(): string;

    /**
     * Get file name
     */
    public function getFileName(): ?string;

    /**
     * Get class
     */
    public function getClass(): ?string;
}
