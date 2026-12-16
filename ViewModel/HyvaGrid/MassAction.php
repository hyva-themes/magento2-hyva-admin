<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaGrid;

class MassAction implements MassActionInterface
{

    /**
     * @var string
     */
    private $id;

    /**
     * @var string
     */
    private $url;

    /**
     * @var string
     */
    private $label;

    /**
     * @var bool
     */
    private $requireConfirmation;

    /**
     * Initialize the instance
     *
     * @param string $id
     * @param string $url
     * @param string $label
     * @param bool $requireConfirmation
     */
    public function __construct(string $id, string $url, string $label, bool $requireConfirmation = false)
    {
        $this->id                  = $id;
        $this->url                 = $url;
        $this->label               = $label;
        $this->requireConfirmation = $requireConfirmation;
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
    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * @inheritdoc
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @inheritdoc
     */
    public function requireConfirmation(): bool
    {
        return $this->requireConfirmation;
    }
}
