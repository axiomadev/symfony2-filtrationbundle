<?php

namespace Axioma\FiltrationBundle\Sorting\Doctrine;

use Axioma\FiltrationBundle\Sorting\BaseSortingItem;

/**
 * Class AbstractSortingItem
 * @package Axioma\FiltrationBundle\Sorting\Doctrine
 */
abstract class AbstractSortingItem extends BaseSortingItem
{
    /**
     * @var string
     */
    const DIRECTION_ASC = 'asc';

    /**
     * @var string
     */
    const DIRECTION_DESC = 'desc';

    /**
     * @var string
     */
    protected $name;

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
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();

        $this->isDefault = false;
    }

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set name
     *
     * @param string $name
     *
     * @return self
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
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
     * @return self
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
     * @return self
     */
    public function setIsDefault($isDefault)
    {
        $this->isDefault = $isDefault;

        return $this;
    }

    /**
     * Applies sorting to the QueryBuilder object.
     *
     * @param \Doctrine\ORM\QueryBuilder|\Doctrine\MongoDB\Query\Builder $queryBuilder
     *
     * @return self
     */
    abstract public function applySorting($queryBuilder);
}