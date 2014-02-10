<?php

namespace Axioma\FiltrationBundle\Sorting;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\MongoDB\Query\Builder as MongoDBQueryBuilder;
use Doctrine\ORM\QueryBuilder as ORMQueryBuilder;

/**
 * Class AbstractSortingItemCollection
 * @package Axioma\FiltrationBundle\Sorting
 */
class SortingItemCollection
{
    /**
     * @var ArrayCollection
     */
    protected $items;

    /**
     * @var AbstractSortingItem
     */
    protected $selectedItem;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    /**
     * Get items
     *
     * @return ArrayCollection
     */
    public function getItems()
    {
        return $this->items;
    }

    /**
     * Get items as array
     *
     * @return array
     */
    public function getItemsAsArray()
    {
        return $this->items->toArray();
    }

    /**
     * Add item
     *
     * @param AbstractSortingItem $item
     *
     * @return self
     */
    public function addItem(AbstractSortingItem $item)
    {
        $this->items->add($item);

        return $this;
    }

    /**
     * Set selected item
     *
     * @param AbstractSortingItem|null $item
     *
     * @return self
     */
    public function setSelectedItem($item)
    {
        $this->selectedItem = $item;

        return $this;
    }

    /**
     * Gets selected item.
     *
     * @return AbstractSortingItem|null
     */
    public function getSelectedItem()
    {
        if ($this->selectedItem) {
            return $this->selectedItem;
        }

        foreach ($this->getItems() as $item) {
            /** @var AbstractSortingItem $item */
            if ($item->getIsDefault()) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Gets selected item name.
     *
     * @return null|string
     */
    public function getSelectedItemName()
    {
        return $this->getSelectedItem() ? $this->getSelectedItem()->getName() : null;
    }

    /**
     * Sets selectedItem by name.
     *
     * @param AbstractSortingItem $selectedItemName
     *
     * @return self
     */
    public function setSelectedItemName($selectedItemName)
    {
        foreach ($this->getItems() as $item) {
            /** @var AbstractSortingItem $item */
            if ($item->getName() == $selectedItemName) {
                $this->selectedItem = $item;
            }
        }

        return $this;
    }

    /**
     * Applies sorting to the QueryBuilder object.
     *
     * @param \Doctrine\ORM\QueryBuilder|\Doctrine\MongoDB\Query\Builder $queryBuilder
     *
     * @return self
     * @throws \Exception
     */
    public function applySorting($queryBuilder)
    {
        if (
            !($queryBuilder instanceof ORMQueryBuilder)
            || !($queryBuilder instanceof MongoDBQueryBuilder)
        ) {
            throw new \Exception();
        }

        if ($this->getSelectedItem()) {
            $this->getSelectedItem()->applySorting($queryBuilder);
        }

        return $this;
    }
}