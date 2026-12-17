<?php declare(strict_types=1);

namespace Hyva\Admin\Model\DataType;

use Hyva\Admin\Api\DataTypeInterface;
use Magento\Catalog\Api\Data\ProductInterface;

class ProductDataType implements DataTypeInterface
{
    public const MAGENTO_PRODUCT = 'magento_product';

    /**
     * @inheritdoc
     */
    public function valueToTypeCode($value): ?string
    {
        return $this->isProductInstance($value)
            ? self::MAGENTO_PRODUCT
            : null;
    }

    /**
     * @inheritdoc
     */
    public function typeToTypeCode(string $type): ?string
    {
        return $this->isProductClassName($type)
            ? self::MAGENTO_PRODUCT
            : null;
    }

    /**
     * Is product instance
     *
     * @param mixed $value
     */
    private function isProductInstance($value): bool
    {
        return is_object($value) && $value instanceof ProductInterface;
    }

    /**
     * Is product class name
     *
     * @param mixed $value
     */
    private function isProductClassName($value): bool
    {
        return is_string($value) && is_subclass_of($value, ProductInterface::class);
    }

    /**
     * To string
     *
     * @param ProductInterface|mixed $value
     * @return string|null
     */
    public function toString($value): ?string
    {
        return $this->valueToTypeCode($value)
            ? $this->getDisplayName($value)
            : null;
    }

    /**
     * Get display name
     *
     * @param ProductInterface $product
     */
    private function getDisplayName(ProductInterface $product): string
    {
        return (string) ($product->getName() ?? $product->getSku() ?? $product->getId() ?? '(not initialized)');
    }

    /**
     * @inheritdoc
     */
    public function toHtmlRecursive($value, $maxRecursionDepth = self::UNLIMITED_RECURSION): ?string
    {
        return $this->valueToTypeCode($value)
            ? sprintf('%s [SKU %s]', $this->getDisplayName($value), $value->getSku() ?? '?')
            : null;
    }
}
