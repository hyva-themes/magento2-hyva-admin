<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

use Magento\Framework\UrlInterface as UrlBuilder;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\LayoutInterface;

class GridButton implements GridButtonInterface
{
    /**
     * @var LayoutInterface
     */
    private $layout;

    /**
     * @var string
     */
    private $id;

    /**
     * @var string|null
     */
    private $label;

    /**
     * @var string|null
     */
    private $url;

    /**
     * @var string|null
     */
    private $onclick;

    /**
     * @var string|null
     */
    private $enabled;

    /**
     * @var string|null
     */
    private $template;

    /**
     * @var UrlBuilder
     */
    private $urlBuilder;

    /**
     * Initialize the instance
     *
     * @param LayoutInterface $layout
     * @param UrlBuilder $urlBuilder
     * @param string $id
     * @param string|null $label
     * @param string|null $url
     * @param string|null $onclick
     * @param string|null $enabled
     * @param string|null $template
     */
    public function __construct(
        LayoutInterface $layout,
        UrlBuilder $urlBuilder,
        string $id,
        ?string $label = null,
        ?string $url = null,
        ?string $onclick = null,
        ?string $enabled = null,
        ?string $template = null
    ) {
        $this->layout     = $layout;
        $this->urlBuilder = $urlBuilder;
        $this->id         = $id;
        $this->label      = $label;
        $this->url        = $url;
        $this->onclick    = $onclick;
        $this->enabled    = $enabled;
        $this->template   = $template;
    }

    /**
     * @inheritdoc
     */
    public function getHtml(): string
    {
        return $this->enabled !== 'false'
            ? $this->createTemplateBlock()->toHtml()
            : '';
    }

    /**
     * Create template block
     */
    private function createTemplateBlock(): Template
    {
        /** @var Template $block */
        $block = $this->layout->createBlock(Template::class);
        $block->setTemplate($this->getTemplate() ?? 'Hyva_Admin::grid/button.phtml');
        $block->assign('button', $this);

        return $block;
    }

    /**
     * Get template
     */
    private function getTemplate(): ?string
    {
        return $this->template;
    }

    /**
     * @inheritdoc
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @inheritdoc
     */
    public function getLabel(): string
    {
        $label = (string) $this->label;
        return $label !== '' ? $label : ucfirst($this->id);
    }

    /**
     * @inheritdoc
     */
    public function getUrl(): string
    {
        return isset($this->url) ? $this->urlBuilder->getUrl($this->url) : '';
    }

    /**
     * @inheritdoc
     */
    public function getOnClick(): ?string
    {
        return $this->onclick;
    }
}
