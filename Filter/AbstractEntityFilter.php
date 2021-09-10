<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormInterface;

/**
 * Class AbstractEntityFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractEntityFilter extends AbstractFilter
{
    /**
     * Submitted values.
     *
     * @var array $values
     */
    protected $values = array();

    /**
     * The name of the entity class (Doctrine style - Namespace:Entity).
     *
     * @var string
     */
    protected $class;

    /**
     * The query builder callable function.
     *
     * @var callable|null
     */
    protected $queryBuilderCallable = null;

    /**
     * {@inheritDoc}
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        $form->add($this->valuePropName, EntityType::class, array_merge(array(
            'class'         => $this->class,
            'query_builder' => $this->queryBuilderCallable,
            'label'         => $this->getTitle(),
            'required'      => false,
            'data'          => $this->defaultValues,
            'property_path' => 'values',
        ), $this->getFormOptions()));

        return $this;
    }

    /**
     * Sets QueryBuilderCallable.
     *
     * @param callable|null $queryBuilderCallable
     *
     * @return static
     */
    public function setQueryBuilderCallable($queryBuilderCallable)
    {
        $this->queryBuilderCallable = $queryBuilderCallable;

        return $this;
    }

    /**
     * Sets Class.
     *
     * @param string $class
     *
     * @return static
     */
    public function setClass($class)
    {
        $this->class = $class;

        return $this;
    }

    /**
     * Gets values.
     *
     * @return array
     */
    public function getValues()
    {
        return $this->values;
    }

    /**
     * Sets values.
     *
     * @param array $values
     *
     * @return static
     */
    public function setValues($values)
    {
        $this->values = $values;

        return $this;
    }
}
