<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Filter\AbstractFilter;
use Axioma\FiltrationBundle\Filter\FilterCollection;
use Axioma\FiltrationBundle\Form\Type\FilterCollectionType;
use Axioma\FiltrationBundle\Model\FilterTypeModel;
use Axioma\FiltrationBundle\Model\FiltrationModel;
use Symfony\Component\Form\Form;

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
     * @param array            $options
     *
     * @return Form
     */
    public function createFilterForm(FilterCollection $filters, array $options = array())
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
        $type = strtolower($type);
        $namespace = $this->getDefaultNamespace('filter', $dbDriver);
        $filterType = FilterTypeModel::getFilterTypeAsText($type);

        if (is_null($filterType)) {
            throw new \Exception(sprintf('Given filter type "%s" does not exist.', $filterType));
        }

        $filterItem = sprintf('%s%sFilter', $namespace, $filterType);

        if (!class_exists($filterItem)) {
            throw new \Exception(sprintf('Class "%s" does not exist.', $filterItem));
        }

        /** @var AbstractFilter $filterItem */
        $filterItem = new $filterItem();
        $filterItem->setType(FiltrationModel::getItemTypeByDBType($dbDriver));

        return $filterItem;
    }

    /**
     * Creates Sphinx API item.
     *
     * @param string|null $type
     *
     * @return AbstractFilter
     */
    public function createSphinxApiItem($type)
    {
        return $this->createItem($type, FiltrationModel::DB_TYPE_SPHINX_API);
    }
}