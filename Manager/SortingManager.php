<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Form\Type\SortingType;
use Axioma\FiltrationBundle\Model\FiltrationModel;
use Axioma\FiltrationBundle\Model\ItemModel;
use Axioma\FiltrationBundle\Sorting\AbstractBaseSortingItem;
use Axioma\FiltrationBundle\Sorting\Doctrine\AbstractSortingItem;
use Axioma\FiltrationBundle\Sorting\Doctrine\SortingItemCollection;

/**
 * Class SortingManager
 * @package Axioma\FiltrationBundle\Manager
 */
class SortingManager extends BaseManager
{
    /**
     * Creates and returns new sorting item collection.
     *
     * @return SortingItemCollection
     */
    public function createItemCollection()
    {
        $collection = new SortingItemCollection();

        return $collection;
    }

    /**
     * Creates and returns sorting form.
     *
     * @param SortingType $sorting
     * @param mixed|null  $options
     *
     * @return Form
     */
    public function createForm(SortingType $sorting, $options)
    {
        $form = parent::createForm(new SortingType(), $sorting, $options);

        return $form;
    }

    /**
     * Creates and returns sorting item.
     *
     * @param null|string $dbDriver
     *
     * @return AbstractSortingItem
     */
    public function createItem($dbDriver = null)
    {
        $namespace = $this->getDefaultNamespace('sorting', $dbDriver);
        $sortingItem = sprintf('%sSortingItem', $namespace);

        /** @var AbstractBaseSortingItem $sortingItem */
        $sortingItem = new $sortingItem();
        $sortingItem->setType(ItemModel::getItemTypeByDBType($dbDriver));

        return $sortingItem;
    }
}