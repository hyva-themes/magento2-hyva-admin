<?php declare(strict_types=1);

namespace Hyva\Admin\Model\Config;

interface HyvaGridConfigReaderInterface
{
    /**
     * Get grid configuration
     *
     * @param string $gridName
     */
    public function getGridConfiguration(string $gridName): array;
}
