<?php declare(strict_types=1);

namespace Hyva\Admin\Api;

interface DataTypeValueToStringConverterInterface
{
    public const UNLIMITED_RECURSION = -1;

    /**
     * To string
     *
     * @param mixed $value
     */
    public function toString($value): ?string;

    /**
     * To html recursive
     *
     * @param mixed $value
     * @param mixed $maxRecursionDepth
     */
    public function toHtmlRecursive($value, $maxRecursionDepth = self::UNLIMITED_RECURSION): ?string;
}
