<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractNumberFilter;
use Axioma\FiltrationBundle\Filter\Sphinx\SphinxFilteringInterface;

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
        if (!($sphinxClient instanceof SphinxFilteringInterface)) {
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
            $this->setFilterRange($sphinxClient, $methodName, $min, $max);
        } elseif (!$hasMin && $hasMax) {
            $defaultMin = $this->defaultMin;

            if ($this->getFloat() === true && !is_float($defaultMin)) {
                $defaultMin = (float) $defaultMin;
            } elseif ($this->getFloat() === false && !is_int($defaultMin)) {
                $defaultMin = (int) $defaultMin;
            }

            $this->setFilterRange($sphinxClient, $methodName, $defaultMin, $max);
        } elseif ($hasMin && !$hasMax) {
            $defaultMax = $this->defaultMax;

            if ($this->getFloat() === true && !is_float($defaultMax)) {
                $defaultMax = (float) $defaultMax;
            } elseif ($this->getFloat() === false && !is_int($defaultMax)) {
                $defaultMax = (int) $defaultMax;
            }

            $this->setFilterRange($sphinxClient, $methodName, $min, $defaultMax);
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

    /**
     * @param SphinxFilteringInterface $client
     * @param string $method
     * @param float|int|null $min
     * @param float|int|null $max
     */
    private function setFilterRange($client, $method, $min, $max)
    {
        if (null === $min || null === $max) {
            return;
        }

        if ('SetFilterFloatRange' === $method) {
            $client->setFilterFloatRange($this->getFieldName(), $min, $max);
        } elseif ('SetFilterRange' === $method) {
            $client->setFilterRange($this->getFieldName(), $min, $max);
        }
    }
}
