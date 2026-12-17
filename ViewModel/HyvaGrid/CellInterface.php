<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

interface CellInterface
{
    /**
     * Get html
     */
    public function getHtml(): string;

    /**
     * Get column definition
     */
    public function getColumnDefinition(): ColumnDefinitionInterface;

    /**
     * Get raw value
     *
     * @return mixed
     */
    public function getRawValue();

    /**
     * Get text value
     */
    public function getTextValue(): string;

    /**
     * Is visible
     */
    public function isVisible(): bool;

    /**
     * Used by custom cell renderers to access the values of other cells in the same row.
     *
     * For example:
     * $cell->getRow()->getCell('other_col')->getTextValue()
     *
     * Please note: it's not possible for a cell to access itself from the given row.
     * $key = $cell->getColumnDefinition()->getKey();
     * $cell->getRow()->getCell($key)->getTextValue(); // <-- call getTextValue on null error
     */
    public function getRow(): ?RowInterface;
}
