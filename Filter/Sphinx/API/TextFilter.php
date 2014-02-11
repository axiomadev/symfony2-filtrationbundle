<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx\API;

use Axioma\FiltrationBundle\Filter\AbstractBaseFilter;

/**
 * Class TextFilter
 * @package Axioma\FiltrationBundle\Filter\Sphinx\API
 */
class TextFilter extends AbstractBaseFilter
{
    /**
     * {@inheritDoc}
     *
     * @param \SphinxClient $sphinxClient
     */
    public function applyFilter($sphinxClient)
    {
        $text = preg_replace('/[^a-zа-я1-9\s]/iu', '', (string)$this->getValue());

        if (!empty($text)) {
            $sphinxClient->query($text);
        }

        return $this;
    }
}