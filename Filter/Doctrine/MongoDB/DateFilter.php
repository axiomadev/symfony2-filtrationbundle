<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractDateFilter;
use Doctrine\MongoDB\Query\Builder;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormInterface;

/**
 * Class DateFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class DateFilter extends AbstractDateFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        if ($this->getFromValue()) {
            $this->getFromValue()->setTime(0, 0, 0);
        }

        if ($this->getToValue()) {
            $this->getToValue()->setTime(23, 59, 59);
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
                ->addOr(
                    $queryBuilder->expr()
                        ->field($this->getFieldName())->gte($this->getFromValue())
                )
                ->addOr(
                    $queryBuilder->expr()
                        ->field($this->getFieldName())->lte($this->getToValue())
                );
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
        $form->add($this->fromValuePropName, DateType::class, array(
            'label'         => 'от',
            'widget'        => 'single_text',
            'format'        => 'dd/MM/yyyy',
            'required'      => false,
            'attr'          => array(
                'class' => 'date-from',
            ),
            'property_path' => 'fromValue',
        ));
        $form->add($this->toValuePropName, DateType::class, array(
            'label'         => 'до',
            'widget'        => 'single_text',
            'format'        => 'dd/MM/yyyy',
            'required'      => false,
            'attr'          => array(
                'class' => 'date-till',
            ),
            'property_path' => 'toValue',
        ));
    }
}
