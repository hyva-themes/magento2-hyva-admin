<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel;

interface HyvaFormInterface
{
    /**
     * Get form name
     */
    public function getFormName(): string;

    /**
     * Get navigation
     */
    public function getNavigation(): HyvaForm\FormNavigationInterface;

    /**
     * Get sections
     *
     * @return HyvaForm\FormSectionInterface[]
     */
    public function getSections(): array;
}
