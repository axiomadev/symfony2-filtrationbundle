<?php

namespace Axioma\FiltrationBundle\Manager;

/**
 * Class FilterTypeChain
 * @package Axioma\FiltrationBundle\Manager
 */
class FilterTypeChain
{
    private $types;


    public function __construct()
    {
        $this->types = array();
    }

    /**
     * @param $type
     * @param $alias
     */
    public function addType($type, $alias)
    {
        $this->types[$alias] = $type;
    }

    /**
     * @param $alias
     * @return mixed
     */
    public function getType($alias)
    {
        if (array_key_exists($alias, $this->types)) {
            return $this->types[$alias];
        }
    }

    /**
     * @param $alias
     * @return bool
     */
    public function hasType($alias)
    {
        return array_key_exists($alias, $this->types);
    }

    /**
     * @return array
     */
    public function getTypes()
    {
        return $this->types;
    }
}