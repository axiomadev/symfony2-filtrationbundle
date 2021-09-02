<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractEntityFilter;
use Axioma\FiltrationBundle\Filter\Sphinx\SphinxFilteringInterface;
use Doctrine\Common\Collections\Collection;

/**
 * Class EntityFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class EntityFilter extends AbstractEntityFilter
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

        if (($this->getValues() instanceof Collection) || is_array($this->getValues())) {
            foreach ($this->getValues() as $value) {
                $values[] = $value->getId();
            }
        } elseif (is_object($this->getValues())) {
            $values[] = $this->getValues()->getId();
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
