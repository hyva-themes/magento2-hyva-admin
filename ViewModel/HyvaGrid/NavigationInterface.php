<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

use Magento\Framework\Api\SearchCriteriaInterface;

interface NavigationInterface
{
    public const ASC = 'asc';
    public const DESC = 'desc';

    /**
     * Get total rows count
     */
    public function getTotalRowsCount(): int;

    /**
     * Is pager enabled
     */
    public function isPagerEnabled(): bool;

    /**
     * Get page count
     */
    public function getPageCount(): int;

    /**
     * Get page size
     */
    public function getPageSize(): int;

    /**
     * Get url for page size
     *
     * @param int $requestedPageSize
     */
    public function getUrlForPageSize(int $requestedPageSize): string;

    /**
     * Get current page number
     */
    public function getCurrentPageNumber(): int;

    /**
     * Has previous page
     */
    public function hasPreviousPage(): bool;

    /**
     * Get previous page url
     */
    public function getPreviousPageUrl(): string;

    /**
     * Get first page url
     */
    public function getFirstPageUrl(): string;

    /**
     * Has next page
     */
    public function hasNextPage(): bool;

    /**
     * Get next page url
     */
    public function getNextPageUrl(): string;

    /**
     * Get last page url
     */
    public function getLastPageUrl(): string;

    /**
     * Get url for page
     *
     * @param int $pageNum
     */
    public function getUrlForPage(int $pageNum): string;

    /**
     * Is ajax enabled
     */
    public function isAjaxEnabled(): bool;

    /**
     * Get search criteria
     */
    public function getSearchCriteria(): SearchCriteriaInterface;

    /**
     * Get page sizes
     *
     * @return int[]
     */
    public function getPageSizes(): array;

    /**
     * Get sort by column
     */
    public function getSortByColumn(): ?string;

    /**
     * Get sort direction
     */
    public function getSortDirection(): ?string;

    /**
     * Is sort order ascending
     */
    public function isSortOrderAscending(): bool;

    /**
     * Is sort order descending
     */
    public function isSortOrderDescending(): bool;

    /**
     * Get sort by url
     *
     * @param string $columnKey
     * @param string $direction
     */
    public function getSortByUrl(string $columnKey, string $direction): string;

    /**
     * Has filters
     */
    public function hasFilters(): bool;

    /**
     * Get filter
     *
     * @param string $key
     */
    public function getFilter(string $key): ?GridFilterInterface;

    /**
     * Get filter form url
     */
    public function getFilterFormUrl(): string;

    /**
     * Get reset filters url
     */
    public function getResetFiltersUrl(): string;

    /**
     * Has applied filters
     */
    public function hasAppliedFilters(): bool;

    /**
     * Get filter form id
     */
    public function getFilterFormId(): string;

    /**
     * Get buttons
     *
     * @return GridButtonInterface[]
     */
    public function getButtons(): array;

    /**
     * Get exports
     *
     * @return GridExportInterface[]
     */
    public function getExports(): array;

    /**
     * Get export url
     *
     * @param string $type
     */
    public function getExportUrl(string $type): string;

    /**
     * Get html
     */
    public function getHtml(): string;
}
