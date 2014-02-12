<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractNumberRangeFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class NumberRangeFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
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

        // todo: implement orm filtration

        return $this;
    }
}