<?php

namespace Axioma\FiltrationBundle\Filter\Sphinx;


interface SphinxFilteringInterface
{
    /**
     * Add a query to a multi-query batch. Returns index into results array from runQueries() call
     *
     * @param string $query
     * @param string $index
     * @param string $comment
     *
     * @return integer Results array index.
     * @throws \InvalidArgumentException When filter type, document ID or attribute value is invalid
     */
    public function addQuery($query, $index = '*', $comment = '');

    /**
     * Set values filter; only match records where $attribute value is in (or not in) the given set
     *
     * @param string  $attribute attribute name
     * @param array   $values    value set
     * @param boolean $exclude   whether the filter is exclusive or inclusive
     *
     * @return SphinxFilteringInterface
     * @throws \InvalidArgumentException When attribute name or value array is invalid
     */
    public function setFilter($attribute, array $values, $exclude = false);

    /**
     * Set range filter; only match records if $attribute value between $min and $max (inclusive)
     *
     * @param string  $attribute attribute name
     * @param integer $min       minimum attribute value
     * @param integer $max       maximum attribute value
     * @param boolean $exclude   whether the filter is exclusive or inclusive
     *
     * @return SphinxFilteringInterface
     * @throws \InvalidArgumentException When $attribute, $min, $max or $exclude is invalid
     */
    public function setFilterRange($attribute, $min, $max, $exclude = false);

    /**
     * Set float range filter; only match records if $attribute value between $min and $max (inclusive)
     *
     * @param string  $attribute attribute name
     * @param float   $min       minimum attribute value
     * @param float   $max       maximum attribute value
     * @param boolean $exclude   whether the filter is exclusive or inclusive
     *
     * @return SphinxFilteringInterface
     * @throws \InvalidArgumentException When $attribute, $min, $max or $exclude is invalid
     */
    public function setFilterFloatRange($attribute, $min, $max, $exclude = false);
}
