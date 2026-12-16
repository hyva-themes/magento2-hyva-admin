<?php declare(strict_types=1);

namespace Hyva\Admin\Model\DataType;

use Hyva\Admin\Api\DataTypeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Stdlib\DateTime\DateTimeFormatterInterface;

class DateTimeDataType implements DataTypeInterface
{
    public const TYPE_DATETIME = 'datetime';

    /**
     * @var DateTimeFormatterInterface
     */
    private $dateTimeFormatter;

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * Initialize the instance
     *
     * @param DateTimeFormatterInterface $dateTimeFormatter
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        DateTimeFormatterInterface $dateTimeFormatter,
        ScopeConfigInterface $scopeConfig
    ) {
        $this->dateTimeFormatter = $dateTimeFormatter;
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @inheritdoc
     */
    public function valueToTypeCode($value): ?string
    {
        return is_string($value) && preg_match('/^\d{4}-\d\d-\d\d[ T]\d\d:\d\d:\d\d(?:\+\d\d:\d\d)?/', $value)
            ? self::TYPE_DATETIME
            : null;
    }

    /**
     * @inheritdoc
     */
    public function typeToTypeCode(string $type): ?string
    {
        return $type === self::TYPE_DATETIME ? self::TYPE_DATETIME : null;
    }

    /**
     * @inheritdoc
     */
    public function toString($value): ?string
    {
        return $this->valueToTypeCode($value)
            ? $this->dateTimeFormatter->formatObject(
                (new \DateTimeImmutable($value))->setTimezone(
                    new \DateTimeZone($this->scopeConfig->getValue('general/locale/timezone'))
                )
            )
            : null;
    }

    /**
     * @inheritdoc
     */
    public function toHtmlRecursive($value, $maxRecursionDepth = self::UNLIMITED_RECURSION): ?string
    {
        return $this->toString($value);
    }
}
