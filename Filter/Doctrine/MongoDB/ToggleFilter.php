<?php

namespace Axioma\FiltrationBundle\Filter\MongoDB;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractToggleFilter as DoctrineToggleFilter;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class ToggleFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class ToggleFilter extends DoctrineToggleFilter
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
                ->field($this->getName())
                ->equals($this->getValue());
        }

        return $this;
    }
}