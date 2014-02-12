<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine;

use Symfony\Component\Form\FormInterface;
use Axioma\FiltrationBundle\Filter\AbstractTextFilter as BaseTextFilter;

/**
 * Class AbstractTextFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine
 *
 * @abstract
 */
abstract class AbstractTextFilter extends BaseTextFilter
{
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