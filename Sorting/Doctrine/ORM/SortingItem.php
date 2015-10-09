<?php

namespace Axioma\FiltrationBundle\Sorting\Doctrine\ORM;

use Axioma\FiltrationBundle\Sorting\Doctrine\AbstractSortingItem;
use Doctrine\ORM\QueryBuilder;

/**
 * Class SortingItem
 * @package Axioma\FiltrationBundle\Sorting\Doctrine\ORM
 */
class SortingItem extends AbstractSortingItem
{
    /**
     * {@inheritdoc}
     */
    public function applySorting($builder)
    {
        if (!$builder instanceof QueryBuilder) {
            throw new \Exception();
        }

        $builder->orderBy($this->getFieldName(), $this->getTransformedDirection());

        return $this;
    }
}