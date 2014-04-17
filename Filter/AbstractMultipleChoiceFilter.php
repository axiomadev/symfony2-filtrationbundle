<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\FormInterface;

/**
 * Class AbstractMultipleChoiceFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractMultipleChoiceFilter extends AbstractFilter
{
    /**
     * @var array $values
     */
    protected $values = array();

    /**
     * @var array $choices
     */
    protected $choices = array();

    /**
     * Get choices
     *
     * @return array
     */
    public function getChoices()
    {
        return $this->choices;
    }

    /**
     * Set choices
     *
     * @param array $choices
     *
     * @return static
     */
    public function setChoices(array $choices)
    {
        $this->choices = $choices;

        return $this;
    }

    /**
     * Add choice
     *
     * @param array $choice
     *
     * @return static
     */
    public function addChoice(array $choice)
    {
        $this->choices = array_merge($this->choices, $choice);
    }

    /**
     * Get values
     *
     * @return array
     */
    public function getValues()
    {
        return $this->values;
    }

    /**
     * Set values
     *
     * @param array $values
     *
     * @return static
     */
    public function setValues( $values)
    {
        $this->values = $values;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('values', 'choice', array_merge(array(
            'choices'  => $this->getChoices(),
            'expanded' => true,
            'multiple' => true,
            'label'    => $this->getTitle(),
            'required' => false,
            'data'     => $this->defaultValues
        ), $this->getFormOptions()));
    }
}