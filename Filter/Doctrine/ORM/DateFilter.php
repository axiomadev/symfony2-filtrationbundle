<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractDateFilter;
use Doctrine\ORM\QueryBuilder as Builder;
use Symfony\Component\Form\FormInterface;

/**
 * Class DateFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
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

        if ($this->getTreatAsRangedFilter()) {
            $this->applyRangedDateFilter();
        }

        $this->applyExactDateFilter();

        return $this;
    }

    /**
     * Applies ranged date filter.
     *
     * @return $this
     */
    protected function applyRangedDateFilter()
    {
        return $this;
    }

    /**
     * Applies exact date filter.
     *
     * @return $this
     */
    protected function applyExactDateFilter()
    {
        return $this;
    }
}