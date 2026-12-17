<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface ColumnDefinitionInterface
{
    /**
     * Get label
     */
    public function getLabel(): string;

    /**
     * Get key
     */
    public function getKey(): string;

    /**
     * Get type
     */
    public function getType(): ?string;

    /**
     * Get render as unsecure html
     */
    public function getRenderAsUnsecureHtml(): bool;

    /**
     * Get renderer block name
     */
    public function getRendererBlockName(): ?string;

    /**
     * Get template
     */
    public function getTemplate(): ?string;

    /**
     * Get option array
     */
    public function getOptionArray(): array;

    /**
     * Get sort order
     */
    public function getSortOrder(): int;

    /**
     * Is sortable
     */
    public function isSortable(): bool;

    /**
     * Is visible
     */
    public function isVisible(): bool;

    /**
     * Is initially hidden
     */
    public function isInitiallyHidden(): bool;

    /**
     * To array
     */
    public function toArray(): array;

    /**
     * Merge
     *
     * @param array|ColumnDefinitionInterface $definition
     * @return ColumnDefinitionInterface
     */
    public function merge($definition): ColumnDefinitionInterface;
}
