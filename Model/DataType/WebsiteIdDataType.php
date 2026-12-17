<?php declare(strict_types=1);

namespace Hyva\Admin\Model\DataType;

use Hyva\Admin\Api\DataTypeValueToStringConverterInterface;
use Magento\Framework\Escaper;
use Magento\Store\Model\System\Store as SystemStore;

use function array_map as map;

class WebsiteIdDataType implements DataTypeValueToStringConverterInterface
{
    public const TYPE_STORE_ID = 'website_id';

    /**
     * @var SystemStore
     */
    private $systemStore;

    /**
     * Initialize the instance
     *
     * @param SystemStore $systemStore
     */
    public function __construct(SystemStore $systemStore)
    {
        $this->systemStore = $systemStore;
    }

    /**
     * @inheritdoc
     */
    public function toString($value): ?string
    {
        $websiteIds = is_array($value) ? $value : [$value];

        return in_array(0, $websiteIds) && count($websiteIds) === 1
            ? $this->getAllWebsitesLabel()
            : implode(', ', map(function ($websiteId): string {
                return $this->systemStore->getWebsiteName($websiteId);
            }, $websiteIds));
    }

    /**
     * @inheritdoc
     */
    public function toHtmlRecursive($value, $maxRecursionDepth = self::UNLIMITED_RECURSION): ?string
    {
        return $this->toString($value);
    }

    /**
     * Get all websites label
     */
    private function getAllWebsitesLabel(): string
    {
        return (string) __('All Websites');
    }
}
