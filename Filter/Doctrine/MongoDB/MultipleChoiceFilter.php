<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractMultipleChoiceFilter;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class MultipleChoiceFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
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

        if (count($this->getValues()) > 0) {
            $queryBuilder->field($this->getFieldName())->in($this->getValues());
        }

        return $this;
    }
}