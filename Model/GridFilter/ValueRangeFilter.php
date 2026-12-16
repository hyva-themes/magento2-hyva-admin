<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridFilter;

use Hyva\Admin\Model\DataType\IntDataType;
use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;
use Hyva\Admin\ViewModel\HyvaGrid\GridFilterInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\LayoutInterface;

class ValueRangeFilter implements ColumnDefinitionMatchingFilterInterface
{
    /**
     * @var LayoutInterface
     */
    private $layout;

    /**
     * Initialize the instance
     *
     * @param LayoutInterface $layout
     */
    public function __construct(LayoutInterface $layout)
    {
        $this->layout = $layout;
    }

    /**
     * @inheritdoc
     */
    public function isMatchingFilter(GridFilterInterface $filter): bool
    {
        return $filter->getColumnDefinition()->getType() === IntDataType::TYPE_INT;
    }

    /**
     * @inheritdoc
     */
    public function getRenderer(ColumnDefinitionInterface $columnDefinition): Template
    {
        /** @var Template $templateBlock */
        $templateBlock = $this->layout->createBlock(Template::class);
        $templateBlock->setTemplate('Hyva_Admin::grid/filter/value-range.phtml');

        return $templateBlock;
    }

    /**
     * @inheritdoc
     */
    public function apply(
        SearchCriteriaBuilder $searchCriteriaBuilder,
        GridFilterInterface $gridFilter,
        $filterValue
    ): void {
        $key = $gridFilter->getColumnDefinition()->getKey();
        if ($this->isValue($from = $filterValue['from'] ?? '')) {
            $searchCriteriaBuilder->addFilter($key, $from, 'gteq');
        }
        if ($this->isValue($to = $filterValue['to'] ?? '')) {
            $searchCriteriaBuilder->addFilter($key, $to, 'lteq');
        }
    }

    /**
     * Is value
     *
     * @param mixed $value
     */
    private function isValue($value): bool
    {
        return isset($value) && '' !== $value;
    }
}
