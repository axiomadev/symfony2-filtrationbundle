<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine;

use Symfony\Component\Form\FormInterface;
use Axioma\FiltrationBundle\Filter\AbstractBooleanFilter as BaseBooleanFilter;

/**
 * Class AbstractBooleanFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine
 *
 * @abstract
 */
abstract class AbstractBooleanFilter extends BaseBooleanFilter
{
    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('value', 'choice', array(
            'label'       => $this->getTitle(),
            'expanded'    => true,
            'required'    => false,
            'empty_value' => false,
            'choices'     => array(
                1 => 'Да',
                0 => 'Нет',
            ),
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function getFormViewOptions()
    {
        return array(
            'inline' => true,
        );
    }
}