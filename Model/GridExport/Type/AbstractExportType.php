<?php declare(strict_types=1);

namespace Hyva\Admin\Model\GridExport\Type;

use Hyva\Admin\Model\GridExport\HyvaGridExportInterface;
use function array_map as map;

use Hyva\Admin\Model\GridExport\ExportTypeInterface;
use Hyva\Admin\ViewModel\HyvaGrid\ColumnDefinitionInterface;
use Hyva\Admin\ViewModel\HyvaGridInterface;
use Magento\Framework\App\Filesystem\DirectoryList;

abstract class AbstractExportType implements ExportTypeInterface
{
    /**
     * @var HyvaGridExportInterface
     */
    private $grid;

    /**
     * @var string
     */
    private $fileName;

    /**
     * @var string
     */
    private $contentType = 'application/octet-stream';

    /**
     * Initialize the instance
     *
     * @param HyvaGridExportInterface $grid
     * @param string $fileName
     */
    public function __construct(HyvaGridExportInterface $grid, string $fileName)
    {
        $this->grid     = $grid;
        $this->fileName = $fileName;
    }

    /**
     * @inheritdoc
     */
    public function getFileName(): string
    {
        return $this->fileName;
    }

    /**
     * @inheritdoc
     */
    public function getContentType(): string
    {
        return $this->contentType;
    }

    /**
     * @inheritdoc
     */
    public function getExportDir(): string
    {
        return DirectoryList::VAR_DIR;
    }

    /**
     * Get grid
     */
    protected function getGrid(): HyvaGridExportInterface
    {
        return $this->grid;
    }

    /**
     * Get header data
     */
    protected function getHeaderData(): array
    {
        return map(function (ColumnDefinitionInterface $column): string {
            return $column->getLabel();
        }, $this->grid->getColumnDefinitions());
    }

    /**
     * Iterate grid
     */
    protected function iterateGrid(): \Iterator
    {
        $searchCriteria = $this->grid->getSearchCriteria();
        $searchCriteria->setPageSize(200);
        $searchCriteria->setCurrentPage(1);
        $current = 0;
        do {
            foreach ($this->grid->getRowsForSearchCriteria($searchCriteria) as $row) {
                yield $current++ => $row;
            }
            $searchCriteria->setCurrentPage($searchCriteria->getCurrentPage() + 1);
        } while ($current < $this->grid->getTotalRowsCount());
    }

    /**
     * @inheritdoc
     */
    abstract public function createFileToDownload(): void;
}
