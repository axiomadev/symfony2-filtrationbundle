<?php

namespace Axioma\FiltrationBundle\Filter\MongoDB;

use Axioma\FiltrationBundle\Filter\AbstractTextFilter;
use Doctrine\MongoDB\Query\Builder;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class TextFilter
 * @package Axioma\FiltrationBundle\Filter\MongoDB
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
            $queryBuilder
                ->field($this->getName())
                ->equals(new \MongoRegex($text));
        }

        return $this;
    }
}