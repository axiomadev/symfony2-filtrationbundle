<?php

namespace Axioma\FiltrationBundle\Filter;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ODM\MongoDB\Query\Builder as MongoDBQueryBuilder;
use Doctrine\ORM\QueryBuilder as ORMQueryBuilder;

/**
 * Class FilterCollection
 * @package Axioma\FiltrationBundle\Filter
 */
class FilterCollection
{
    /**
     * @var ArrayCollection $filters
     */
    protected $filters;

    /**
     * @var ArrayCollection $registeredHandlers
     */
    protected $registeredHandlers;

    public $_sorting;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->filters = new ArrayCollection();
        $this->registeredHandlers = new ArrayCollection();
    }

    /**
     * Get filters
     *
     * @return array
     */
    public function getFilters()
    {
        return $this->filters;
    }

    /**
     * Add filter
     *
     * @param AbstractFilter $filter
     *
     * @return self
     * @throws \Exception
     */
    public function addFilter(AbstractFilter $filter)
    {
        if ($this->filters->containsKey($filter->getName())) {
            throw new \Exception(sprintf('Collection already contains key "%s".', $filter->getName()));
        }

        $this->filters->set($filter->getName(), $filter);

        return $this;
    }

    /**
     * Registers filtration handlers.
     *
     * @param array $handlers
     *
     * @return $this
     */
    public function registerHandlers($handlers)
    {
        $this->registeredHandlers = $handlers;

        return $this;
    }

    /**
     * Register filtration handler.
     *
     * @param string $type Name of the handler (it have to be equal to filter "type")
     * @param object $handler
     *
     * @return $this
     */
    public function registerHandler($type, $handler)
    {
        $this->registeredHandlers[$type] = $handler;

        return $this;
    }

    /**
     * Applies filters to filter items.
     *
     * @param array $linkedObjects
     *
     * @return self
     * @throws \Exception
     */
    public function applyFilters(array $linkedObjects = array())
    {
        // todo: decide whether to keep "linked objects" or not
        foreach ($this->getFilters() as $filter) {
            /** @var AbstractFilter $filter */

            if (!$this->registeredHandlers->containsKey($filter->getType())) {
                throw new \Exception('No registered handler for type: ' . $filter->getType());
            }

            $handler = $this->registeredHandlers->get($filter->getType());

            $this->transformValues($filter);
            $this->doApplyFilters($filter, $handler);

            if ($filter->hasLinkedItems()) {
                if (count($linkedObjects) == 0) {
                    throw new \Exception();
                }

                foreach ($filter->getLinkedItems() as $linkedItem) {
                    /** @var AbstractFilter $linkedItem */

                    $type = $linkedItem->getType();

                    if (!array_key_exists($type, $linkedObjects)) {
                        throw new \Exception();
                    }

                    $linkedItem->setInheritedData($filter);
                    $linkedItem->applyFilter($linkedObjects[$type]);
                }
            }
        }

        return $this;
    }

    /**
     * Transforms filter values if a custom function is defined.
     *
     * @param AbstractFilter $filter
     *
     * @return $this
     * @throws \Exception
     */
    protected function transformValues(AbstractFilter $filter)
    {
        if (is_callable($filter->getTransformValuesFunction())) {
            $reflectionParams = new \ReflectionFunction($filter->getTransformValuesFunction());
            $reflectionParams = $reflectionParams->getParameters();

            if (count($reflectionParams) != 1) {
                throw new \Exception('You must pass one argument: $abstractFilter (AbstractFilter).');
            }

            if ($reflectionParams[0]->getClass()->getName() != 'Axioma\FiltrationBundle\Filter\AbstractFilter') {
                throw new \Exception('First argument must be instance of "Axioma\FiltrationBundle\Filter\AbstractFilter".');
            }

            call_user_func($filter->getTransformValuesFunction(), $filter);
        }

        return $this;
    }

    /**
     * Applies correct applyFilter() function.
     *
     * @param AbstractFilter $filter
     * @param object         $handler
     *
     * @return static
     * @throws \Exception
     */
    protected function doApplyFilters(AbstractFilter $filter, $handler)
    {
        if (is_callable($filter->getApplyFilterFunction())) {
            $reflectionParams = new \ReflectionFunction($filter->getApplyFilterFunction());
            $reflectionParams = $reflectionParams->getParameters();

            if (count($reflectionParams) != 2) {
                throw new \Exception('You must pass two arguments: $abstractFilter (AbstractFilter), $handler (object).');
            }

            if ($reflectionParams[0]->getClass()->getName() != 'Axioma\FiltrationBundle\Filter\AbstractFilter') {
                throw new \Exception('First argument must be instance of "Axioma\FiltrationBundle\Filter\AbstractFilter".');
            }

            call_user_func($filter->getApplyFilterFunction(), $filter, $handler);
        } else {
            $filter->applyFilter($handler);
        }

        return $this;
    }

    /**
     * Gets filter by name.
     *
     * @param string $name
     *
     * @return AbstractFilter|null
     */
    public function getFilterByName($name)
    {
        if ($this->filters->containsKey($name)) {
            return $this->filters[$name];
        }

        return null;
    }

    /**
     * Removes filter from collection by name.
     *
     * @param string $name
     *
     * @return self
     */
    public function removeFilterByName($name)
    {
        if ($this->filters->containsKey($name)) {
            $this->filters->remove($name);
        }

        return $this;
    }
}