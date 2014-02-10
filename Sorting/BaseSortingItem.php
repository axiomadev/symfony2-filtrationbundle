<?php

namespace Axioma\FiltrationBundle\Sorting;

/**
 * Class BaseSortingItem
 * @package Axioma\FiltrationBundle\Sorting
 */
class BaseSortingItem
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
    protected $fieldName;

    /**
     * @var string
     */
    protected $direction;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->direction = static::DIRECTION_ASC;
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
     * @return self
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
     * @return self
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
     * @return self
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
        return $this->direction == self::DIRECTION_ASC ? self::DIRECTION_ASC : self::DIRECTION_DESC;
    }
}