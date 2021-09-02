<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractMultipleChoiceFilter;
use Axioma\FiltrationBundle\Filter\Sphinx\SphinxFilteringInterface;

/**
 * Class MultipleChoiceFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class MultipleChoiceFilter extends AbstractMultipleChoiceFilter
{
    /**
     * Defines whether to exclude values or include.
     *
     * @var bool
     */
    protected $exclude = false;

    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxFilteringInterface)) {
            throw new \Exception();
        }

        $values = array();

        if (is_array($this->getValues())) {
            $values = $this->getValues();
        } elseif ($this->getValues() != null) {
            $values[] = $this->getValues();
        }

        if (count($values) > 0) {
            $sphinxClient->setFilter($this->getFieldName(), $values, $this->getExclude());
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData($item)
    {
        $this->setChoices($item->getChoices());
        $this->setValues($item->getValues());
    }

    /**
     * Sets exclude flag.
     *
     * @param boolean $exclude
     */
    public function setExclude($exclude)
    {
        $this->exclude = $exclude;
    }

    /**
     * Gets exclude flag.
     *
     * @return boolean
     */
    public function getExclude()
    {
        return $this->exclude;
    }
}
