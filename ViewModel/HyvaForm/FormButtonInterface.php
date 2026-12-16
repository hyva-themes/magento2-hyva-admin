<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

interface FormButtonInterface
{
    /**
     * Get html
     */
    public function getHtml(): string;

    /**
     * Get label
     */
    public function getLabel(): string;
}
