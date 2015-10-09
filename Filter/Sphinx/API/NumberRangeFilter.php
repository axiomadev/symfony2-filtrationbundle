<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractNumberRangeFilter;
use \SphinxClient as SphinxClient;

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
        if (!($sphinxClient instanceof SphinxClient)) {
            throw new \Exception();
        }

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getFieldName() . $this->getFromPostfix(),
                $this->getFromValue(),
                PHP_INT_MAX
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $sphinxClient->SetFilterRange(
                $this->getFieldName() . $this->getFromPostfix(),
                $this->getFromValue(),
                $this->getToValue()
            );
            $sphinxClient->SetFilterRange(
                $this->getFieldName() . $this->getToPostfix(),
                $this->getFromValue(),
                $this->getToValue()
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getFieldName() . $this->getToPostfix(),
                1,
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