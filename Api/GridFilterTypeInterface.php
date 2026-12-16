<?php declare(strict_types=1);

namespace Hyva\Admin\Api;

use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;
use Hyva\Admin\ViewModel\HyvaGrid\GridFilter;
use Hyva\Admin\ViewModel\HyvaGrid\GridFilterInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\View\Element\Template;

interface GridFilterTypeInterface
{
    /**
     * Get renderer
     *
     * @param ColumnDefinitionInterface $columnDefinition
     */
    public function getRenderer(ColumnDefinitionInterface $columnDefinition): Template;

    /**
     * Apply
     *
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param GridFilterInterface $gridFilter
     * @param mixed $filterValue
     */
    public function apply(
        SearchCriteriaBuilder $searchCriteriaBuilder,
        GridFilterInterface $gridFilter,
        $filterValue
    ): void;
}
