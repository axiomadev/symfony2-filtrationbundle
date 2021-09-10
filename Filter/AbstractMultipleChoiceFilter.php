<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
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
     * Submitted values.
     *
     * @var array $values
     */
    protected $values = array();

    /**
     * Predefined choices.
     *
     * @var array $choices
     */
    protected $choices = array();

    /**
     * Gets choices.
     *
     * @return array
     */
    public function getChoices()
    {
        return $this->choices;
    }

    /**
     * Sets choices.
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
     * Adds choice.
     *
     * @param array $choice Array with structure ['choice_id' => 'choice_title']
     *
     * @return static
     */
    public function addChoice(array $choice)
    {
        $this->choices = array_merge($this->choices, $choice);

        return $this;
    }

    /**
     * Gets values.
     *
     * @return array
     */
    public function getValues()
    {
        return $this->values;
    }

    /**
     * Sets values.
     *
     * @param array $values
     *
     * @return static
     */
    public function setValues($values)
    {
        $this->values = $values;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add($this->valuePropName, ChoiceType::class, array_merge(array(
            'choices'       => $this->getChoices(),
            'expanded'      => true,
            'multiple'      => true,
            'label'         => $this->getTitle(),
            'required'      => false,
            'data'          => $this->defaultValues,
            'property_path' => 'values',
        ), $this->getFormOptions()));

        return $this;
    }
}
