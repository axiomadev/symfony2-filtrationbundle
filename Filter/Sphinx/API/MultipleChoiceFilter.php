<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractMultipleChoiceFilter;
use \SphinxClient as SphinxClient;

/**
 * Class MultipleChoiceFilter
 * @package Axioma\FiltrationBundle\Filter\MongoDB
 */
class MultipleChoiceFilter extends AbstractMultipleChoiceFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($sphinxClient)
    {
        if (!($sphinxClient instanceof SphinxClient)) {
            throw new \Exception();
        }

        if (count($this->getValues()) > 0) {
            $sphinxClient->setFilter($this->getName(), $this->getValues());
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setInheritedData(AbstractMultipleChoiceFilter $item)
    {
        $this->setChoices($item->getChoices());
        $this->setValues($item->getValues());
    }
}