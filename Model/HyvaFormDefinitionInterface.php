<?php declare(strict_types=1);

namespace Hyva\Admin\Model;

use Hyva\Admin\ViewModel\HyvaForm\FormFieldDefinitionInterface;

interface HyvaFormDefinitionInterface
{
    /**
     * Get form name
     */
    public function getFormName(): string;

    /**
     * Get load config
     *
     * @return mixed[]
     */
    public function getLoadConfig(): array;

    /**
     * Get save config
     *
     * @return mixed[]
     */
    public function getSaveConfig(): array;

    /**
     * Get field definitions
     *
     * @return FormFieldDefinitionInterface[]
     */
    public function getFieldDefinitions(): array;

    /**
     * Get sections config
     *
     * @return mixed[]
     */
    public function getSectionsConfig(): array;

    /**
     * Get groups from sections
     *
     * @return array[]
     */
    public function getGroupsFromSections(): array;

    /**
     * Get navigation config
     *
     * @return mixed[]
     */
    public function getNavigationConfig(): array;
}
