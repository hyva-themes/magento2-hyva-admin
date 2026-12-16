<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface RowInterface
{
    /**
     * Get cells
     *
     * @return CellInterface[]
     */
    public function getCells(): array;

    /**
     * Get cell
     *
     * @param string $key
     */
    public function getCell(string $key): ?CellInterface;
}
