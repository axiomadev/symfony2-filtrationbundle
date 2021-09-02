<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractNumberRangeFilter;
use Axioma\FiltrationBundle\Filter\Sphinx\SphinxFilteringInterface;

/**
 * Class NumberRangeFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class NumberRangeFilter extends AbstractNumberRangeFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxFilteringInterface)) {
            throw new \Exception();
        }

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getFromPostfix(),
                (int)$this->getFromValue(),
                PHP_INT_MAX
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getFromPostfix(),
                (int)$this->getFromValue(),
                (int)$this->getToValue()
            );
            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getToPostfix(),
                (int)$this->getFromValue(),
                (int)$this->getToValue()
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getToPostfix(),
                1,
                (int)$this->getToValue()
            );
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData($item)
    {
        $this->setFromValue($item->getFromValue());
        $this->setToValue($item->getToValue());
    }
}
