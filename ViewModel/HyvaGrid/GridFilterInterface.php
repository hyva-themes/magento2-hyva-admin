<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

use Magento\Framework\Api\SearchCriteriaBuilder;

interface GridFilterInterface
{
    /**
     * Get column definition
     */
    public function getColumnDefinition(): ColumnDefinitionInterface;

    /**
     * Get html
     */
    public function getHtml(): string;

    /**
     * Is disabled
     */
    public function isDisabled(): bool;

    /**
     * Get options
     *
     * @return FilterOptionInterface[]|null
     */
    public function getOptions(): ?array;

    /**
     * Get input name
     *
     * @param string|null $aspect
     */
    public function getInputName(?string $aspect = null): string;

    /**
     * Get value
     *
     * @param string|null $aspect
     * @return mixed
     */
    public function getValue(?string $aspect = null);

    /**
     * Get form id
     */
    public function getFormId(): string;

    /**
     * Apply
     *
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     */
    public function apply(SearchCriteriaBuilder $searchCriteriaBuilder): void;
}
