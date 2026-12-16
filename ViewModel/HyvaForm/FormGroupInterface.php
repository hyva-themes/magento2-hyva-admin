<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

interface FormGroupInterface
{
    /**
     * Get id
     */
    public function getId(): string;

    /**
     * Get label
     */
    public function getLabel(): string;

    /**
     * Has label
     */
    public function hasLabel(): bool;

    /**
     * Get fields
     *
     * @return FormFieldDefinitionInterface[]
     */
    public function getFields(): array;

    /**
     * Get html
     */
    public function getHtml(): string;
}
