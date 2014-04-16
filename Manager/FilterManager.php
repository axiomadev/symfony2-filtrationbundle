<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Filter\AbstractFilter;
use Axioma\FiltrationBundle\Filter\FilterCollection;
use Axioma\FiltrationBundle\Form\Type\FilterCollectionType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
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
        $form->add('_sorting', 'hidden', array(
            'attr' => array('class' => 'sorting-hidden-field')
        ));

        return $form;
    }

    /**
     * Creates and returns filter item.
     *
     * @param string $alias Filter alias
     *
     * @throws \Exception
     * @return AbstractFilter
     */
    public function createItem($alias)
    {
        $alias = strtolower($alias);

        if (!$this->filterChain->hasType($alias)) {
            throw new \Exception(sprintf('Given filter type "%s" does not exist.', $alias));
        }

        /** @var AbstractFilter $item */
        $item = clone $this->filterChain->getType($alias);
        $item->setName(sprintf('%s_%d', $alias, rand(0, 10000)));

        return $item;
    }
}