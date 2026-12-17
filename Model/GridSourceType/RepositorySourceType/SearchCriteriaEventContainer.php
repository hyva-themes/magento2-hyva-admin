<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridSourceType\RepositorySourceType;

use Magento\Framework\Api\SearchCriteriaInterface;

class SearchCriteriaEventContainer
{
    /**
     * @var SearchCriteriaInterface
     */
    private $searchCriteria;

    /**
     * Initialize the instance
     *
     * @param SearchCriteriaInterface $searchCriteria
     */
    public function __construct(SearchCriteriaInterface $searchCriteria)
    {
        $this->searchCriteria = $searchCriteria;
    }

    /**
     * Replace search criteria
     *
     * @param SearchCriteriaInterface $searchCriteria
     */
    public function replaceSearchCriteria(SearchCriteriaInterface $searchCriteria): void
    {
        $this->searchCriteria = $searchCriteria;
    }

    /**
     * Get search criteria
     */
    public function getSearchCriteria(): SearchCriteriaInterface
    {
        return $this->searchCriteria;
    }
}
