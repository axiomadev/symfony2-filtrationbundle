<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractNumberFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class NumberFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class NumberFilter extends AbstractNumberFilter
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