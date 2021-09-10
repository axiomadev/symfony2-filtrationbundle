<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormInterface;

/**
 * Class AbstractDateRangeFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractDateRangeFilter extends AbstractDateFilter
{
    /**
     * @var string
     */
    protected $fromPostfix = '_from';

    /**
     * @var string
     */
    protected $toPostfix = '_to';

    /**
     * Defines if the filter is datetime range.
     *
     * @var bool
     */
    protected $datetime = false;

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add($this->fromValuePropName, DateType::class, array(
            'label'         => $this->formOptions['label_range_from'],
            'widget'        => $this->formOptions['widget'],
            'format'        => $this->formOptions['format'],
            'required'      => $this->formOptions['required'],
            'property_path' => 'fromValue',
        ));

        $form->add($this->toValuePropName, DateType::class, array(
            'label'         => $this->formOptions['label_range_to'],
            'widget'        => $this->formOptions['widget'],
            'format'        => $this->formOptions['format'],
            'required'      => $this->formOptions['required'],
            'property_path' => 'toValue',
        ));

        return $this;
    }

    /**
     * @param boolean $datetime
     *
     * @return static
     */
    public function setDatetime($datetime)
    {
        $this->datetime = $datetime;

        return $this;
    }

    /**
     * @return boolean
     */
    public function getDatetime()
    {
        return $this->datetime;
    }

    /**
     * @param string $fromPostfix
     *
     * @return static
     */
    public function setFromPostfix($fromPostfix)
    {
        $this->fromPostfix = $fromPostfix;

        return $this;
    }

    /**
     * @return string
     */
    public function getFromPostfix()
    {
        return $this->fromPostfix;
    }

    /**
     * @param string $toPostfix
     *
     * @return static
     */
    public function setToPostfix($toPostfix)
    {
        $this->toPostfix = $toPostfix;

        return $this;
    }

    /**
     * @return string
     */
    public function getToPostfix()
    {
        return $this->toPostfix;
    }
}
