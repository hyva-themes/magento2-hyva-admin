<?php

namespace Hyva\Admin\Model\GridExport;

interface ExportTypeInterface
{

    /**
     * Get file name
     */
    public function getFileName(): string;

    /**
     * Get content type
     */
    public function getContentType(): string;

    /**
     * Create file to download
     */
    public function createFileToDownload();

    /**
     * Get export dir
     */
    public function getExportDir(): string;
}
