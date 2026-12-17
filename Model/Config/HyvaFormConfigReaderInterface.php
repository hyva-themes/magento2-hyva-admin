<?php declare(strict_types=1);

namespace Hyva\Admin\Model\Config;

interface HyvaFormConfigReaderInterface
{
    /**
     * Get form configuration
     *
     * @param string $formName
     */
    public function getFormConfiguration(string $formName): array;
}
