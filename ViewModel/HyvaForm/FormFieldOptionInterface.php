<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

interface FormFieldOptionInterface
{
    /**
     * Get value
     */
    public function getValue(): string;

    /**
     * Get label
     */
    public function getLabel(): string;
}
