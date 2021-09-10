<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Filter\AbstractFilter;
use Axioma\FiltrationBundle\Filter\FilterCollection;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Form;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\OptionsResolver\Exception\MissingOptionsException;

/**
 * Class FilterManager
 * @package Axioma\FiltrationBundle\Manager
 */
class FilterManager extends BaseManager
{
    /**
     * Configuration of filters.
     *
     * @var array
     */
    protected $filtersConfig = array();

    /**
     * @param FormFactory     $formFactory
     * @param FilterTypeChain $filterChain
     * @param array           $filtersConfig
     */
    public function __construct(FormFactory $formFactory, FilterTypeChain $filterChain, $filtersConfig)
    {
        parent::__construct($formFactory, $filterChain);

        $this->validateFiltersConfig($filtersConfig);
        $this->filtersConfig = $filtersConfig;
    }

    /**
     * Creates and returns new filter item collection.
     *
     * @return FilterCollection
     */
    public function createItemCollection()
    {
        $collection = new $this->filtersConfig['filter_collection'];

        return $collection;
    }

    /**
     * Creates and returns filter form.
     *
     * @param FilterCollection $filters
     * @param array            $options
     * @param null|string      $name (Optional) Name of the form for FormFactory::createNamed()
     *
     * @return Form
     */
    public function createFilterForm(FilterCollection $filters, array $options = array(), $name = null)
    {
        $filterType = $this->filtersConfig['form_filter_type'];
        $filterCollectionType = $this->filtersConfig['form_filter_collection_type'];

        $options = array_replace_recursive(array(
            'form_type' => $filterType
        ), $options);

        $form = parent::createForm($filterCollectionType, $filters, $options, $name);
        $form->add('_sorting', HiddenType::class, array(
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

    /**
     * Validates filters configuration.
     *
     * @param array $filtersConfig
     *
     * @throws \Symfony\Component\OptionsResolver\Exception\MissingOptionsException
     * @throws \Exception
     */
    protected function validateFiltersConfig(array $filtersConfig)
    {
        $requiredKeys = array('form_filter_type', 'form_filter_collection_type', 'filter_collection');

        foreach ($requiredKeys as $key) {
            if (!array_key_exists($key, $filtersConfig)) {
                throw new MissingOptionsException(sprintf(
                    'Key "%s" must be presented in the filters configuration.',
                    $key
                ));
            }

            if (!class_exists($filtersConfig[$key])) {
                throw new \Exception(sprintf('Class "%s" is not found.', $filtersConfig[$key]));
            }
        }
    }
}
