<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractDateFilter;
use Doctrine\ORM\QueryBuilder as Builder;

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

        // todo: implement orm filtration

        return $this;
    }
}