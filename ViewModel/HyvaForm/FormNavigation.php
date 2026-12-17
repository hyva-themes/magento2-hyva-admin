<?php declare(strict_types=1);

namespace Hyva\Admin\ViewModel\HyvaForm;

class FormNavigation implements FormNavigationInterface
{
    /**
     * @var string
     */
    private $formName;

    /**
     * Initialize the instance
     *
     * @param string $formName
     */
    public function __construct(string $formName)
    {
        $this->formName = $formName;
    }

    /**
     * @inheritdoc
     */
    public function getButtons(): array
    {
        return [];
    }
}
