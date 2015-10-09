<?php

namespace Axioma\FiltrationBundle\Sorting;

use Axioma\FiltrationBundle\Sorting\Doctrine\AbstractSortingItem;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\MongoDB\Query\Builder as MongoDBQueryBuilder;
use Doctrine\ORM\QueryBuilder as ORMQueryBuilder;

/**
 * Class AbstractSortingItemCollection
 * @package Axioma\FiltrationBundle\Sorting\Doctrine
 */
class SortingItemCollection
{
    /**
     * @var ArrayCollection
     */
    protected $items;

    /**
     * @var array
     */
    protected $selectedItems = array();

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
     * @param AbstractBaseSortingItem $item
     *
     * @return self
     */
    public function addItem(AbstractBaseSortingItem $item)
    {
        $this->items->add($item);

        return $this;
    }

    /**
     * Sets selected items.
     *
     * @param array $items
     *
     * @return self
     */
    public function setSelectedItems(array $items = array())
    {
        $this->selectedItems = $items;

        return $this;
    }

    /**
     * Gets selected item.
     *
     * @return array
     */
    public function getSelectedItems()
    {
        if (count($this->selectedItems) > 0) {
            return $this->selectedItems;
        }

        foreach ($this->getItems() as $item) {
            /** @var AbstractSortingItem $item */

            if ($item->getIsDefault()) {
                $this->selectedItems[] = $item;
            }
        }

        return $this->selectedItems;
    }

    /**
     * Gets selected item name.
     *
     * @return null|string
     */
    public function getSelectedItemName()
    {
        foreach ($this->getSelectedItems() as $selectedItem) {
            /** @var AbstractBaseSortingItem $selectedItem */

            if ($selectedItem instanceof AbstractSortingItem) {
                return $selectedItem->getName();
            }
        }

        return null;
    }

    /**
     * Sets selectedItem by name.
     *
     * @param string $selectedItemName
     *
     * @return self
     */
    public function setSelectedItemsByName($selectedItemName)
    {
        foreach ($this->getItems() as $item) {
            /** @var AbstractBaseSortingItem $item */

            if ($item->getName() == $selectedItemName) {
                $this->selectedItems[] = $item;
            }
        }

        return $this;
    }

    /**
     * Applies sorting to the QueryBuilder object.
     *
     * @param object $queryBuilder
     * @param array  $linkedSortableObjects
     *
     * @return self
     * @throws \Exception
     */
    public function applySorting($queryBuilder, array $linkedSortableObjects = array())
    {
        if (
            !($queryBuilder instanceof ORMQueryBuilder)
            || !($queryBuilder instanceof MongoDBQueryBuilder)
        ) {
            throw new \Exception();
        }

        if (count($this->getSelectedItems()) > 0) {
            foreach ($this->getSelectedItems() as $selectedItem) {
                /** @var AbstractBaseSortingItem|AbstractSortingItem $selectedItem */

                $selectedItem->applySorting($queryBuilder);

                if ($selectedItem->hasLinkedItems()) {
                    if (count($linkedSortableObjects) == 0) {
                        throw new \Exception();
                    }

                    foreach ($selectedItem->getLinkedItems() as $linkedItem) {
                        /** @var AbstractBaseSortingItem $linkedItem */

                        $type = $linkedItem->getType();

                        if (!array_key_exists($type, $linkedSortableObjects)) {
                            throw new \Exception();
                        }

                        $linkedItem->setInheritedData($selectedItem);
                        $linkedItem->applySorting($linkedSortableObjects[$type]);
                    }
                }
            }
        }

        return $this;
    }
}