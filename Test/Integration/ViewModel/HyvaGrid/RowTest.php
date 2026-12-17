<?php declare(strict_types=1);

namespace Hyva\Admin\Test\Integration\ViewModel\HyvaGrid;

use Hyva\Admin\ViewModel\HyvaGrid\CellInterface;
use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;
use Hyva\Admin\ViewModel\HyvaGrid\Row;
use Hyva\Admin\ViewModel\HyvaGrid\RowInterface;
use Magento\TestFramework\ObjectManager;
use PHPUnit\Framework\TestCase;

/**
 * @magentoAppArea adminhtml
 */
class RowTest extends TestCase
{
    public function testIsKnownToObjectManager(): void
    {
        $row = ObjectManager::getInstance()->create(RowInterface::class, ['cells' => []]);
        $this->assertInstanceOf(Row::class, $row);
    }

    public function testReturnsArrayWithCells(): void
    {
        $objectManager = ObjectManager::getInstance();

        $columnDefinition = $objectManager->create(
            ColumnDefinitionInterface::class,
            ['key' => 'foo', 'isVisible' => true]
        );
        $cells = [
            $objectManager->create(CellInterface::class, ['value' => true, 'columnDefinition' => $columnDefinition]),
        ];
        /** @var RowInterface $row */
        $row = $objectManager->create(RowInterface::class, ['cells' => $cells]);

        $actualCells = $row->getCells();
        $this->assertCount(1, $actualCells);
        $this->assertSame($cells, $actualCells);
    }
}
