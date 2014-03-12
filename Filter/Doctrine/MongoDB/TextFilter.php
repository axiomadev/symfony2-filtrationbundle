<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\MongoDB;

use Axioma\FiltrationBundle\Filter\Doctrine\AbstractTextFilter;
use Doctrine\MongoDB\Query\Builder;

/**
 * Class TextFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\MongoDB
 */
class TextFilter extends AbstractTextFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        $text = preg_replace('/[^a-zа-я1-9\s]/iu', '', (string)$this->getValue());

        if (!empty($text)) {
            $text = '/' . $text . '/i';

            $queryBuilder
                ->field($this->getFieldName())
                ->equals(new \MongoRegex($text));
        }

        return $this;
    }
}