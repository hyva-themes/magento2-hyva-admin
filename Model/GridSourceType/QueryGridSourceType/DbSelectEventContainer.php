<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridSourceType\QueryGridSourceType;

use Magento\Framework\DB\Select;

class DbSelectEventContainer
{
    /**
     * @var Select
     */
    private $select;

    /**
     * Initialize the instance
     *
     * @param Select $select
     */
    public function __construct(Select $select)
    {

        $this->select = $select;
    }

    /**
     * Get select
     */
    public function getSelect(): Select
    {
        return $this->select;
    }

    /**
     * Replace select
     *
     * @param Select $select
     */
    public function replaceSelect(Select $select): void
    {
        $this->select = $select;
    }
}
