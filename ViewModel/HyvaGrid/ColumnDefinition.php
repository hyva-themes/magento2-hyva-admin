<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\ObjectManagerInterface;

use function array_merge as merge;
use function array_reduce as reduce;

class ColumnDefinition implements ColumnDefinitionInterface
{
    /**
     * @var ObjectManagerInterface
     */
    private $objectManager;

    /**
     * @var string
     */
    private $key;

    /**
     * @var string|null
     */
    private $label;

    /**
     * @var string|null
     */
    private $type;

    /**
     * @var string|null
     */
    private $template;

    /**
     * @var string|null
     */
    private $source;

    /**
     * @var array|null
     */
    private $options;

    /**
     * @var string|null
     */
    private $rendererBlockName;

    /**
     * @var string|null
     */
    private $renderAsUnsecureHtml;

    /**
     * @var string|null
     */
    private $sortOrder;

    /**
     * @var bool|null
     */
    private $isVisible;

    /**
     * @var string|null
     */
    private $sortable;

    /**
     * @var string|null
     */
    private $initiallyHidden;

    /**
     * Initialize the instance
     *
     * @param ObjectManagerInterface $objectManager
     * @param string $key
     * @param string|null $label
     * @param string|null $type
     * @param string|null $sortOrder
     * @param string|null $renderAsUnsecureHtml
     * @param string|null $template
     * @param string|null $rendererBlockName
     * @param string|null $sortable
     * @param string|null $source
     * @param array|null $options
     * @param bool|null $isVisible
     * @param string|null $initiallyHidden
     */
    public function __construct(
        ObjectManagerInterface $objectManager,
        string $key,
        ?string $label = null,
        ?string $type = null,
        ?string $sortOrder = null,
        ?string $renderAsUnsecureHtml = null,
        ?string $template = null,
        ?string $rendererBlockName = null,
        ?string $sortable = null,
        ?string $source = null,
        ?array $options = null,
        ?bool $isVisible = null,
        ?string $initiallyHidden = null
    ) {
        $this->objectManager        = $objectManager;
        $this->key                  = $key;
        $this->label                = $label;
        $this->type                 = $type;
        $this->sortOrder            = $sortOrder;
        $this->renderAsUnsecureHtml = $renderAsUnsecureHtml;
        $this->template             = $template;
        $this->rendererBlockName    = $rendererBlockName;
        $this->sortable             = $sortable;
        $this->source               = $source;
        $this->options              = $options;
        $this->isVisible            = $isVisible;
        $this->initiallyHidden      = $initiallyHidden;
    }

    /**
     * Camel case to words
     *
     * @param string $camel
     */
    private function camelCaseToWords(string $camel): string
    {
        return preg_replace('/([A-Z]+)/', ' $1', $camel);
    }

    /**
     * Snake case to words
     *
     * @param string $snake
     */
    private function snakeCaseToWords(string $snake): string
    {
        return str_replace('_', ' ', $snake);
    }

    /**
     * Collapse whitespace
     *
     * @param string $in
     */
    private function collapseWhitespace(string $in): string
    {
        return preg_replace('/ {2,}/', ' ', $in);
    }

    /**
     * @inheritdoc
     */
    public function getLabel(): string
    {
        return $this->label
            ? $this->label
            : ucwords(trim($this->collapseWhitespace($this->snakeCaseToWords($this->camelCaseToWords($this->key)))));
    }

    /**
     * @inheritdoc
     */
    public function getKey(): string
    {
        return $this->key;
    }

    /**
     * @inheritdoc
     */
    public function getType(): string
    {
        return $this->type ?? 'unknown';
    }

    /**
     * @inheritdoc
     */
    public function toArray(): array
    {
        return [
            'key'                  => $this->getKey(),
            'label'                => $this->label,
            'type'                 => $this->type,
            'sortOrder'            => $this->sortOrder,
            'renderAsUnsecureHtml' => $this->renderAsUnsecureHtml,
            'template'             => $this->template,
            'rendererBlockName'    => $this->rendererBlockName,
            'sortable'             => $this->sortable,
            'source'               => $this->source,
            'options'              => $this->options,
            'isVisible'            => $this->isVisible,
            'initiallyHidden'      => $this->initiallyHidden,
        ];
    }

    /**
     * @inheritdoc
     */
    public function getTemplate(): ?string
    {
        return $this->template;
    }

    /**
     * @inheritdoc
     */
    public function getRendererBlockName(): ?string
    {
        return $this->rendererBlockName;
    }

    /**
     * @inheritdoc
     */
    public function getOptionArray(): array
    {
        return $this->options ?? ($this->hasSourceModel() ? $this->createSourceModel()->toOptionArray() : []);
    }

    /**
     * Create source model
     */
    private function createSourceModel(): ?OptionSourceInterface
    {
        return $this->hasSourceModel() ? $this->objectManager->get($this->source) : null;
    }

    /**
     * Has source model
     */
    private function hasSourceModel(): bool
    {
        return isset($this->source) && $this->source;
    }

    /**
     * @inheritdoc
     */
    public function getRenderAsUnsecureHtml(): bool
    {
        return isset($this->renderAsUnsecureHtml) && $this->renderAsUnsecureHtml === 'true';
    }

    /**
     * @inheritdoc
     */
    public function getSortOrder(): int
    {
        return (int) ($this->sortOrder ?? 0);
    }

    /**
     * @inheritdoc
     */
    public function isVisible(): bool
    {
        return (bool) $this->isVisible;
    }

    /**
     * @inheritdoc
     */
    public function isSortable(): bool
    {
        return !isset($this->sortable) || $this->sortable !== 'false';
    }

    /**
     * @inheritdoc
     */
    public function isInitiallyHidden(): bool
    {
        return isset($this->initiallyHidden) && $this->initiallyHidden === 'true';
    }

    /**
     * @inheritdoc
     */
    public function merge($definition): ColumnDefinitionInterface
    {
        $mergeArray = $definition instanceof ColumnDefinitionInterface ? $definition->toArray() : $definition;
        return $this->objectManager->create(ColumnDefinitionInterface::class, merge($this->toArray(), $mergeArray));
    }
}
