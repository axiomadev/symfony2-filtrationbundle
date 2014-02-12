<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractMultipleChoiceFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class MultipleChoiceFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class MultipleChoiceFilter extends AbstractMultipleChoiceFilter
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