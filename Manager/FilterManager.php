<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Filter\AbstractFilter;
use Axioma\FiltrationBundle\Filter\FilterCollection;
use Axioma\FiltrationBundle\Form\Type\FilterCollectionType;
use Axioma\FiltrationBundle\Model\FiltrationModel;

/**
 * Class FilterManager
 * @package Axioma\FiltrationBundle\Manager
 */
class FilterManager extends BaseManager
{
    /**
     * Creates and returns new filter item collection.
     *
     * @return FilterCollection
     */
    public function createItemCollection()
    {
        $collection = new FilterCollection();

        return $collection;
    }

    /**
     * Creates and returns filter form.
     *
     * @param FilterCollection $filters
     * @param mixed|null       $options
     *
     * @return Form
     */
    public function createForm(FilterCollection $filters, $options)
    {
        $form = parent::createForm(new FilterCollectionType(), $filters, $options);

        return $form;
    }

    /**
     * Creates and returns filter item.
     *
     * @param string      $type Filter type
     * @param null|string $dbDriver
     *
     * @throws \Exception
     * @return AbstractFilter
     */
    public function createItem($type, $dbDriver = null)
    {
        $namespace = $this->getDefaultNamespace('filter', $dbDriver);
        $filterType = FiltrationModel::getFilterTypeAsText($type);

        if (is_null($filterType)) {
            throw new \Exception(sprintf('Given filter type "%s" does not exist.', $filterType));
        }

        $filterItem = sprintf('%s%sFilter', $namespace, $filterType);

        /** @var AbstractFilter $filterItem */
        $filterItem = new $filterItem();

        return $filterItem;
    }
}