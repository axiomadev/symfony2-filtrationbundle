<?php

namespace Axioma\FiltrationBundle\Filter;

/**
 * Class AbstractBaseDateFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractBaseDateFilter extends AbstractFilter
{
    /**
     * @var \DateTime $value
     */
    private $fromValue;

    /**
     * @var \DateTime $toValue
     */
    private $toValue;

    /**
     * Get fromValue
     *
     * @return \DateTime
     */
    public function getFromValue()
    {
        return $this->fromValue;
    }

    /**
     * Set fromValue
     *
     * @param \DateTime $fromValue
     *
     * @return self
     */
    public function setFromValue($fromValue)
    {
        $this->fromValue = $fromValue;

        return $this;
    }

    /**
     * Get toValue
     *
     * @return \DateTime
     */
    public function getToValue()
    {
        return $this->toValue;
    }

    /**
     * Set toValue
     *
     * @param \DateTime $toValue
     *
     * @return self
     */
    public function setToValue($toValue)
    {
        $this->toValue = $toValue;

        return $this;
    }
}