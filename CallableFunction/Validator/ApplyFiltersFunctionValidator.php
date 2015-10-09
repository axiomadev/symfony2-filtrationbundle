<?php


namespace Axioma\FiltrationBundle\CallableFunction\Validator;

/**
 * Class ApplyFiltersFunctionValidator
 * @package Axioma\FiltrationBundle\CallableFunction\Validator
 */
class ApplyFiltersFunctionValidator extends BaseFunctionValidator
{
    /**
     * {@inheritdoc}
     */
    protected $argumentTypes = array(
        // Abstract filter object.
        0 => array(
            'type' => 'Axioma\FiltrationBundle\Filter\AbstractFilter'
        ),

        // Filtration handler object. It may be not validated, because it is polymorphic.
        1 => array('omit' => true)
    );
} 