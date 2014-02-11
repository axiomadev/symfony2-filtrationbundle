<?php

namespace Axioma\FiltrationBundle\Sorting\Sphinx\QL;

use Axioma\FiltrationBundle\Sorting\AbstractBaseSortingItem;

/**
 * Class SortingItem
 * @package Axioma\FiltrationBundle\Sorting\Sphinx\QL
 */
class SortingItem extends AbstractBaseSortingItem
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