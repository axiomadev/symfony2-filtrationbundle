<?php

namespace Axioma\FiltrationBundle\Model;

use Axioma\FiltrationBundle\Sorting\AbstractBaseSortingItem;

/**
 * Interface LinkedItemsInterface
 * @package Axioma\FiltrationBundle\Model
 */
interface LinkedItemsInterface
{
    /**
     * Sets linked items.
     *
     * @param array $linkedItems
     *
     * @throws \Exception
     * @return static
     */
    public function setLinkedItems(array $linkedItems = array());

    /**
     * Gets linked items.
     *
     * @return array
     */
    public function getLinkedItems();

    /**
     * Adds linked item.
     *
     * @param ItemInterface $item
     *
     * @return static
     */
    public function addLinkedItem(ItemInterface $item);

    /**
     * Checks if the sorting item has any linked items.
     *
     * @return bool
     */
    public function hasLinkedItems();
}