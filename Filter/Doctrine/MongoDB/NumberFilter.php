<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractNumberFilter as DoctrineNumberFilter;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class NumberFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class NumberFilter extends DoctrineNumberFilter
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
                ->field($this->getName())->gte($this->getFromValue());
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $queryBuilder
                ->field($this->getName())->gte($this->getFromValue())
                ->field($this->getName())->lte($this->getToValue());
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $queryBuilder
                ->field($this->getName())->lte($this->getToValue());
        }

        return $this;
    }
}