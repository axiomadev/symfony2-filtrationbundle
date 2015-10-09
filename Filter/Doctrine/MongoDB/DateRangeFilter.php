<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractDateRangeFilter;
use Doctrine\MongoDB\Query\Builder;
use Symfony\Component\Form\FormInterface;

/**
 * Class DateRangeFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class DateRangeFilter extends AbstractDateRangeFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        if (!$this->datetime) {
            if ($this->getFromValue()) {
                $this->getFromValue()->setTime(0, 0, 0);
            }

            if ($this->getToValue()) {
                $this->getToValue()->setTime(23, 59, 59);
            }
        }

        if ($this->getFromValue() && !$this->getToValue()) {
            $queryBuilder
                ->field($this->getFieldName() . $this->getFromPostfix())->gte($this->getFromValue())
                ->field($this->getFieldName() . $this->getToPostfix())->gte($this->getFromValue());
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $queryBuilder
                ->addAnd(
                    $queryBuilder->expr(
                        $queryBuilder
                            ->field($this->getFieldName() . $this->getFromPostfix())->gte($this->getFromValue())
                            ->field($this->getFieldName() . $this->getFromPostfix())->lte($this->getToValue())
                    )
                )
                ->addAnd(
                    $queryBuilder->expr(
                        $queryBuilder
                            ->field($this->getFieldName() . $this->getToPostfix())->gte($this->getFromValue())
                            ->field($this->getFieldName() . $this->getToPostfix())->lte($this->getToValue())
                    )
                );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $queryBuilder
                ->field($this->getFieldName() . $this->getFromPostfix())->lte($this->getToValue())
                ->field($this->getFieldName() . $this->getToPostfix())->lte($this->getToValue());
        }

        return $this;
    }
}