<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface MassActionInterface
{
    /**
     * Get url
     */
    public function getUrl(): string;

    /**
     * Get label
     */
    public function getLabel(): string;

    /**
     * Require confirmation
     */
    public function requireConfirmation(): bool;

    /**
     * Get id
     */
    public function getId(): string;
}
