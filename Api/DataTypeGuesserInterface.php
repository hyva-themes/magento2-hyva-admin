<?php declare(strict_types=1);

namespace Hyva\Admin\Api;

interface DataTypeGuesserInterface
{
    /**
     * Value to type code
     *
     * @param mixed $value
     */
    public function valueToTypeCode($value): ?string;

    /**
     * Type to type code
     *
     * @param string $type
     */
    public function typeToTypeCode(string $type): ?string;
}
