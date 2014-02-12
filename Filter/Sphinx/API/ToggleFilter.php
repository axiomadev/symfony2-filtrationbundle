<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractToggleFilter;
use \SphinxClient as SphinxClient;

/**
 * Class ToggleFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class ToggleFilter extends AbstractToggleFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxClient)) {
            throw new \Exception();
        }

        if (null !== $this->getValue()) {
            $sphinxClient->SetFilter(
                $this->getName(),
                array($this->value)
            );
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData(AbstractToggleFilter $item)
    {
        $this->setValue($item->getValue());
    }
}