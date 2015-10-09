<?php

namespace Axioma\FiltrationBundle\Sorting\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Sorting\Doctrine\AbstractSortingItem;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class SortingItem
 * @package Axioma\FiltrationBundle\Sorting\Doctrine\MongoDB
 */
class SortingItem extends AbstractSortingItem
{
    /**
     * {@inheritdoc}
     */
    public function applySorting($builder)
    {
        if (!$builder instanceof Builder) {
            throw new \Exception();
        }

        $builder->sort($this->getFieldName(), $this->getTransformedDirection());

        return $this;
    }
}