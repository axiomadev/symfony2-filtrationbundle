<?php

namespace Axioma\FiltrationBundle\Sorting\Doctrine;

use Axioma\FiltrationBundle\Sorting\AbstractBaseSortingItem;

/**
 * Class AbstractSortingItem
 * @package Axioma\FiltrationBundle\Sorting\Doctrine
 */
abstract class AbstractSortingItem extends AbstractBaseSortingItem
{
    /**
     * @var string
     */
    protected $title;

    /**
     * If true this item will be returned as default one if no item is selected
     *
     * @var bool
     */
    protected $isDefault;

    /**
     * Contains an linked items to the sorting item (e.g. Sphinx).
     *
     * @var array
     */
    protected $linkedItems = array();

    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();

        $this->isDefault = false;
    }

    /**
     * Get title
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set title
     *
     * @param string $title
     *
     * @return static
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Get isDefault
     *
     * @return bool
     */
    public function getIsDefault()
    {
        return $this->isDefault;
    }

    /**
     * Set isDefault
     *
     * @param bool $isDefault
     *
     * @return static
     */
    public function setIsDefault($isDefault)
    {
        $this->isDefault = $isDefault;

        return $this;
    }

    /**
     * Sets linked items.
     *
     * @param array $linkedItems
     *
     * @throws \Exception
     * @return static
     */
    public function setLinkedItems(array $linkedItems = array())
    {
        foreach ($linkedItems as $k => $linkedItem) {
            if (!($linkedItem instanceof AbstractBaseSortingItem)) {
                throw new \Exception();
            }

            $linkedItems[$k] = $this->prepareLinkedItem($linkedItem);
        }

        $this->linkedItems = $linkedItems;

        return $this;
    }

    /**
     * Gets linked items.
     *
     * @return array
     */
    public function getLinkedItems()
    {
        return $this->linkedItems;
    }

    /**
     * Adds linked item.
     *
     * @param AbstractBaseSortingItem $item
     *
     * @return static
     */
    public function addLinkedItem(AbstractBaseSortingItem $item)
    {
        $this->linkedItems[] = $this->prepareLinkedItem($item);

        return $this;
    }

    /**
     * Checks if the sorting item has any linked items.
     *
     * @return bool
     */
    public function hasLinkedItems()
    {
        return count($this->linkedItems) > 0;
    }

    /**
     * Prepares linked item with default values.
     *
     * @param AbstractBaseSortingItem $item
     *
     * @return AbstractBaseSortingItem
     */
    private function prepareLinkedItem(AbstractBaseSortingItem $item)
    {
        if ($item->getDirection() === null) {
            $item->setDirection($this->getDirection());
        }

        if ($item->getName() === null) {
            $item->setName($this->getName());
        }

        return $item;
    }
}