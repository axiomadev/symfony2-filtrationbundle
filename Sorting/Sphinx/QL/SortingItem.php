<?php

namespace Axioma\FiltrationBundle\Sorting\Sphinx\QL;

use Axioma\FiltrationBundle\Sorting\Sphinx\AbstractSortingItem;

/**
 * Class SortingItem
 * @package Axioma\FiltrationBundle\Sorting\Sphinx\QL
 */
class SortingItem extends AbstractSortingItem
{
    /**
     * {@inheritdoc}
     */
    public function applySorting($sphinxClient)
    {
        // todo: implement SphinxQL

        return $this;
    }
}