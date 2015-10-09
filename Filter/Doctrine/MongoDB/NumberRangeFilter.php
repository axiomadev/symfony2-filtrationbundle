<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractNumberRangeFilter;
use Doctrine\MongoDB\Query\Builder;
use Symfony\Component\Form\FormInterface;

/**
 * Class NumberRangeFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class NumberRangeFilter extends AbstractNumberRangeFilter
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
                ->field($this->getFieldName() . $this->getFromPostfix())
                ->gte($this->getFromValue());
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $queryBuilder
                ->field($this->getFieldName() . $this->getFromPostfix())->gte($this->getFromValue())
                ->field($this->getFieldName() . $this->getFromPostfix())->lte($this->getToValue())
                ->field($this->getFieldName() . $this->getToPostfix())->gte($this->getFromValue())
                ->field($this->getFieldName() . $this->getToPostfix())->lte($this->getToValue());
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $queryBuilder
                ->field($this->getFieldName() . $this->getToPostfix())
                ->lte($this->getToValue());
        }

        return $this;
    }
}