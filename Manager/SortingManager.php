<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Form\Type\SortingType;
use Axioma\FiltrationBundle\Model\FiltrationModel;
use Axioma\FiltrationBundle\Sorting\AbstractBaseSortingItem;
use Axioma\FiltrationBundle\Sorting\SortingItemCollection;
use Symfony\Component\Form\Form;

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
     * @param array       $options
     *
     * @return Form
     */
    public function createSortingForm(SortingType $sorting, array $options = array())
    {
        $form = parent::createForm(new SortingType(), $sorting, $options);

        return $form;
    }

    /**
     * Creates and returns sorting item.
     *
     * @param null|string $dbDriver
     *
     * @return AbstractBaseSortingItem
     * @throws \Exception
     */
    public function createItem($dbDriver = null)
    {
        $namespace = $this->getDefaultNamespace('sorting', $dbDriver);
        $sortingItem = sprintf('%sSortingItem', $namespace);

        if (!class_exists($sortingItem)) {
            throw new \Exception(sprintf('Class "%s" does not exist.', $sortingItem));
        }

        /** @var AbstractBaseSortingItem $sortingItem */
        $sortingItem = new $sortingItem();
        $sortingItem->setType(FiltrationModel::getItemTypeByDBType($dbDriver));

        return $sortingItem;
    }

    /**
     * Creates Sphinx API item.
     *
     * @param string|null $type
     *
     * @return AbstractBaseSortingItem
     */
    public function createSphinxApiItem($type)
    {
        return $this->createItem($type, FiltrationModel::DB_TYPE_SPHINX_API);
    }
}