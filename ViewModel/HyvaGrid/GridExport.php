<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

class GridExport implements GridExportInterface
{
    /**
     * @var string
     */
    private $type;

    /**
     * @var string|null
     */
    private $label;

    /**
     * @var string|null
     */
    private $fileName;

    /**
     * @var string|null
     */
    private $sortOrder;

    /**
     * @var string|null
     */
    private $class;

    /**
     * Initialize the instance
     *
     * @param string $type
     * @param string|null $label
     * @param string|null $fileName
     * @param string|null $class
     * @param string|null $sortOrder
     */
    public function __construct(
        string $type,
        ?string $label = null,
        ?string $fileName = null,
        ?string $class = null,
        ?string $sortOrder = null
    ) {
        $this->type      = $type;
        $this->label     = $label;
        $this->fileName  = $fileName;
        $this->sortOrder = $sortOrder;
        $this->class     = $class;
    }

    /**
     * @inheritdoc
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @inheritdoc
     */
    public function getLabel(): string
    {
        return $this->label ?? (string) __('Export as %1', mb_strtoupper($this->getType()));
    }

    /**
     * @inheritdoc
     */
    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    /**
     * @inheritdoc
     */
    public function getClass(): ?string
    {
        return $this->class;
    }
}
