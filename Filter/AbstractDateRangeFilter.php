<?php

namespace Axioma\FiltrationBundle\Filter;

/**
 * Class AbstractDateRangeFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractDateRangeFilter extends AbstractDateFilter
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
     * Defines if the filter is datetime range.
     *
     * @var bool
     */
    protected $datetime = false;

    /**
     * @param boolean $datetime
     */
    public function setDatetime($datetime)
    {
        $this->datetime = $datetime;
    }

    /**
     * @return boolean
     */
    public function getDatetime()
    {
        return $this->datetime;
    }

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