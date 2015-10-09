<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class AbstractBooleanFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractBooleanFilter extends AbstractFilter
{
    /**
     * @var string $value
     *
     * @Assert\Length(max=255)
     */
    protected $value;

    /**
     * Get value
     *
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * Set value
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue($value)
    {
        $this->value = $value;

        return $this;
    }
}