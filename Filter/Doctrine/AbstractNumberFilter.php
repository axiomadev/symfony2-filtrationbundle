<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\ExecutionContextInterface;
use Axioma\FiltrationBundle\Filter\AbstractNumberFilter as BaseNumberFilter;

/**
 * Class AbstractNumberFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine
 *
 * @abstract
 *
 * @Assert\Callback({"validate"})
 */
abstract class AbstractNumberFilter extends BaseNumberFilter
{
    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('fromValue', 'integer', array(
            'label'    => 'от',
            'required' => false,
            'attr'     => array(
                'class' => 'number-range',
            ),
        ));
        $form->add('toValue', 'integer', array(
            'label'    => 'до',
            'required' => false,
            'attr'     => array(
                'class' => 'number-range',
            ),
        ));
    }

    /**
     * Validate values
     *
     * @param ExecutionContextInterface $context
     */
    public function validate(ExecutionContextInterface $context)
    {
        if ($this->getFromValue() && $this->getToValue() && $this->getFromValue() > $this->getToValue()) {
            $context->addViolationAt('fromValue', 'Начальное значение не может быть больше конечного');
        }
    }
}