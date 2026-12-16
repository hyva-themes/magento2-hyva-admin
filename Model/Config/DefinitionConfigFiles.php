<?php declare(strict_types=1);

namespace Hyva\Admin\Model\Config;

use function array_filter as filter;
use function array_map as map;

abstract class DefinitionConfigFiles
{
    /**
     * @var HyvaConfigDirs
     */
    private $hyvaConfigDirs;

    /**
     * Initialize the instance
     *
     * @param HyvaConfigDirs $hyvaConfigDirs
     */
    public function __construct(HyvaConfigDirs $hyvaConfigDirs)
    {
        $this->hyvaConfigDirs = $hyvaConfigDirs;
    }

    /**
     * Build definition file name
     *
     * @param string $gridName
     * @param string $dir
     */
    private function buildDefinitionFileName(string $gridName, string $dir): string
    {
        $secureGridName = str_replace('/', '', $gridName);

        return $dir . '/' . $secureGridName . '.xml';
    }

    /**
     * Get config definition files
     *
     * @param string $configFileName
     * @return string[]
     */
    public function getConfigDefinitionFiles(string $configFileName): array
    {
        $potentialGridConfigFiles = map(function (string $dir) use ($configFileName): string {
            return $this->buildDefinitionFileName($configFileName, $dir);
        }, $this->hyvaConfigDirs->list());

        return filter($potentialGridConfigFiles, 'file_exists');
    }
}
