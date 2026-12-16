<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

use function array_merge as merge;

class FormFieldDefinition implements FormFieldDefinitionInterface
{
    /**
     * @var string
     */
    private $name;

    /**
     * @var array|null
     */
    private $options;

    /**
     * @var string|null
     */
    private $inputType;

    /**
     * @var string|null
     */
    private $groupId;

    /**
     * @var string|null
     */
    private $template;

    /**
     * @var bool|null
     */
    private $enabled;

    /**
     * @var bool|null
     */
    private $excluded;

    /**
     * @var string|null
     */
    private $valueProcessor;

    /**
     * @var FormFieldDefinitionInterfaceFactory
     */
    private $formFieldDefinitionFactory;

    /**
     * Initialize the instance
     *
     * @param FormFieldDefinitionInterfaceFactory $formFieldDefinitionFactory
     * @param string $name
     * @param array|null $options
     * @param string|null $inputType
     * @param string|null $groupId
     * @param string|null $template
     * @param bool|null $isEnabled
     * @param bool|null $isExcluded
     * @param string|null $valueProcessor
     */
    public function __construct(
        FormFieldDefinitionInterfaceFactory $formFieldDefinitionFactory,
        string $name,
        ?array $options = [],
        ?string $inputType = null,
        ?string $groupId = null,
        ?string $template = null,
        ?bool $isEnabled = null,
        ?bool $isExcluded = null,
        ?string $valueProcessor = null
    ) {
        $this->formFieldDefinitionFactory = $formFieldDefinitionFactory;
        $this->name                       = $name;
        $this->options                    = $options;
        $this->inputType                  = $inputType;
        $this->groupId                    = $groupId;
        $this->template                   = $template;
        $this->enabled                    = $isEnabled;
        $this->excluded                   = $isExcluded;
        $this->valueProcessor             = $valueProcessor;
    }

    /**
     * @inheritdoc
     */
    public function toArray(): array
    {
        return [
            'name'           => $this->name,
            'options'        => $this->options,
            'inputType'      => $this->inputType,
            'groupId'        => $this->groupId,
            'template'       => $this->template,
            'isEnabled'      => $this->enabled,
            'isExcluded'     => $this->excluded,
            'valueProcessor' => $this->valueProcessor,
        ];
    }

    /**
     * @inheritdoc
     */
    public function merge(FormFieldDefinitionInterface $field): FormFieldDefinitionInterface
    {
        return $this->formFieldDefinitionFactory->create(merge($this->toArray(), $field->toArray()));
    }

    /**
     * @inheritdoc
     */
    public function getName(): string
    {
        return $this->name;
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
    public function getOptions(): array
    {
        return $this->options;
    }

    /**
     * @inheritdoc
     */
    public function getGroupId(): string
    {
        return $this->groupId;
    }

    /**
     * @inheritdoc
     */
    public function getInputType(): string
    {
        return $this->inputType;
    }

    /**
     * @inheritdoc
     */
    public function isEnabled(): bool
    {
        return (bool) $this->enabled;
    }
}
