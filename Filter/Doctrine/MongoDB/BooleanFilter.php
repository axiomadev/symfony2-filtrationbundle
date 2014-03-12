<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractBooleanFilter;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class BooleanFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class BooleanFilter extends AbstractBooleanFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        if (null !== $this->getValue()) {
            $queryBuilder
                ->field($this->getFieldName())
                ->equals($this->getValue());
        }

        return $this;
    }
}