<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractNumberFilter;
use Doctrine\ORM\QueryBuilder as Builder;
use Symfony\Component\Form\FormInterface;

/**
 * Class NumberFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class NumberFilter extends AbstractNumberFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        // todo: implement orm filtration

        return $this;
    }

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