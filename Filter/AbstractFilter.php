<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\FormInterface;

/**
 * Class AbstractFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractFilter
{
    /**
     * Name of the property associated with the filter
     *
     * @var string $name
     */
    private $name;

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
     * Constructor
     *
     * @param null  $name
     * @param null  $title
     * @param array $formOptions
     */
    public function __construct($name = null, $title = null, $formOptions = array())
    {
        $this->setName($name);
        $this->setTitle($title);
        $this->setFormOptions($formOptions);
    }

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set name
     *
     * @param string $name
     *
     * @return AbstractFilter
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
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
     * Append corresponding filter form fields to the form.
     *
     * @abstract
     *
     * @param FormInterface $form
     *
     * @return self
     */
    public abstract function appendFormFieldsToForm(FormInterface $form);

    /**
     * Applies filter to Query Builder object.
     *
     * @abstract
     *
     * @param \Doctrine\ORM\QueryBuilder|\Doctrine\MongoDB\Query\Builder $queryBuilder
     *
     * @return self
     */
    public abstract function applyFilter($queryBuilder);
}