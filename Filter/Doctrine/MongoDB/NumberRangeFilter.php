<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractNumberRangeFilter as BaseNumberRangeFilter;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class NumberRangeFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class NumberRangeFilter extends BaseNumberRangeFilter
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
                ->field($this->getName() . $this->getFromPostfix())
                ->gte($this->getFromValue());
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $queryBuilder
                ->field($this->getName() . $this->getFromPostfix())->gte($this->getFromValue())
                ->field($this->getName() . $this->getFromPostfix())->lte($this->getToValue())
                ->field($this->getName() . $this->getToPostfix())->gte($this->getFromValue())
                ->field($this->getName() . $this->getToPostfix())->lte($this->getToValue());
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $queryBuilder
                ->field($this->getName() . $this->getToPostfix())
                ->lte($this->getToValue());
        }

        return $this;
    }
}