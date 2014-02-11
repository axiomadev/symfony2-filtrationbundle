<?php

namespace Axioma\FiltrationBundle\Filter;

use Axioma\FiltrationBundle\Model\FilterModel;
use Axioma\FiltrationBundle\Model\ItemInterface;

/**
 * Class AbstractBaseFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractBaseFilter implements ItemInterface
{
    /**
     * @var string
     */
    protected $name = null;

    /**
     * @var string
     */
    protected $fieldName;

    /**
     * Defines the type of the item.
     *
     * @var int
     */
    protected $type;

    /**
     * Constructor
     */
    public function __construct($name)
    {
        $this->type = FilterModel::TYPE_DOCTRINE_ITEM;

        $this->setName($name);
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
     * @return static
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get doctrineFieldName
     *
     * @return string
     */
    public function getFieldName()
    {
        return $this->fieldName;
    }

    /**
     * Set doctrineFieldName
     *
     * @param string $fieldName
     *
     * @return static
     */
    public function setFieldName($fieldName)
    {
        $this->fieldName = $fieldName;

        return $this;
    }

    /**
     * Factory method for creation of SortingItem
     *
     * @param string $name
     *
     * @static
     *
     * @return static
     */
    public static function create($name)
    {
        return new static($name);
    }

    /**
     * Sets type.
     *
     * @param int $type
     *
     * @return static
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Gets type.
     *
     * @return int
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Applies filters to the "filtering object".
     *
     * "Filtering object" could be either Doctrine Mapper class, Sphinx client
     * or whatever-any object, which have functionality to filter.
     *
     * @param object $filteringObject
     *
     * @return static
     */
    abstract public function applyFilter($filteringObject);
}