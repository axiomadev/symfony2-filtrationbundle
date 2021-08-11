<?php

namespace Axioma\FiltrationBundle\Filter;

use Symfony\Component\Form\FormInterface;
use Axioma\FiltrationBundle\Model\ItemInterface;
use Axioma\FiltrationBundle\Model\LinkedItemsInterface;

/**
 * Class AbstractFilter
 * @package Axioma\FiltrationBundle\Filter
 *
 * @abstract
 */
abstract class AbstractFilter implements ItemInterface, LinkedItemsInterface
{
    /**
     * @var string
     */
    protected $name = null;

    /**
     * @var string
     */
    protected $fieldName;

    /**
     * Defines the type of the item.
     *
     */
    protected $type;

    /**
     * Title of the filter.
     * Available only for NOT linked filters.
     *
     * @var string $title
     */
    private $title;

    /**
     * Presentation form options.
     * Available only for NOT linked filters.
     *
     * @var array $formOptions
     */
    protected $formOptions = array();

    /**
     * Contains an linked items to the filter item (e.g. Sphinx).
     * Available only for NOT linked filters.
     *
     * @var array
     */
    protected $linkedItems = array();

    /**
     * Defines if the filter is linked.
     *
     * @var bool
     */
    private $isFilterLinked;

    /**
     * Defines if the filter has form presentation.
     *
     * @var bool
     */
    private $hasForm = true;

    /**
     * Custom applyFilter() function.
     * It should be the type of "callable".
     *
     * @var null
     */
    protected $applyFilterFunction = null;

    /**
     * Custom appendFormFields() function.
     * It should be the type of "callable".
     *
     * @var null
     */
    protected $appendFormFieldsFunction = null;

    /**
     * Custom function for value transformation.
     *
     * @var null
     */
    protected $transformValuesFunction = null;

    /**
     * Default values to the specific filter.
     *
     * @var mixed
     */
    protected $defaultValues = null;

    /**
     * WARNING: default value for this property must be overrided in each Filter!
     *
     * @var string
     */
    protected $valuePropName = 'values';

    /**
     * Constructor
     */
    public function __construct($name = null, $title = null, array $formOptions = array())
    {
        $this->setName($name);
        $this->setTitle($title);
        $this->setFormOptions($formOptions);

        $this->setIsFilterLinked(false);
    }

    /**
     * Applies filters to the "filtering object".
     *
     * "Filtering object" could be either Doctrine Mapper class, Sphinx client
     * or whatever-any object, which have functionality to filter.
     *
     * @param object $filteringObject
     *
     * @return static
     */
    abstract public function applyFilter($filteringObject);

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set name
     *
     * @param string $name
     *
     * @return static
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get doctrineFieldName
     *
     * @return string
     */
    public function getFieldName()
    {
        return $this->fieldName;
    }

    /**
     * Set doctrineFieldName
     *
     * @param string $fieldName
     *
     * @return static
     */
    public function setFieldName($fieldName)
    {
        $this->fieldName = $fieldName;

        return $this;
    }

    /**
     * Sets type.
     *
     * @param int $type
     *
     * @return static
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Gets type.
     *
     * @return int
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Get title
     *
     * @return string|bool
     */
    public function getTitle()
    {
        if ($this->getIsFilterLinked()) {
            return false;
        }

        return $this->title;
    }

    /**
     * Set title
     *
     * @param string $title
     *
     * @return AbstractFilter
     * @throws \Exception
     */
    public function setTitle($title)
    {
        if ($this->getIsFilterLinked()) {
            throw new \Exception('Sorry, but you are not allowed to set title on linked filter.');
        }

        $this->title = $title;

        return $this;
    }

    /**
     * Set options for the form fields
     *
     * @param array $options
     *
     * @return static
     * @throws \Exception
     */
    public function setFormOptions(array $options)
    {
        if ($this->getIsFilterLinked()) {
            throw new \Exception('Sorry, but you are not allowed to set title on linked filter.');
        }

        $this->formOptions = $options;

        return $this;
    }

    /**
     * Get form options
     *
     * @return array|bool
     */
    public function getFormOptions()
    {
        if ($this->getIsFilterLinked()) {
            return false;
        }

        return $this->formOptions;
    }

    /**
     * {@inheritdoc}
     */
    public function setLinkedItems(array $linkedItems = array())
    {
        if ($this->getIsFilterLinked()) {
            throw new \Exception('Sorry, but you are not allowed to set linked items on linked filter.');
        }

        foreach ($linkedItems as $k => $linkedItem) {
            if (!($linkedItem instanceof AbstractFilter)) {
                throw new \Exception();
            }

            $linkedItems[$k] = $this->prepareLinkedItem($linkedItem);
        }

        $this->linkedItems = $linkedItems;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getLinkedItems()
    {
        return $this->linkedItems;
    }

    /**
     * {@inheritdoc}
     */
    public function addLinkedItem(ItemInterface $item)
    {
        if ($this->getIsFilterLinked()) {
            throw new \Exception('Sorry, but you are not allowed to add linked items on linked filter.');
        }

        $this->linkedItems[] = $this->prepareLinkedItem($item);

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function hasLinkedItems()
    {
        if ($this->getIsFilterLinked()) {
            return false;
        }

        return count($this->linkedItems) > 0;
    }

    /**
     * Gets "is filter linked" value.
     *
     * @return boolean
     */
    public function getIsFilterLinked()
    {
        return $this->isFilterLinked;
    }

    /**
     * Sets "transform values" function.
     *
     * @param callable $function
     *
     * @return static
     */
    public function setTransformValuesFunction(callable $function)
    {
        $this->transformValuesFunction = $function;

        return $this;
    }

    /**
     * Gets "transform values" function.
     *
     * @return null|callable
     */
    public function getTransformValuesFunction()
    {
        return $this->transformValuesFunction;
    }

    /**
     * Sets "apply filter" function.
     *
     * @param callable $function
     *
     * @return static
     */
    public function setApplyFilterFunction(callable $function)
    {
        $this->applyFilterFunction = $function;

        return $this;
    }

    /**
     * Gets "apply filter" function.
     *
     * @return null|callable
     */
    public function getApplyFilterFunction()
    {
        return $this->applyFilterFunction;
    }

    /**
     * Sets "append form fields" function.
     *
     * @param callable $function
     *
     * @return static
     */
    public function setAppendFormFieldsFunction(callable $function)
    {
        $this->appendFormFieldsFunction = $function;

        return $this;
    }

    /**
     * Gets "append form fields" function.
     *
     * @return null|callable
     */
    public function getAppendFormFieldsFunction()
    {
        return $this->appendFormFieldsFunction;
    }

    /**
     * Sets "hasForm" value.
     *
     * @param boolean $hasForm
     *
     * @return static
     * @throws \Exception
     */
    public function setHasForm($hasForm)
    {
        if ($this->getIsFilterLinked()) {
            throw new \Exception('Sorry, but you are not allowed to access this method on linked filter.');
        }

        $this->hasForm = $hasForm;

        return $this;
    }

    /**
     * Gets "hasForm" value.
     *
     * @return boolean
     */
    public function getHasForm()
    {
        if ($this->getIsFilterLinked()) {
            return false;
        }

        return $this->hasForm;
    }

    /**
     * Append corresponding filter form fields to the form.
     *
     * @param FormInterface $form
     *
     * @return self
     * @throws \Exception
     */
    public function appendFormFieldsToForm(FormInterface $form)
    {
        if ($this->getIsFilterLinked()) {
            throw new \Exception('Sorry, but you are not allowed to append form fields on linked filter.');
        }

        throw new \Exception('You must implement this method in child classes.');
    }

    /**
     * Sets inherited data from parent object.
     *
     * @param AbstractFilter $item
     *
     * @throws \Exception
     */
    public function setInheritedData($item)
    {
        throw new \Exception('You must implement this method in your child classes.');
    }

    /**
     * Sets default values.
     *
     * @param mixed $values
     *
     * @return static
     */
    public function setDefaultValues($values)
    {
        $this->defaultValues = $values;

        return $this;
    }

    /**
     * Gets default values.
     *
     * @return mixed
     */
    public function getDefaultValues()
    {
        return $this->defaultValues;
    }

    /**
     * @param string $valuePropName
     *
     * @return AbstractFilter
     */
    public function setValuePropName($valuePropName)
    {
        $this->valuePropName = $valuePropName;

        return $this;
    }

    /**
     * @param array $choices
     *
     * @return AbstractFilter
     */
    public function setChoices(array $choices) { return $this; }

    /**
     * @param $propName
     *
     * @return AbstractFilter
     */
    public function setFromValuePropName($propName) { return $this; }

    /**
     * @param $class
     *
     * @return AbstractFilter
     */
    public function setClass($class) { return $this; }

    /**
     * @return bool
     */
    public function getExclude() { return false; }

    /**
     * @return array
     */
    public function getValues() { return array(); }

    /**
     * @param array $values
     *
     * @return AbstractFilter
     */
    public function setValues(array $values) { return $this; }

    /**
     * @param string $toValuePropName
     *
     * @return AbstractFilter
     */
    public function setToValuePropName($toValuePropName) { return $this; }

    /**
     * Sets QueryBuilderCallable.
     *
     * @param callable|null $queryBuilderCallable
     *
     * @return AbstractFilter
     */
    public function setQueryBuilderCallable($queryBuilderCallable) { return $this; }

    /**
     * Sets Float.
     *
     * @param boolean $float
     *
     * @return static
     */
    public function setFloat($float) { return $this; }

    /**
     * Sets "is filter linked" value.
     *
     * @param boolean $isFilterLinked
     *
     * @return static
     */
    private function setIsFilterLinked($isFilterLinked)
    {
        $this->isFilterLinked = $isFilterLinked;

        return $this;
    }

    /**
     * Prepares linked item with default values.
     *
     * @param AbstractFilter $item
     *
     * @return AbstractFilter
     */
    private function prepareLinkedItem(AbstractFilter $item)
    {
        $item->setHasForm(false);
        $item->setIsFilterLinked(true);

        if ($item->getName() === null) {
            $item->setName($this->getName());
        }

        return $item;
    }
}
