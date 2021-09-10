<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractNumberFilter;
use Doctrine\MongoDB\Query\Builder;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormInterface;

/**
 * Class NumberFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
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

        if ($this->getFromValue() && !$this->getToValue()) {
            $queryBuilder
                ->field($this->getFieldName())->gte($this->getFromValue());
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $queryBuilder
                ->field($this->getFieldName())->gte($this->getFromValue())
                ->field($this->getFieldName())->lte($this->getToValue());
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $queryBuilder
                ->field($this->getFieldName())->lte($this->getToValue());
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add($this->fromValuePropName, IntegerType::class, array(
            'label'         => 'от',
            'required'      => false,
            'attr'          => array(
                'class' => 'number-range',
            ),
            'property_path' => 'fromValue',
        ));
        $form->add($this->toValuePropName, IntegerType::class, array(
            'label'         => 'до',
            'required'      => false,
            'attr'          => array(
                'class' => 'number-range',
            ),
            'property_path' => 'toValue',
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
