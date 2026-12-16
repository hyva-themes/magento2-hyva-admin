<?php declare(strict_types=1);

namespace Hyva\Admin\Model\Config;

use Magento\Framework\App\State as AppState;
use Magento\Framework\Component\ComponentRegistrarInterface;
use Magento\Framework\Module\ModuleListInterface;

class HyvaFormDirs extends HyvaConfigDirs
{
    /**
     * Initialize the instance
     *
     * @param ModuleListInterface $moduleList
     * @param ComponentRegistrarInterface $componentRegistrar
     * @param AppState $appState
     */
    public function __construct(
        ModuleListInterface $moduleList,
        ComponentRegistrarInterface $componentRegistrar,
        AppState $appState
    ) {
        parent::__construct($moduleList, $componentRegistrar, $appState, /* configDirName */ 'hyva-form');
    }
}
