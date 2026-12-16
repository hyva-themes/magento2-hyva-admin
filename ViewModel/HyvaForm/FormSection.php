<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

class FormSection implements FormSectionInterface
{
    /**
     * @var string
     */
    private $formName;

    /**
     * @var array
     */
    private $groups;

    /**
     * @var string|null
     */
    private $label;

    /**
     * Initialize the instance
     *
     * @param string $formName
     * @param array $groups
     * @param string|null $label
     */
    public function __construct(string $formName, array $groups, ?string $label)
    {
        $this->formName = $formName;
        $this->groups = $groups;
        $this->label = $label;
    }

    /**
     * @inheritdoc
     */
    public function getId(): string
    {
    }

    /**
     * @inheritdoc
     */
    public function getGroups(): array
    {
        return $this->groups;
    }

    /**
     * @inheritdoc
     */
    public function getHtml(): string
    {
    }

    /**
     * @inheritdoc
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }
}
