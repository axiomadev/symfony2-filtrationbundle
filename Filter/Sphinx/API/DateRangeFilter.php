<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractDateRangeFilter;
use Axioma\FiltrationBundle\Filter\Sphinx\SphinxFilteringInterface;

/**
 * Class DateRangeFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class DateRangeFilter extends AbstractDateRangeFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxFilteringInterface)) {
            throw new \Exception();
        }

        if ($this->getFromValue()) {
            $this->getFromValue()->setTime(0, 0, 0);
        }

        if ($this->getToValue()) {
            $this->getToValue()->setTime(23, 59, 59);
        }

        if ($this->getFromValue() && !$this->getToValue()) {
            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getFromPostfix(),
                (int)$this->getFromValue()->format('U'),
                (int)\DateTime::createFromFormat('Y-m-d', '2020-01-01')->format('U')
            );

            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getToPostfix(),
                (int)$this->getFromValue()->format('U'),
                (int)\DateTime::createFromFormat('Y-m-d', '2020-01-01')->format('U')
            );
        } elseif ($this->getFromValue() && $this->getToValue() && (
                $this->getToValue() > $this->getFromValue()
                || $this->getToValue() == $this->getFromValue()
            )
        ) {
            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getFromPostfix(),
                (int)$this->getFromValue()->format('U'),
                (int)$this->getToValue()->format('U')
            );

            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getToPostfix(),
                (int)$this->getFromValue()->format('U'),
                (int)$this->getToValue()->format('U')
            );
        } elseif (!$this->getFromValue() && $this->getToValue()) {
            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getFromPostfix(),
                1,
                (int)$this->getToValue()->format('U')
            );

            $sphinxClient->setFilterRange(
                $this->getFieldName() . $this->getToPostfix(),
                1,
                (int)$this->getToValue()->format('U')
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
