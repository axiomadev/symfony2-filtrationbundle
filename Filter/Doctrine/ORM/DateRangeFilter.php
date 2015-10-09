<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractDateRangeFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class DateRangeFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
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

        // todo: implement orm filtration

        return $this;
    }
}