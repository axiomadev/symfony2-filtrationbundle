<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractMultipleChoiceFilter;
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

        $values = $this->getValues();
        if (!empty($values)) {
            if (is_array($values)) {
                $queryBuilder
                    ->andWhere(sprintf('%s IN (:%s)', $this->getFieldName(), $this->getName()))
                    ->setParameter($this->getName(), $this->getValues());
            } else {
                $queryBuilder
                    ->andWhere(sprintf('%s = :%s', $this->getFieldName(), $this->getName()))
                    ->setParameter($this->getName(), $this->getValues());
            }
        }

        return $this;
    }
}