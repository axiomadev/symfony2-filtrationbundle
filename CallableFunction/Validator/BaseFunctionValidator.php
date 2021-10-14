<?php

namespace Axioma\FiltrationBundle\CallableFunction\Validator;

/**
 * Class BaseFunctionValidator
 * @package Axioma\FiltrationBundle\CallableFunction\Validator
 */
class BaseFunctionValidator
{
    /**
     * Allowed argument type names in callable function.
     * It must consist of array with the following structure:
     *  array(
     *      0 => array('type' => 'Fully\Qualified\Name', 'omit' => true/false),
     *      1 => array('type' => null, 'omit' => true/false, 'array' => true/false),
     *      2 => ...,
     *      n => ...,
     *  );
     *
     * Key "type" is defining the FQN of the class or NULL, if the argument is passed without type hinting.
     * Key "omit" tells if the validator should validate the argument or not.
     * Key "array" tells if the argument must be type of array.
     *
     * @var array
     */
    protected $argumentTypes = false;

    /**
     * The callable function, which must be validated.
     *
     * @var callable
     */
    protected $callableFunction;

    /**
     * Exception of validation.
     *
     * @var \Exception|null
     */
    protected $exception = null;

    /**
     * @param callable $callableFunction
     */
    function __construct(callable $callableFunction)
    {
        $this->callableFunction = $callableFunction;
    }

    /**
     * Checks if the arguments of the callable functions are valid.
     *
     * @return bool
     */
    public function isValid()
    {
        try {
            $this->doValidate();
        } catch (\Exception $e) {
            $this->exception = $e;

            return false;
        }

        return true;
    }

    /**
     * Gets validation exception.
     *
     * @return \Exception
     */
    public function getException()
    {
        return $this->exception;
    }

    /**
     * Validates callable function arguments.
     *
     * @throws \LogicException
     * @throws \Exception
     */
    protected function doValidate()
    {
        if ($this->argumentTypes === false) {
            throw new \Exception('Variable $argumentTypes must be defined.');
        }

        $argumentCount = count($this->argumentTypes);

        $reflectionFunction = new \ReflectionFunction($this->callableFunction);
        $reflectionParams = $reflectionFunction->getParameters();

        // Checking argument count.
        if (count($reflectionParams) != $argumentCount) {
            throw new \LogicException(sprintf(
                'There is not sufficient argument count (required %s arguments).',
                $argumentCount
            ));
        }

        // Checking argument types.
        foreach ($this->argumentTypes as $k => $type) {
            if (array_key_exists('omit', $type) && $type['omit'] === true) {
                continue;
            }

            if (!array_key_exists('type', $type)) {
                throw new \InvalidArgumentException('Key "type" must be defined.');
            }

            $parameter = $reflectionParams[$k];
            $class = $parameter->getClass();

            if ($type['type'] !== $class->getName() && !$class->isSubclassOf($type['type'])) {
                throw new \LogicException(sprintf('Argument %s must be type of "%s".', $k, $type['type']));
            }

            if (array_key_exists('array', $type) && $type['array'] === true) {
                if ($class !== null) {
                    throw new \LogicException(sprintf('Argument %s must be type of null.', $k));
                }

                if (!$parameter->isArray()) {
                    throw new \LogicException(sprintf('Argument %s must be an array.', $k));
                }
            }
        }
    }
} 