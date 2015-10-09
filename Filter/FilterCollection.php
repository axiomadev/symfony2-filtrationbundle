<?php

namespace Axioma\FiltrationBundle\Filter;

use Axioma\FiltrationBundle\CallableFunction\Validator\ApplyFiltersFunctionValidator;
use Axioma\FiltrationBundle\CallableFunction\Validator\TransformValuesFunctionValidator;
use Doctrine\Common\Collections\ArrayCollection;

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

    /**
     * todo: decide how to handle sorting in this bundle
     */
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
        $callableFunction = $filter->getTransformValuesFunction();

        if (is_callable($callableFunction)) {
            $validator = new TransformValuesFunctionValidator($callableFunction);

            if (!$validator->isValid()) {
                throw $validator->getException();
            }

            call_user_func($callableFunction, $filter);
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
        if (!is_callable($filter->getApplyFilterFunction())) {
            $filter->applyFilter($handler);

            return $this;
        }

        $callableFunction = $filter->getApplyFilterFunction();
        $validator = new ApplyFiltersFunctionValidator($callableFunction);

        if (!$validator->isValid()) {
            throw $validator->getException();
        }

        call_user_func($callableFunction, $filter, $handler);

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