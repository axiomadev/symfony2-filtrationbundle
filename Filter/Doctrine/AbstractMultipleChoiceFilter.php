<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine;

use Symfony\Component\Form\FormInterface;
use Axioma\FiltrationBundle\Filter\AbstractMultipleChoiceFilter as BaseMultipleChoiceFilter;

/**
 * Class AbstractMultipleChoiceFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine
 *
 * @abstract
 */
abstract class AbstractMultipleChoiceFilter extends BaseMultipleChoiceFilter
{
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
        ), $this->getFormOptions()));
    }

    /**
     * {@inheritDoc}
     */
    public function getFormWidgetAbstractHeight()
    {
        $formOptions = array_merge(array(
            'expanded' => true,
            'multiple' => true,
        ), $this->getFormOptions());

        if (!$formOptions['multiple']) {
            return 1;
        } elseif (!$formOptions['expanded']) {
            return 5;
        }

        return sizeof($this->choices);
    }
}