<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractTextFilter;
use Doctrine\ORM\QueryBuilder as Builder;

/**
 * Class TextFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class TextFilter extends AbstractTextFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        $queryBuilder
            ->where(sprintf('%s = :text', $this->getFieldName()))
            ->setParameter('text', $this->getValue(), \PDO::PARAM_STR);

        return $this;
    }
}