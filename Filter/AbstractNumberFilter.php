<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class AbstractNumberFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractNumberFilter extends AbstractFilter
{
    /**
     * @var string $value
     *
     * @Assert\Type(type="numeric")
     */
    private $fromValue;

    /**
     * @var string $toValue
     *
     * @Assert\Type(type="numeric")
     */
    private $toValue;

    /**
     * @var string
     */
    protected $fromPostfix = '_from';

    /**
     * @var string
     */
    protected $toPostfix = '_to';

    /**
     * Treat values like floats or integers.
     *
     * @var bool
     */
    protected $float = false;

    /**
     * @var int
     */
    protected $defaultMin = 0;

    /**
     * @var int
     */
    protected $defaultMax = PHP_INT_MAX;

    /**
     * @var string
     */
    protected $fromValuePropName = 'fromValue';

    /**
     * @var string
     */
    protected $toValuePropName = 'toValue';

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

    /**
     * Get fromValue
     *
     * @return string
     */
    public function getFromValue()
    {
        return $this->fromValue;
    }

    /**
     * Set fromValue
     *
     * @param string $fromValue
     *
     * @return self
     */
    public function setFromValue($fromValue)
    {
        if ($this->getFloat() === true) {
            $fromValue = (float) $fromValue;
        } else {
            $fromValue = (int) $fromValue;
        }

        $this->fromValue = $fromValue;

        return $this;
    }

    /**
     * Get toValue
     *
     * @return string
     */
    public function getToValue()
    {
        return $this->toValue;
    }

    /**
     * Set toValue
     *
     * @param string $toValue
     *
     * @return self
     */
    public function setToValue($toValue)
    {
        if ($this->getFloat() === true) {
            $toValue = (float) $toValue;
        } else {
            $toValue = (int) $toValue;
        }

        $this->toValue = $toValue;

        return $this;
    }

    /**
     * Gets Float.
     *
     * @return boolean
     */
    public function getFloat()
    {
        return $this->float;
    }

    /**
     * Sets Float.
     *
     * @param boolean $float
     *
     * @return static
     */
    public function setFloat($float)
    {
        $this->float = $float;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add($this->fromValuePropName, TextType::class, array(
            'label'         => 'от',
            'required'      => false,
            'property_path' => 'fromValue',
        ));

        $form->add($this->toValuePropName, TextType::class, array(
            'label'         => 'до',
            'required'      => false,
            'property_path' => 'toValue',
        ));
    }

    /**
     * @param int $defaultMin
     *
     * @return static
     */
    public function setDefaultMin($defaultMin)
    {
        $this->defaultMin = $defaultMin;

        return $this;
    }

    /**
     * @param int $defaultMax
     *
     * @return static
     */
    public function setDefaultMax($defaultMax)
    {
        $this->defaultMax = $defaultMax;

        return $this;
    }

    /**
     * @param string $fromValuePropName
     *
     * @return static
     */
    public function setFromValuePropName($fromValuePropName)
    {
        $this->fromValuePropName = $fromValuePropName;

        return $this;
    }

    /**
     * @param string $toValuePropName
     *
     * @return static
     */
    public function setToValuePropName($toValuePropName)
    {
        $this->toValuePropName = $toValuePropName;

        return $this;
    }
}
