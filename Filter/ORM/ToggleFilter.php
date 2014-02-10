<?php

namespace Axioma\FiltrationBundle\Filter\ORM;

use Axioma\FiltrationBundle\Filter\AbstractToggleFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class ToggleFilter
 * @package Axioma\FiltrationBundle\Filter\ORM
 */
class ToggleFilter extends AbstractToggleFilter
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
                ->where(sprintf('%s = :toggle', $this->getName()))
                ->setParameter('toggle', $this->getValue(), \PDO::PARAM_BOOL);
        }

        return $this;
    }
}