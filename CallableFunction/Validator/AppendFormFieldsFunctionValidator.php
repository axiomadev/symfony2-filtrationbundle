<?php


namespace Axioma\FiltrationBundle\CallableFunction\Validator;

/**
 * Class AppendFormFieldsFunctionValidator
 * @package Axioma\FiltrationBundle\CallableFunction\Validator
 */
class AppendFormFieldsFunctionValidator extends BaseFunctionValidator
{
    /**
     * {@inheritdoc}
     */
    protected $argumentTypes = array(
        // Abstract filter object.
        0 => array(
            'type' => 'Axioma\FiltrationBundle\Filter\AbstractFilter'
        ),

        // Form object.
        1 => array(
            'type' => 'Symfony\Component\Form\FormInterface'
        )
    );
} 