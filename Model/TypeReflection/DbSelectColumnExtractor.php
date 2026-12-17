<?php declare(strict_types=1);

namespace Hyva\Admin\Model\TypeReflection;

use Magento\Framework\DB\Select;

use function array_filter as filter;
use function array_map as map;
use function array_merge as merge;
use function array_values as values;

class DbSelectColumnExtractor
{
    /**
     * @var TableColumnExtractor
     */
    private $tableColumnExtractor;

    /**
     * Initialize the instance
     *
     * @param TableColumnExtractor $tableColumnExtractor
     */
    public function __construct(TableColumnExtractor $tableColumnExtractor)
    {
        $this->tableColumnExtractor = $tableColumnExtractor;
    }

    /**
     * Get full column list
     *
     * @param Select $select
     */
    private function getFullColumnList(Select $select): array
    {
        return merge(...values(map(function (array $columnEntry) use ($select): array {
            [$correlationName, $column, $alias] = $columnEntry;
            return $column === '*'
                ? $this->expandAsterixToAllTableColumns($this->getRealTableNameIfAlias($select, $correlationName))
                : [$columnEntry];
        }, $select->getPart(Select::COLUMNS))));
    }

    /**
     * Get real table name if alias
     *
     * @param Select $select
     * @param string $aliasOrTableName
     */
    private function getRealTableNameIfAlias(Select $select, string $aliasOrTableName): string
    {
        $fromParts = $select->getPart(Select::FROM);
        return isset($fromParts[$aliasOrTableName])
            ? $fromParts[$aliasOrTableName]['tableName']
            : $aliasOrTableName;
    }

    /**
     * Expand asterix to all table columns
     *
     * @param string $tableName
     */
    private function expandAsterixToAllTableColumns(string $tableName): array
    {
        return map(function (string $column) use ($tableName): array {
            return [$tableName, $column, /* alias */ null];
        }, $this->tableColumnExtractor->getTableColumns($tableName));
    }

    /**
     * Get select columns
     *
     * @param Select $select
     */
    public function getSelectColumns(Select $select): array
    {
        return values(map(function (array $columnEntry): string {
            [$correlationName, $column, $alias] = $columnEntry;
            return $alias ?: $column;
        }, $this->getFullColumnList($select)));
    }

    /**
     * Get column type
     *
     * @param Select $select
     * @param string $key
     */
    public function getColumnType(Select $select, string $key): string
    {
        $columnEntries = filter($this->getFullColumnList($select), function (array $columnEntry) use ($key): bool {
            [$correlationName, $column, $alias] = $columnEntry;
            return $key === ($alias ?: $column);
        });
        return $columnEntries
            ? $this->extractColumnType($select, values($columnEntries)[0])
            : 'unknown';
    }

    /**
     * Extract column type
     *
     * @param Select $select
     * @param array $columnEntry
     */
    private function extractColumnType(Select $select, array $columnEntry): ?string
    {
        [$correlationName, $column, $alias] = $columnEntry;
        $tableName = $this->getRealTableNameIfAlias($select, $correlationName);

        return is_string($column)
            ? $this->tableColumnExtractor->getColumnType($tableName, $column)
            : 'string'; // for Zend_Db_Expr instances default to string type
    }

    /**
     * Extract column value
     *
     * @param string $key
     * @param mixed $object
     */
    public function extractColumnValue(string $key, $object)
    {
        if (method_exists($object, 'getData')) {
            return $object->getData($key);
        }
        if ($object instanceof \ArrayAccess) {
            return $object[$key];
        }
        return null;
    }
}
