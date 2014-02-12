<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractFilter;
use Axioma\FiltrationBundle\Filter\AbstractNumberFilter;
use \SphinxClient as SphinxClient;

/**
 * Class NumberFilter
 * @package Axioma\FiltrationBundle\Filter\MongoDB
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

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getName(),
                $this->getFromValue(),
                PHP_INT_MAX
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $sphinxClient->SetFilterRange(
                $this->getName(),
                $this->getFromValue(),
                $this->getToValue()
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getName(),
                0,
                $this->getToValue()
            );
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData(AbstractNumberFilter $item)
    {
        $this->setFromValue($item->getFromValue());
        $this->setToValue($item->getToValue());
    }
}