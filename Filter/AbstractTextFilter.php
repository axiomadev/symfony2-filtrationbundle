<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class AbstractTextFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractTextFilter extends AbstractFilter
{
    /**
     * @var string $value
     *
     * @Assert\Length(max=255)
     */
    protected $value;

    /**
     * @var string
     */
    protected $valuePropName = 'value';

    /**
     * Gets value.
     *
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * Sets value.
     *
     * @param string $value
     *
     * @return static
     */
    public function setValue($value)
    {
        $this->value = $value;

        return $this;
    }
}