<?php

namespace Axioma\FiltrationBundle\Filter;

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
    
    /**
     * @var string $value
     *
     * @Assert\Type(type="integer")
     */
    private $fromValue;

    /**
     * @var string $toValue
     *
     * @Assert\Type(type="integer")
     */
    private $toValue;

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
        $this->toValue = $toValue;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('fromValue', 'integer', array(
            'label'    => 'от',
            'required' => false,
            'attr'     => array(
                'class' => 'number-range',
            ),
        ));
        $form->add('toValue', 'integer', array(
            'label'    => 'до',
            'required' => false,
            'attr'     => array(
                'class' => 'number-range',
            ),
        ));
    }
}