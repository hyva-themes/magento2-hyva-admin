<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel;

interface HyvaGridInterface
{
    /**
     * Get grid name
     */
    public function getGridName(): string;

    /**
     * Get column definitions
     *
     * @return HyvaGrid\ColumnDefinitionInterface[]
     */
    public function getColumnDefinitions(): array;

    /**
     * Get all column definitions
     *
     * @return HyvaGrid\ColumnDefinitionInterface[]
     */
    public function getAllColumnDefinitions(): array;

    /**
     * Get rows
     *
     * @return HyvaGrid\RowInterface[]
     */
    public function getRows(): array;

    /**
     * Get navigation
     */
    public function getNavigation(): HyvaGrid\NavigationInterface;

    /**
     * Get column count
     */
    public function getColumnCount(): int;

    /**
     * Get entity definition
     */
    public function getEntityDefinition(): HyvaGrid\EntityDefinitionInterface;

    /**
     * Get actions
     *
     * @return HyvaGrid\GridActionInterface[]
     */
    public function getActions(): array;

    /**
     * Get row action id
     */
    public function getRowActionId(): ?string;

    /**
     * Get mass actions
     *
     * @return HyvaGrid\MassActionInterface[]
     */
    public function getMassActions(): array;

    /**
     * Get mass action id column
     */
    public function getMassActionIdColumn(): ?string;

    /**
     * Get mass action ids param
     */
    public function getMassActionIdsParam(): ?string;
}
