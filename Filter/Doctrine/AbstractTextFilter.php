<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\FormInterface;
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
     * @return TextFilter
     */
    public function setValue($value)
    {
        $this->value = $value;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add('value', 'text', array(
            'label'    => $this->getTitle(),
            'required' => false,
        ));
    }
}