<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractDateRangeFilter;
use \SphinxClient as SphinxClient;

/**
 * Class DateRangeFilter
 * @package Axioma\FiltrationBundle\Filter\MongoDB
 */
class DateRangeFilter extends AbstractDateRangeFilter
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
                $this->getName() . '_from',
                $this->getFromValue()->format('U'),
                \DateTime::createFromFormat('Y-m-d', '2020-01-01')->format('U')
            );

            $sphinxClient->SetFilterRange(
                $this->getName() . '_to',
                $this->getFromValue()->format('U'),
                \DateTime::createFromFormat('Y-m-d', '2020-01-01')->format('U')
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $sphinxClient->SetFilterRange(
                $this->getName() . '_from',
                $this->getFromValue()->format('U'),
                $this->getToValue()->format('U')
            );

            $sphinxClient->SetFilterRange(
                $this->getName() . '_to',
                $this->getFromValue()->format('U'),
                $this->getToValue()->format('U')
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getName() . '_from',
                1,
                $this->getToValue()->format('U')
            );

            $sphinxClient->SetFilterRange(
                $this->getName() . '_to',
                1,
                $this->getToValue()->format('U')
            );
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData(AbstractDateRangeFilter $item)
    {
        $this->setFromValue($item->getFromValue());
        $this->setToValue($item->getToValue());
    }
}