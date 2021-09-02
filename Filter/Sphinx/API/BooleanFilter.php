<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractBooleanFilter;
use Axioma\FiltrationBundle\Filter\Sphinx\SphinxFilteringInterface;

/**
 * Class BooleanFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class BooleanFilter extends AbstractBooleanFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxFilteringInterface)) {
            throw new \Exception();
        }

        if (null !== $this->getValue()) {
            $sphinxClient->setFilter(
                $this->getFieldName(),
                array($this->value)
            );
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData($item)
    {
        $this->setValue($item->getValue());
    }
}
