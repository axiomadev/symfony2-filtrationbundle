<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractDateFilter;
use \SphinxClient as SphinxClient;

/**
 * Class DateFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class DateFilter extends AbstractDateFilter
{
    /**
     * {@inheritdoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxClient)) {
            throw new \Exception();
        }

        if ($this->getTreatAsRangedFilter()) {
            $this->applyRangedDateFilter($sphinxClient);
        }

        $this->applyExactDateFilter($sphinxClient);

        return $this;
    }

    /**
     * Applies ranged date filter.
     *
     * @param \SphinxClient $sphinxClient
     *
     * @return $this
     */
    protected function applyRangedDateFilter($sphinxClient)
    {
        if ($this->getFromValue()) {
            $this->getFromValue()->setTime(0, 0, 0);
        }

        if ($this->getToValue()) {
            $this->getToValue()->setTime(23, 59, 59);
        }

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getFieldName(),
                $this->getFromValue()->format('U'),
                \DateTime::createFromFormat('Y-m-d', '2020-01-01')->format('U')
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $sphinxClient->SetFilterRange(
                $this->getFieldName(),
                $this->getFromValue()->format('U'),
                $this->getToValue()->format('U')
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->SetFilterRange(
                $this->getFieldName(),
                1,
                $this->getToValue()->format('U')
            );
        }

        return $this;
    }

    /**
     * Applies exact date filter.
     *
     * @param \SphinxClient $sphinxClient
     *
     * @return $this
     */
    protected function applyExactDateFilter($sphinxClient)
    {
        if ($this->getToValue()) {
            $timestamp = array($this->getToValue()->getTimestamp());
            $sphinxClient->SetFilter($this->getFieldName(), $timestamp, $this->getExclude());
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