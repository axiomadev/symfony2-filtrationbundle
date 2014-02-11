<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\ExecutionContextInterface;

/**
 * @Assert\Callback({"validate"})
 *
 * @abstract
 */
abstract class AbstractNumberFilter extends AbstractFilter
{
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

    /**
     * Validate values
     *
     * @param ExecutionContextInterface $context
     */
    public function validate(ExecutionContextInterface $context)
    {
        if ($this->getFromValue() && $this->getToValue() && $this->getFromValue() > $this->getToValue()) {
            $context->addViolationAt('fromValue', 'Начальное значение не может быть больше конечного');
        }
    }
}