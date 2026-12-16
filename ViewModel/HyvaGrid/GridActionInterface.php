<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

use Hyva\Admin\ViewModel\Shared\JsEventInterface;

interface GridActionInterface
{
    /**
     * Get id
     */
    public function getId(): string;

    /**
     * Get url
     */
    public function getUrl(): string;

    /**
     * Get label
     */
    public function getLabel(): string;

    /**
     * Get events
     *
     * @return JsEventInterface[]
     */
    public function getEvents(): array;

    /**
     * Get params
     *
     * @param RowInterface $row
     * @return string[]
     */
    public function getParams(RowInterface $row): array;
}
