<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractNumberFilter;
use \SphinxClient as SphinxClient;

/**
 * Class NumberFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class NumberFilter extends AbstractNumberFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxClient)) {
            throw new \Exception();
        }

        $methodName = $this->getFloat() === true ? 'SetFilterFloatRange' : 'SetFilterRange';

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->$methodName(
                $this->getFieldName(),
                $this->getFromValue(),
                $this->getFloat() === true ? (float)PHP_INT_MAX : PHP_INT_MAX
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $sphinxClient->$methodName(
                $this->getFieldName(),
                $this->getFromValue(),
                $this->getToValue()
            );
        } elseif (!$this->getFromValue() && $this->getToValue() > 0) {
            $sphinxClient->$methodName(
                $this->getFieldName(),
                $this->getFloat() === true ? 0.00 : 0,
                $this->getToValue()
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