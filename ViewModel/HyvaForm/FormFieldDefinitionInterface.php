<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

interface FormFieldDefinitionInterface
{
    /**
     * Get name
     */
    public function getName(): string;

    /**
     * Get html
     */
    public function getHtml(): string;

    /**
     * Get options
     *
     * @return FormFieldOptionInterface[]
     */
    public function getOptions(): array;

    /**
     * Get group id
     */
    public function getGroupId(): string;

    /**
     * Get input type
     */
    public function getInputType(): string;

    /**
     * Is enabled
     */
    public function isEnabled(): bool;

    /**
     * To array
     */
    public function toArray(): array;

    /**
     * Merge
     *
     * @param FormFieldDefinitionInterface $field
     */
    public function merge(FormFieldDefinitionInterface $field): FormFieldDefinitionInterface;
}
