<?php

namespace Axioma\FiltrationBundle\Model;

/**
 * Class FilterModel
 * @package Axioma\FiltrationBundle\Model
 */
class FilterModel
{
    /**
     * Filter type - text.
     *
     * @const
     */
    const TYPE_TEXT = 10;

    /**
     * Filter type - toggle.
     *
     * @const
     */
    const TYPE_TOGGLE = 20;

    /**
     * Filter type - number range.
     *
     * @const
     */
    const TYPE_NUMBER_RANGE = 30;

    /**
     * Filter type - number.
     *
     * @const
     */
    const TYPE_NUMBER = 40;

    /**
     * Filter type - multiple choice.
     *
     * @const
     */
    const TYPE_MULTIPLE_CHOICE = 50;

    /**
     * Filter type - date.
     *
     * @const
     */
    const TYPE_DATE = 60;

    /**
     * Filter type - date range.
     *
     * @const
     */
    const TYPE_DATE_RANGE = 70;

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
            self::TYPE_TOGGLE          => 'Toggle',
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