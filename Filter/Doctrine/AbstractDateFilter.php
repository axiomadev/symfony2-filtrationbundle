<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine;

use Symfony\Component\Form\FormInterface;
use Axioma\FiltrationBundle\Filter\AbstractDateFilter as BaseDateFilter;

/**
 * Class AbstractDateFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine
 *
 * @abstract
 */
abstract class AbstractDateFilter extends BaseDateFilter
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