<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

class FilterOption implements FilterOptionInterface
{
    /**
     * @var string
     */
    private $label;

    /**
     * @var string[]
     */
    private $values;

    /**
     * Initialize the instance
     *
     * @param string $label
     * @param array $values
     */
    public function __construct(string $label, array $values)
    {
        $this->label = $label;
        $this->values = $values;
    }

    /**
     * @inheritdoc
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @inheritdoc
     */
    public function getValues(): array
    {
        return $this->values;
    }

    /**
     * @inheritdoc
     */
    public function getValueId(): string
    {
        return hash('sha256', json_encode($this->getValues()));
    }
}
