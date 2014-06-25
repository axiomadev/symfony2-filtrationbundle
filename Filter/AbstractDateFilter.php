<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\FormInterface;

/**
 * Class AbstractDateFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractDateFilter extends AbstractFilter
{
    /**
     * @var \DateTime $value
     */
    protected $fromValue;

    /**
     * @var \DateTime $toValue
     */
    protected $toValue;

    /**
     * Defines if filter must be treated as ranged filter.
     *
     * @var bool
     */
    protected $treatAsRangedFilter = false;

    /**
     * Defines if filter values need to be excluded.
     *
     * @var bool
     */
    protected $exclude;

    /**
     * Get fromValue
     *
     * @return \DateTime
     */
    public function getFromValue()
    {
        return $this->fromValue;
    }

    /**
     * Set fromValue
     *
     * @param \DateTime $fromValue
     *
     * @return self
     */
    public function setFromValue($fromValue)
    {
        $this->fromValue = $fromValue;

        return $this;
    }

    /**
     * Get toValue
     *
     * @return \DateTime
     */
    public function getToValue()
    {
        return $this->toValue;
    }

    /**
     * Set toValue
     *
     * @param \DateTime $toValue
     *
     * @return self
     */
    public function setToValue($toValue)
    {
        $this->toValue = $toValue;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function setFormOptions(array $options)
    {
        if ($this->getIsFilterLinked()) {
            throw new \Exception('Sorry, but you are not allowed to set title on linked filter.');
        }

        $this->formOptions = array_merge(array(
            'label_range_from' => 'от',
            'label_range_to'   => 'до',
            'label_exact'      => 'дата',
            'widget'           => 'single_text',
            'format'           => 'dd/MM/yyyy',
            'required'         => false
        ), $options);

        return $this;
    }

    /**
     * Applies ranged date form fields.
     *
     * @var FormInterface $form
     *
     * @return $this
     */
    protected function appendRangedDateFormFields(FormInterface $form)
    {
        $form->add('fromValue', 'date', array(
            'label'    => $this->formOptions['label_range_from'],
            'widget'   => $this->formOptions['widget'],
            'format'   => $this->formOptions['format'],
            'required' => $this->formOptions['required'],
            'attr'     => $this->formOptions['attr']
        ));

        $form->add('toValue', 'date', array(
            'label'    => $this->formOptions['label_range_to'],
            'widget'   => $this->formOptions['widget'],
            'format'   => $this->formOptions['format'],
            'required' => $this->formOptions['required'],
            'attr'     => $this->formOptions['attr']
        ));

        return $this;
    }

    /**
     * Applies exact date form fields.
     *
     * @var FormInterface $form
     *
     * @return $this
     */
    protected function appendExactDateFormFields(FormInterface $form)
    {
        $form->add('toValue', 'date', array(
            'label'    => $this->formOptions['label_exact'],
            'widget'   => $this->formOptions['widget'],
            'format'   => $this->formOptions['format'],
            'required' => $this->formOptions['required']
        ));

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        if ($this->getTreatAsRangedFilter()) {
            $this->appendRangedDateFormFields($form);
        }

        $this->appendExactDateFormFields($form);
    }

    /**
     * @param boolean $treatAsRangedFilter
     *
     * @return self
     */
    public function setTreatAsRangedFilter($treatAsRangedFilter)
    {
        $this->treatAsRangedFilter = $treatAsRangedFilter;

        return $this;
    }

    /**
     * @return boolean
     */
    public function getTreatAsRangedFilter()
    {
        return $this->treatAsRangedFilter;
    }

    /**
     * @param boolean $exclude
     *
     * @return static
     */
    public function setExclude($exclude)
    {
        $this->exclude = $exclude;

        return $this;
    }

    /**
     * @return boolean
     */
    public function getExclude()
    {
        return $this->exclude;
    }
}