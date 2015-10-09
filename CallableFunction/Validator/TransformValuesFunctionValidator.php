<?php


namespace Axioma\FiltrationBundle\CallableFunction\Validator;

/**
 * Class TransformValuesFunctionValidator
 * @package Axioma\FiltrationBundle\CallableFunction\Validator
 */
class TransformValuesFunctionValidator extends BaseFunctionValidator
{
    /**
     * {@inheritdoc}
     */
    protected $argumentTypes = array(
        // Abstract filter object.
        0 => array(
            'type' => 'Axioma\FiltrationBundle\Filter\AbstractFilter'
        )
    );
} 