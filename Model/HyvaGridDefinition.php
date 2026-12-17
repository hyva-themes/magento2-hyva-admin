<?php declare(strict_types=1);

namespace Hyva\Admin\Model;

use Hyva\Admin\Model\Config\GridConfigReader;
use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;
use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterfaceFactory;

use function array_combine as zip;
use function array_map as map;

class HyvaGridDefinition implements HyvaGridDefinitionInterface
{
    /**
     * @var string
     */
    private $gridName;

    /**
     * @var GridConfigReader
     */
    private $gridConfigReader;

    /**
     * @var array|null
     */
    private $memoizedGridConfig = null;

    /**
     * @var ColumnDefinitionInterfaceFactory
     */
    private $columnDefinitionFactory;

    /**
     * Initialize the instance
     *
     * @param string $gridName
     * @param GridConfigReader $gridConfigReader
     * @param ColumnDefinitionInterfaceFactory $columnDefinitionFactory
     */
    public function __construct(
        string $gridName,
        GridConfigReader $gridConfigReader,
        ColumnDefinitionInterfaceFactory $columnDefinitionFactory
    ) {
        $this->gridName = $gridName;
        $this->gridConfigReader = $gridConfigReader;
        $this->columnDefinitionFactory = $columnDefinitionFactory;
    }

    /**
     * @inheritdoc
     */
    public function getName(): string
    {
        return $this->gridName;
    }

    /**
     * Get grid configuration
     */
    private function getGridConfiguration(): array
    {
        if (!isset($this->memoizedGridConfig)) {
            $this->memoizedGridConfig = $this->gridConfigReader->getGridConfiguration($this->gridName);
        }
        return $this->memoizedGridConfig;
    }

    /**
     * @inheritdoc
     */
    public function getIncludedColumns(): array
    {
        $columns = map(function (array $columnConfig): ColumnDefinitionInterface {
            return $this->columnDefinitionFactory->create($columnConfig);
        }, $this->getGridConfiguration()['columns']['include'] ?? []);
        return zip($this->extractKeys(...$columns), $columns);
    }

    /**
     * Extract keys
     *
     * @param ColumnDefinitionInterface $columnDefinitions
     * @return string[]
     */
    private function extractKeys(ColumnDefinitionInterface ...$columnDefinitions): array
    {
        return map(function (ColumnDefinitionInterface $columnDefinition): string {
            return $columnDefinition->getKey();
        }, $columnDefinitions);
    }

    /**
     * @inheritdoc
     */
    public function getExcludedColumnKeys(): array
    {
        return $this->getGridConfiguration()['columns']['exclude'] ?? [];
    }

    /**
     * @inheritdoc
     */
    public function getSourceConfig(): array
    {
        return $this->getGridConfiguration()['source'] ?? [];
    }

    /**
     * @inheritdoc
     */
    public function getEntityDefinitionConfig(): array
    {
        return $this->getGridConfiguration()['entity'] ?? [];
    }

    /**
     * @inheritdoc
     */
    public function getActionsConfig(): array
    {
        return $this->getGridConfiguration()['actions'] ?? [];
    }

    /**
     * @inheritdoc
     */
    public function getRowAction(): ?string
    {
        return $this->getGridConfiguration()['columns']['@rowAction'] ?? null;
    }

    /**
     * @inheritdoc
     */
    public function getMassActionConfig(): array
    {
        return $this->getGridConfiguration()['massActions'] ?? [];
    }

    /**
     * @inheritdoc
     */
    public function isKeepSourceColumns(): bool
    {
        return 'true' === ($this->getGridConfiguration()['columns']['@keepAllSourceCols'] ?? 'false');
    }

    /**
     * @inheritdoc
     */
    public function getNavigationConfig(): array
    {
        return $this->getGridConfiguration()['navigation'] ?? [];
    }
}
