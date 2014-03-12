<?php

namespace Axioma\FiltrationBundle\Model;

/**
 * Class FilterTypeModel
 * @package Axioma\FiltrationBundle\Model
 */
class FilterTypeModel
{
    // Filter types
    const TYPE_TEXT = 'text';
    const TYPE_BOOLEAN = 'boolean';
    const TYPE_NUMBER_RANGE = 'numberrange';
    const TYPE_NUMBER = 'number';
    const TYPE_MULTIPLE_CHOICE = 'multiplechoice';
    const TYPE_DATE = 'date';
    const TYPE_DATE_RANGE = 'daterange';

    /**
     * Gets filter types.
     * The values are the classes prefixes.
     *
     * @return array
     */
    public static function getFilterTypes()
    {
        return array(
            self::TYPE_TEXT            => 'Text',
            self::TYPE_BOOLEAN          => 'Boolean',
            self::TYPE_NUMBER          => 'Number',
            self::TYPE_NUMBER_RANGE    => 'NumberRange',
            self::TYPE_MULTIPLE_CHOICE => 'MultipleChoice',
            self::TYPE_DATE            => 'Date',
            self::TYPE_DATE_RANGE      => 'DateRange'
        );
    }

    /**
     * Gets filter type as text.
     *
     * @param int $filterType
     *
     * @return string|null
     */
    public static function getFilterTypeAsText($filterType)
    {
        $filterTypes = self::getFilterTypes();

        if (!array_key_exists($filterType, $filterTypes)) {
            return null;
        }

        return $filterTypes[$filterType];
    }
}