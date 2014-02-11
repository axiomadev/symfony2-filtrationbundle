<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractBaseFilter;

/**
 * Class ToggleFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class ToggleFilter extends AbstractBaseFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        if (null !== $this->getValue()) {
            $queryBuilder
                ->field($this->getName())
                ->equals($this->getValue());
        }

        return $this;
    }
}