<?php declare(strict_types=1);

namespace Hyva\Admin\Model;

use Magento\Catalog\Model\Product\Image\UrlBuilder as ImageUrlBuilder;
use Magento\Framework\App\State as AppState;
use Magento\Framework\Escaper;
use Magento\Framework\View\DesignInterface;

class ProductMediaInBackend
{
    /**
     * @var ImageUrlBuilder
     */
    private $imageUrlBuilder;

    /**
     * @var Escaper
     */
    private $escaper;

    /**
     * Initialize the instance
     *
     * @param ImageUrlBuilder $imageUrlBuilder
     * @param Escaper $escaper
     */
    public function __construct(
        ImageUrlBuilder $imageUrlBuilder,
        Escaper $escaper
    ) {
        $this->imageUrlBuilder = $imageUrlBuilder;
        $this->escaper         = $escaper;
    }

    /**
     * Get image html element
     *
     * @param string $file
     * @param string $altText
     * @param string $productImageType
     */
    public function getImageHtmlElement(
        string $file,
        string $altText,
        string $productImageType = 'product_listing_thumbnail'
    ): string {
        return sprintf(
            '<img src="%s" alt="%s" loading="lazy" />',
            $this->escaper->escapeHtmlAttr($this->getImageUrl($file, $productImageType)),
            $this->escaper->escapeHtmlAttr($altText)
        );
    }

    /**
     * Get image url
     *
     * @param string $file
     * @param string $productImageType
     */
    public function getImageUrl(string $file, string $productImageType = 'product_listing_thumbnail'): string
    {
        return $this->imageUrlBuilder->getUrl($file, $productImageType);
    }
}
