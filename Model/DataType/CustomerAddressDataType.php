<?php declare(strict_types=1);

namespace Hyva\Admin\Model\DataType;

use Hyva\Admin\Api\DataTypeInterface;
use Magento\Customer\Api\Data\AddressInterface;

use Magento\Customer\Model\Address\AddressModelInterface;
use function array_filter as filter;
use function array_map as map;

class CustomerAddressDataType implements DataTypeInterface
{
    public const TYPE_MAGENTO_CUSTOMER_ADDRESS = 'magento_customer_address';

    /**
     * @inheritdoc
     */
    public function valueToTypeCode($value): ?string
    {
        return $this->isAddressInstance($value)
            ? self::TYPE_MAGENTO_CUSTOMER_ADDRESS
            : null;
    }

    /**
     * @inheritdoc
     */
    public function typeToTypeCode(string $type): ?string
    {
        return $this->isAddressClassName($type)
            ? self::TYPE_MAGENTO_CUSTOMER_ADDRESS
            : null;
    }

    /**
     * Is address instance
     *
     * @param mixed $value
     */
    private function isAddressInstance($value): bool
    {
        return is_object($value) && ($value instanceof AddressInterface || $value instanceof AddressModelInterface);
    }

    /**
     * Is address class name
     *
     * @param mixed $value
     */
    private function isAddressClassName($value): bool
    {
        return is_string($value) &&
            (is_subclass_of($value, AddressInterface::class) || is_subclass_of($value, AddressModelInterface::class));
    }

    /**
     * To string
     *
     * @param AddressInterface|null $value
     * @return string|null
     */
    public function toString($value): ?string
    {
        return $this->valueToTypeCode($value)
            ? $this->renderAddress($value)
            : null;
    }

    /**
     * @inheritdoc
     */
    public function toHtmlRecursive($value, $maxRecursionDepth = self::UNLIMITED_RECURSION): ?string
    {
        return $this->toString($value);
    }

    /**
     * Render address
     *
     * @param AddressInterface|AddressModelInterface|null $value
     * @return string
     */
    private function renderAddress($value): string
    {
        $parts = [
            $value->getFirstname() . ' ' . $value->getLastname(),
            implode(', ', filter($value->getStreet() ?? [])),
            $value->getCity(),
            $value->getPostcode(),
            $value->getCountryId(),
        ];
        return implode(', ', filter(map('trim', $parts)));
    }
}
