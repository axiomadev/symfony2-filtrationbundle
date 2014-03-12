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
     * @return self|null
     */
    public function addFilter(AbstractFilter $filter)
    {
        if ($this->filters->contains($filter)) {
            return null;
        }

        $this->filters[] = $filter;

        return $this;
    }

    public function registerHandlers($handlers)
    {
        $this->registeredHandlers = $handlers;

        return $this;
    }

    public function registerHandler($type, $handler)
    {
        $this->registeredHandlers[$type] = $handler;

        return $this;
    }

    /**
     * Applies filters to the QueryBuilder object.
     *
     * @param array $linkedSortableObjects
     *
     * @return self
     * @throws \Exception
     */
    public function applyFilters(array $linkedSortableObjects = array())
    {

        foreach ($this->getFilters() as $filter) {
            /** @var AbstractFilter $filter */

            if (!$this->registeredHandlers->containsKey($filter->getType())) {
                throw new \Exception('No registered handler for type: ' . $filter->getType());
            }

            $handler = $this->registeredHandlers->get($filter->getType());

            $filter->applyFilter($handler);

            if ($filter->hasLinkedItems()) {
                if (count($linkedSortableObjects) == 0) {
                    throw new \Exception();
                }

                foreach ($filter->getLinkedItems() as $linkedItem) {
                    /** @var AbstractFilter $linkedItem */

                    $type = $linkedItem->getType();


                    if (!array_key_exists($type, $linkedSortableObjects)) {
                        throw new \Exception();
                    }

                    $linkedItem->setInheritedData($filter);
                    $linkedItem->applyFilter($linkedSortableObjects[$type]);
                }
            }
        }

        return $this;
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
        foreach ($this->filters as $filter) {
            /** @var AbstractFilter $filter */
            if ($filter->getName() == $name) {
                $this->filters->removeElement($filter);
            }
        }

        return $this;
    }
}