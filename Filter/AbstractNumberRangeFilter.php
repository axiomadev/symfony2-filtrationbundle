<?php

namespace Axioma\FiltrationBundle\Filter;

/**
 * Class AbstractNumberRangeFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractNumberRangeFilter extends AbstractNumberFilter
{
    /**
     * @var string
     */
    protected $fromPostfix = '_from';

    /**
     * @var string
     */
    protected $toPostfix = '_to';

    /**
     * @param string $fromPostfix
     */
    public function setFromPostfix($fromPostfix)
    {
        $this->fromPostfix = $fromPostfix;
    }

    /**
     * @return string
     */
    public function getFromPostfix()
    {
        return $this->fromPostfix;
    }

    /**
     * @param string $toPostfix
     */
    public function setToPostfix($toPostfix)
    {
        $this->toPostfix = $toPostfix;
    }

    /**
     * @return string
     */
    public function getToPostfix()
    {
        return $this->toPostfix;
    }
}