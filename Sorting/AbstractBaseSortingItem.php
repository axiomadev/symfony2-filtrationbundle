<?php

namespace Axioma\FiltrationBundle\Sorting;

use Axioma\FiltrationBundle\Model\FiltrationModel;
use Axioma\FiltrationBundle\Model\ItemInterface;

/**
 * Class AbstractBaseSortingItem
 * @package Axioma\FiltrationBundle\Sorting
 *
 * @abstract
 */
abstract class AbstractBaseSortingItem implements ItemInterface
{
    /**
     * @const
     */
    const DIRECTION_ASC = 'asc';

    /**
     * @const
     */
    const DIRECTION_DESC = 'desc';

    /**
     * @var string
     */
    protected $name = null;

    /**
     * @var string
     */
    protected $fieldName;

    /**
     * @var string
     */
    protected $direction = null;

    /**
     * Defines the type of the item.
     *
     * @var int
     */
    protected $type;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->direction = static::DIRECTION_ASC;
        $this->type = FiltrationModel::TYPE_DOCTRINE_ITEM;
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
     * Get direction
     *
     * @return string
     */
    public function getDirection()
    {
        return $this->direction;
    }

    /**
     * Set direction
     *
     * @param string $direction
     *
     * @return static
     */
    public function setDirection($direction)
    {
        $this->direction = $direction;

        return $this;
    }

    /**
     * Factory method for creation of SortingItem
     *
     * @static
     *
     * @return static
     */
    public static function create()
    {
        return new static();
    }

    /**
     * Gets transformed direction (asc/desc) depending on used Doctrine mapper (orm/odm).
     *
     * @return string
     */
    public function getTransformedDirection()
    {
        return $this->direction == static::DIRECTION_ASC ? static::DIRECTION_ASC : static::DIRECTION_DESC;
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
     * Sets inherited data from parent object.
     *
     * @param AbstractBaseSortingItem $item
     *
     * @throws \Exception
     */
    public function setInheritedData(AbstractBaseSortingItem $item)
    {
        throw new \Exception('You must implement this method in your child classes.');
    }

    /**
     * Applies sorting to the "sortable object".
     *
     * "Sortable object" could be either Doctrine Mapper class, Sphinx client
     * or whatever-any object, which have functionality to order.
     *
     * @param object $sortableObject
     *
     * @return static
     */
    abstract public function applySorting($sortableObject);
}