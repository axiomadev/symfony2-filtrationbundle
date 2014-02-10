<?php

namespace Axioma\FiltrationBundle\Sorting\Sphinx;

use Axioma\FiltrationBundle\Sorting\BaseSortingItem;

/**
 * Class AbstractSortingItem
 * @package Axioma\FiltrationBundle\Sorting\Sphinx
 */
abstract class AbstractSortingItem extends BaseSortingItem
{
    /**
     * Applies sorting to the Sphinx object.
     *
     * @param \SphinxClient|\PDO $sphinxClient
     *
     * @return self
     */
    abstract public function applySorting($sphinxClient);
}