<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractDateFilter as DoctrineDateFilter;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class DateFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class DateFilter extends DoctrineDateFilter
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
                ->field($this->getName())->gte($this->getFromValue());
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $queryBuilder
                ->addOr(
                    $queryBuilder->expr()
                        ->field($this->getName())->gte($this->getFromValue())
                )
                ->addOr(
                    $queryBuilder->expr()
                        ->field($this->getName())->lte($this->getToValue())
                );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $queryBuilder
                ->field($this->getName())->lte($this->getToValue());
        }

        return $this;
    }
}