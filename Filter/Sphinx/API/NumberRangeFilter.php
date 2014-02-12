<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractNumberRangeFilter;
use \SphinxClient as SphinxClient;

/**
 * Class NumberRangeFilter
 * @package Axioma\FiltrationBundle\Filter\MongoDB
 */
class NumberRangeFilter extends AbstractNumberRangeFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxClient)) {
            throw new \Exception();
        }

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getName() . '_from',
                $this->getFromValue(),
                PHP_INT_MAX
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )) {
            $sphinxClient->SetFilterRange(
                $this->getName() . '_from',
                $this->getFromValue(),
                $this->getToValue()
            );
            $sphinxClient->SetFilterRange(
                $this->getName() . '_to',
                $this->getFromValue(),
                $this->getToValue()
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getName() . '_to',
                1,
                $this->getToValue()
            );
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData(AbstractNumberRangeFilter $item)
    {
        $this->setFromValue($item->getFromValue());
        $this->setToValue($item->getToValue());
    }
}