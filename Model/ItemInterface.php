<?php

namespace Axioma\FiltrationBundle\Model;

/**
 * The interface represents a basic set of item setters/getters.
 *
 * Interface ItemInterface
 * @package Axioma\FiltrationBundle\Model
 *
 */
interface ItemInterface
{
    /**
     * Sets the name of the item.
     *
     * @param string $name
     *
     * @return mixed
     */
    public function setName($name);

    /**
     * Gets the name of the item.
     *
     * @return string
     */
    public function getName();

    /**
     * Sets the name of the field.
     *
     * @param string $fieldName
     *
     * @return mixed
     */
    public function setFieldName($fieldName);

    /**
     * Gets the name of the field.
     *
     * @return string
     */
    public function getFieldName();

    /**
     * Sets the type of the item.
     * The purpose of this setter is to define if the item is "main" or "auxiliary".
     *
     * @param int $type
     *
     * @return mixed
     */
    public function setType($type);

    /**
     * Gets the type of the item.
     *
     * @return int
     */
    public function getType();
}