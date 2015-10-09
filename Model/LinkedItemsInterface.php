<?php

namespace Axioma\FiltrationBundle\Model;

/**
 * Interface LinkedItemsInterface
 * @package Axioma\FiltrationBundle\Model
 *
 */
interface LinkedItemsInterface
{
    /**
     * Sets linked items.
     *
     * @param array $linkedItems
     *
     * @throws \Exception
     * @return mixed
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
     * @return mixed
     */
    public function addLinkedItem(ItemInterface $item);

    /**
     * Checks if the sorting item has any linked items.
     *
     * @return bool
     */
    public function hasLinkedItems();
}