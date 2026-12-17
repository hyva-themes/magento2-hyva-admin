<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridExport;

use Hyva\Admin\ViewModel\HyvaGrid\GridExportInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

interface HyvaGridExportInterface
{
    /**
     * Get search criteria
     */
    public function getSearchCriteria(): SearchCriteriaInterface;

    /**
     * Get rows for search criteria
     *
     * @param SearchCriteriaInterface $searchCriteria
     */
    public function getRowsForSearchCriteria(SearchCriteriaInterface $searchCriteria): array;

    /**
     * Get total rows count
     */
    public function getTotalRowsCount(): int;

    /**
     * Get export
     *
     * @param string $exportType
     */
    public function getExport(string $exportType): ?GridExportInterface;

    /**
     * Get grid name
     */
    public function getGridName(): string;
}
