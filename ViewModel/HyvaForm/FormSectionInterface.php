<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

interface FormSectionInterface
{
    /**
     * Get id
     */
    public function getId(): string;

    /**
     * Get groups
     *
     * @return FormGroupInterface[]
     */
    public function getGroups(): array;

    /**
     * Get html
     */
    public function getHtml(): string;

    /**
     * Get label
     */
    public function getLabel(): ?string;
}
