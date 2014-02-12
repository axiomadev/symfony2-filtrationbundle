<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractDateFilter;
use \SphinxClient as SphinxClient;

/**
 * Class DateFilter
 * @package Axioma\FiltrationBundle\Filter\MongoDB
 */
class DateFilter extends AbstractDateFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxClient)) {
            throw new \Exception();
        }

        if ($this->getFromValue()) {
            $this->getFromValue()->setTime(0, 0, 0);
        }

        if ($this->getToValue()) {
            $this->getToValue()->setTime(23, 59, 59);
        }

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getName(),
                $this->getFromValue()->format('U'),
                \DateTime::createFromFormat('Y-m-d', '2020-01-01')->format('U')
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )) {
            $sphinxClient->SetFilterRange(
                $this->getName(),
                $this->getFromValue()->format('U'),
                $this->getToValue()->format('U')
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getName(),
                1,
                $this->getToValue()->format('U')
            );
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData(AbstractDateFilter $item)
    {
        $this->setFromValue($item->getFromValue());
        $this->setToValue($item->getToValue());
    }
}