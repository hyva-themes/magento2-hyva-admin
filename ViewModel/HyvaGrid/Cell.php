<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

use Hyva\Admin\Exception\UnableToCastToStringException;
use Hyva\Admin\Model\DataType\DataTypeToStringConverterLocatorInterface;
use Magento\Framework\Escaper;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\LayoutInterface;

use function array_filter as filter;
use function array_map as map;
use function array_reduce as reduce;

class Cell implements CellInterface
{
    /**
     * @var mixed
     */
    private $value;

    /**
     * @var ColumnDefinitionInterface
     */
    private $columnDefinition;

    /**
     * @var DataTypeToStringConverterLocatorInterface
     */
    private $dataTypeToStringConverterLocator;

    /**
     * @var RowInterface|null
     */
    private $row;

    /**
     * @var LayoutInterface
     */
    private $layout;

    /**
     * @var Escaper
     */
    private $escaper;

    /**
     * Initialize the instance
     *
     * @param mixed $value
     * @param ColumnDefinitionInterface $columnDefinition
     * @param DataTypeToStringConverterLocatorInterface $dataTypeToStringConverter
     * @param LayoutInterface $layout
     * @param Escaper $escaper
     * @param RowInterface|null $row
     */
    public function __construct(
        $value,
        ColumnDefinitionInterface $columnDefinition,
        DataTypeToStringConverterLocatorInterface $dataTypeToStringConverter,
        LayoutInterface $layout,
        Escaper $escaper,
        ?RowInterface $row = null
    ) {
        $this->value                            = $value;
        $this->columnDefinition                 = $columnDefinition;
        $this->dataTypeToStringConverterLocator = $dataTypeToStringConverter;
        $this->row                              = $row;
        $this->layout                           = $layout;
        $this->escaper                          = $escaper;
    }

    /**
     * @inheritdoc
     */
    public function getHtml(): string
    {
        $renderer = $this->getRenderer();
        return $renderer
            ? $renderer->setData('cell', $this)->toHtml()
            : $this->renderAsHtml();
    }

    /**
     * Render as html
     */
    private function renderAsHtml(): string
    {
        try {
            return $this->getColumnDefinition()->getRenderAsUnsecureHtml()
                ? $this->convertToString($this->getRawValue(), true)
                : $this->escaper->escapeHtml($this->getTextValue());

        } catch (UnableToCastToStringException $exception) {
            $msg = sprintf('Column "%s": %s', $this->getColumnDefinition()->getKey(), $exception->getMessage());
            throw new \RuntimeException($msg, 0, $exception);
        }
    }

    /**
     * @inheritdoc
     */
    public function getColumnDefinition(): ColumnDefinitionInterface
    {
        return $this->columnDefinition;
    }

    /**
     * @inheritdoc
     */
    public function getRawValue()
    {
        return $this->value;
    }

    /**
     * @inheritdoc
     */
    public function getTextValue(): string
    {
        if (($value = $this->getRawValue()) === null) {
            return '';
        }
        return $this->getOptionText($value) ?? $this->convertToString($value, false);
    }

    /**
     * Convert to string
     *
     * @param mixed $value
     * @param bool $useRecursion
     */
    private function convertToString($value, bool $useRecursion): string
    {
        $columnType = $this->columnDefinition->getType();
        $converter  = $this->dataTypeToStringConverterLocator->forTypeCode($columnType);
        if (!$converter) {
            return '#unknownType(' . $columnType . ')';
        }
        $stringValue = $useRecursion
            ? $converter->toHtmlRecursive($value, 1 /* recursion depth */)
            : $converter->toString($value);

        return $stringValue ?? $this->mismatch($columnType, $value);
    }

    /**
     * Mismatch
     *
     * @param string|null $columnType
     * @param mixed $value
     */
    private function mismatch(?string $columnType, $value): string
    {
        return sprintf('Column Type "%s" and value of type "%s" do not match', $columnType, gettype($value));
    }

    /**
     * Get option text
     *
     * @param mixed $value
     */
    private function getOptionText($value): ?string
    {
        if (!($options = $this->columnDefinition->getOptionArray())) {
            return null;
        }
        $valueToLabel = reduce($options, function (array $map, array $option): array {
            $key       = is_scalar($option['value']) ? $option['value'] : '';
            $map[$key] = (string) $option['label'];
            return $map;
        }, []);

        $labels = filter(map(function ($value) use ($valueToLabel): ?string {
            return $valueToLabel[$value ?? ''] ?? null;
        }, is_array($value) ? $value : [$value]));
        return $labels
            ? implode(', ', $labels)
            : null;
    }

    /**
     * Get renderer
     */
    private function getRenderer(): ?AbstractBlock
    {
        if ($template = $this->columnDefinition->getTemplate()) {
            $renderer = $this->createTemplateBlock($template);
        } elseif ($rendererBlockName = $this->columnDefinition->getRendererBlockName()) {
            $renderer = $this->getBlockFromLayout($rendererBlockName);
        }
        return $renderer ?? null;
    }

    /**
     * Create template block
     *
     * @param string $template
     */
    private function createTemplateBlock(string $template): AbstractBlock
    {
        /** @var Template $renderer */
        $renderer = $this->layout->createBlock(Template::class);
        $renderer->setTemplate($template);
        $renderer->assign('cell', $this);

        return $renderer;
    }

    /**
     * Get block from layout
     *
     * @param string $blockName
     */
    private function getBlockFromLayout(string $blockName): ?AbstractBlock
    {
        $renderer = $this->layout->getBlock($blockName);
        if (!$renderer instanceof AbstractBlock) {
            $key = $this->getColumnDefinition()->getKey();
            $msg = sprintf('The renderer block "%s" for column "%s" can\'t be found.', $blockName, $key);
            throw new \LogicException($msg);
        }
        return $renderer;
    }

    /**
     * @inheritdoc
     */
    public function getRow(): ?RowInterface
    {
        return $this->row;
    }

    /**
     * @inheritdoc
     */
    public function isVisible(): bool
    {
        return $this->getColumnDefinition()->isVisible();
    }
}
