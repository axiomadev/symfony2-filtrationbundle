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

        $min = $this->getFromValue();
        $max = $this->getToValue();

        $hasMin = ((string) $min) !== '' && is_numeric((string) $min);
        $hasMax = ((string) $max) !== '' && is_numeric((string) $max);

        if ($this->getFloat() === true) {
            $min = $hasMin ? (float) $min : null;
            $max = $hasMax ? (float) $max : null;
        } else {
            $min = $hasMin ? (int) $min : null;
            $max = $hasMax ? (int) $max : null;
        }

        if ($hasMin && $hasMax && ($max >= $min)) {
            $sphinxClient->$methodName($this->getFieldName(), $min, $max);
        } elseif (!$hasMin && $hasMax) {
            $defaultMin = $this->defaultMin;

            if ($this->getFloat() === true && !is_float($defaultMin)) {
                $defaultMin = (float) $defaultMin;
            } elseif ($this->getFloat() === false && !is_int($defaultMin)) {
                $defaultMin = (int) $defaultMin;
            }

            $sphinxClient->$methodName($this->getFieldName(), $defaultMin, $max);
        } elseif ($hasMin && !$hasMax) {
            $defaultMax = $this->defaultMax;

            if ($this->getFloat() === true && !is_float($defaultMax)) {
                $defaultMax = (float) $defaultMax;
            } elseif ($this->getFloat() === false && !is_int($defaultMax)) {
                $defaultMax = (int) $defaultMax;
            }

            $sphinxClient->$methodName($this->getFieldName(), $min, $defaultMax);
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
