<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

interface FormNavigationInterface
{
    /**
     * Get buttons
     *
     * @return FormButtonInterface[]
     */
    public function getButtons(): array;
}
