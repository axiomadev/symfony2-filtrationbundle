<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractToggleFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class ToggleFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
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