<?php

namespace Axioma\FiltrationBundle\Filter;

use Axioma\FiltrationBundle\Model\ItemInterface;
use Axioma\FiltrationBundle\Model\LinkedItemsInterface;
use Symfony\Component\Form\FormInterface;

/**
 * Class AbstractFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractFilter extends AbstractBaseFilter implements LinkedItemsInterface
{
    /**
     * Title of the filter
     *
     * @var string $title
     */
    private $title;

    /**
     * @var array $formOptions
     */
    private $formOptions = array();

    /**
     * Contains an linked items to the sorting item (e.g. Sphinx).
     *
     * @var array
     */
    protected $linkedItems = array();

    /**
     * Constructor
     *
     * @param null  $name
     * @param null  $title
     * @param array $formOptions
     */
    public function __construct($name = null, $title = null, $formOptions = array())
    {
        parent::__construct($name);

        $this->setTitle($title);
        $this->setFormOptions($formOptions);
    }

    /**
     * Get title
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set title
     *
     * @param string $title
     *
     * @return AbstractFilter
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Set options for the form fields
     *
     * @param array $options
     *
     * @return AbstractFilter
     */
    public function setFormOptions(array $options)
    {
        $this->formOptions = $options;
    }

    /**
     * Get form options
     *
     * @return array
     */
    public function getFormOptions()
    {
        return $this->formOptions;
    }

    /**
     * Get abstract height of form widget associated with this filter
     *
     * @return int
     */
    public function getFormWidgetAbstractHeight()
    {
        return 2;
    }

    /**
     * Return array of options that need to be passed to form view
     *
     * @return array
     */
    public function getFormViewOptions()
    {
        return array();
    }

    /**
     * {@inheritdoc}
     */
    public function setLinkedItems(array $linkedItems = array())
    {
        foreach ($linkedItems as $k => $linkedItem) {
            if (!($linkedItem instanceof AbstractBaseFilter)) {
                throw new \Exception();
            }

            $linkedItems[$k] = $this->prepareLinkedItem($linkedItem);
        }

        $this->linkedItems = $linkedItems;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getLinkedItems()
    {
        return $this->linkedItems;
    }

    /**
     * {@inheritdoc}
     */
    public function addLinkedItem(ItemInterface $item)
    {
        $this->linkedItems[] = $this->prepareLinkedItem($item);

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function hasLinkedItems()
    {
        return count($this->linkedItems) > 0;
    }

    /**
     * Prepares linked item with default values.
     *
     * @param AbstractBaseFilter $item
     *
     * @return AbstractBaseFilter
     */
    private function prepareLinkedItem(AbstractBaseFilter $item)
    {
        if ($item->getName() === null) {
            $item->setName($this->getName());
        }

        return $item;
    }

    /**
     * Append corresponding filter form fields to the form.
     *
     * @abstract
     *
     * @param FormInterface $form
     *
     * @return self
     */
    public abstract function appendFormFieldsToForm(FormInterface $form);
}