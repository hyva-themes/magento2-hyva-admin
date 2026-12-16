<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridSourceType;

use Hyva\Admin\Model\RawGridSourceContainer;
use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

interface GridSourceTypeInterface
{
    /**
     * Get column keys
     *
     * @return string[]
     */
    public function getColumnKeys(): array;

    /**
     * Get column definition
     *
     * @param string $key
     */
    public function getColumnDefinition(string $key): ColumnDefinitionInterface;

    /**
     * Fetch data
     *
     * @param SearchCriteriaInterface $searchCriteria
     */
    public function fetchData(SearchCriteriaInterface $searchCriteria): RawGridSourceContainer;

    /**
     * Get record type
     */
    public function getRecordType(): string;

    /**
     * Extract records
     *
     * @param RawGridSourceContainer $rawGridData
     * @return mixed[]
     */
    public function extractRecords(RawGridSourceContainer $rawGridData): array;

    /**
     * Extract value
     *
     * @param mixed $record
     * @param string $key
     * @return mixed
     */
    public function extractValue($record, string $key);

    /**
     * Extract total row count
     *
     * @param RawGridSourceContainer $rawGridData
     */
    public function extractTotalRowCount(RawGridSourceContainer $rawGridData): int;

    /**
     * Get grid name
     */
    public function getGridName(): string;
}
