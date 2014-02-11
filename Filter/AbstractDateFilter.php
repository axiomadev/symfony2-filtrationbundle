<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\FormInterface;

/**
 * Class AbstractDateFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractDateFilter extends AbstractBaseDateFilter
{
    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('fromValue', 'date', array(
            'label'    => 'от',
            'widget'   => 'single_text',
            'format'   => 'dd/MM/yyyy',
            'required' => false,
            'attr'     => array(
                'class' => 'date-from',
            ),
        ));
        $form->add('toValue', 'date', array(
            'label'    => 'до',
            'widget'   => 'single_text',
            'format'   => 'dd/MM/yyyy',
            'required' => false,
            'attr'     => array(
                'class' => 'date-till',
            ),
        ));
    }
}