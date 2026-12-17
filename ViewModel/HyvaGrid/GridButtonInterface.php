<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface GridButtonInterface
{
    /**
     * Get html
     */
    public function getHtml(): string;

    /**
     * Get id
     */
    public function getId(): string;

    /**
     * Get label
     */
    public function getLabel(): string;

    /**
     * Get url
     */
    public function getUrl(): string;

    /**
     * Get on click
     */
    public function getOnClick(): ?string;
}
