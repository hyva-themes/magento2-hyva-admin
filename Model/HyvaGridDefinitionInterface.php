<?php declare(strict_types=1);

namespace Hyva\Admin\Model;

use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;

interface HyvaGridDefinitionInterface
{
    /**
     * Get name
     */
    public function getName(): string;

    /**
     * Get included columns
     *
     * @return ColumnDefinitionInterface[]
     */
    public function getIncludedColumns(): array;

    /**
     * Get excluded column keys
     *
     * @return string[]
     */
    public function getExcludedColumnKeys(): array;

    /**
     * Get source config
     *
     * @return mixed[]
     */
    public function getSourceConfig(): array;

    /**
     * Get entity definition config
     *
     * @return mixed[]
     */
    public function getEntityDefinitionConfig(): array;

    /**
     * Get actions config
     *
     * @return mixed
     */
    public function getActionsConfig(): array;

    /**
     * Get row action
     */
    public function getRowAction(): ?string;

    /**
     * Get mass action config
     *
     * @return mixed[]
     */
    public function getMassActionConfig(): array;

    /**
     * Is keep source columns
     */
    public function isKeepSourceColumns(): bool;

    /**
     * Get navigation config
     */
    public function getNavigationConfig(): array;
}
