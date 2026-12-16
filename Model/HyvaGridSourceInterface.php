<?php declare(strict_types=1);

namespace Hyva\Admin\Model;

use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

interface HyvaGridSourceInterface
{
    /**
     * Extract column definitions
     *
     * @param ColumnDefinitionInterface[] $configuredColumns
     * @param string[] $hiddenKeys
     * @param bool $keepAll
     * @return ColumnDefinitionInterface[]
     */
    public function extractColumnDefinitions(array $configuredColumns, array $hiddenKeys, bool $keepAll): array;

    /**
     * Get records
     *
     * @param SearchCriteriaInterface $searchCriteria
     */
    public function getRecords(SearchCriteriaInterface $searchCriteria): array;

    /**
     * Extract value
     *
     * @param mixed $record
     * @param string $key
     */
    public function extractValue($record, string $key);

    /**
     * Get total count
     *
     * @param SearchCriteriaInterface $searchCriteria
     */
    public function getTotalCount(SearchCriteriaInterface $searchCriteria): int;
}
