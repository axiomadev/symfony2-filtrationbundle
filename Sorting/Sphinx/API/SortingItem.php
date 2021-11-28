<?php

namespace Axioma\FiltrationBundle\Sorting\Sphinx\API;

use Axioma\FiltrationBundle\Sorting\AbstractBaseSortingItem;
use Sphinx\SphinxClient;

/**
 * Class SortingItem
 * @package Axioma\FiltrationBundle\Sorting\Sphinx\API
 */
class SortingItem extends AbstractBaseSortingItem
{
    /**
     * {@inheritdoc}
     */
    public function getTransformedDirection()
    {
        return $this->direction == self::DIRECTION_ASC ? SphinxClient::SPH_SORT_ATTR_ASC : SphinxClient::SPH_SORT_ATTR_DESC;
    }

    /**
     * {@inheritdoc}
     */
    public function applySorting($sphinxClient)
    {
        $sphinxClient->SetSortMode(
            $this->getTransformedDirection(),
            $this->getFieldName()
        );

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function setInheritedData(AbstractBaseSortingItem $item)
    {
        $this->setDirection($item->getDirection());
    }
}