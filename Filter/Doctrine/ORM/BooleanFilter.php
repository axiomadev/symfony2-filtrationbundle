<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractBooleanFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class BooleanFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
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
                ->where(sprintf('%s = :boolean', $this->getFieldName()))
                ->setParameter('boolean', $this->getValue(), \PDO::PARAM_BOOL);
        }

        return $this;
    }
}