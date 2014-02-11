<?php

namespace Axioma\FiltrationBundle\Model;

/**
 * Class FilterModel
 * @package Axioma\FiltrationBundle\Model
 */
class FilterModel
{
    /**
     * The name of the "Doctrine ORM" DB driver.
     *
     * @const
     */
    const DB_TYPE_DOCTRINE_ORM = 'doctrine_orm';

    /**
     * The name of the "Doctrine MongoDB ODM" DB driver.
     *
     * @const
     */
    const DB_TYPE_DOCTRINE_MONGODB = 'doctrine_mongodb';

    /**
     * Additional DB source - Sphinx (using Sphinx API).
     *
     * @const
     */
    const DB_TYPE_SPHINX_API = 'sphinx_api';

    /**
     * Sorting item namespace - Doctrine.
     *
     * @const
     */
    const DOCTRINE_SORTING_NAMESPACE = '\\Axioma\\FiltrationBundle\\Sorting\\Doctrine\\%s\\';

    /**
     * Sorting item namespace - Sphinx.
     *
     * @const
     */
    const SPHINX_SORTING_NAMESPACE = '\\Axioma\\FiltrationBundle\\Sorting\\Sphinx\\%s\\';

    /**
     * Filter item namespace - Doctrine.
     *
     * @const
     */
    const DOCTRINE_FILTER_NAMESPACE = '\\Axioma\\Filtration\\Filter\\Doctrine\\%s\\';

    /**
     * Filter item namespace - Sphinx.
     *
     * @const
     */
    const SPHINX_FILTER_NAMESPACE = '\\Axioma\\Filtration\\Filter\\Sphinx\\%s\\';

    /**
     * Item namespace - Doctrine ORM.
     *
     * @const
     */
    const ITEM_DOCTRINE_ORM_NAMESPACE = 'Doctrine';

    /**
     * Item namespace - Doctrine MongoDB ODM.
     *
     * @const
     */
    const ITEM_DOCTRINE_MONGODB_NAMESPACE = 'MongoDB';

    /**
     * Item namespace - Sphinx API.
     *
     * @const
     */
    const ITEM_SPHINX_API_NAMESPACE = 'API';

    /**
     * Type of item - Doctrine.
     *
     * @const
     */
    const TYPE_DOCTRINE_ITEM = 10;

    /**
     * Type of item (linked) - Sphinx API.
     *
     * @const
     */
    const TYPE_LINKED_SPHINX_API = 20;

    /**
     * Filter type - text.
     *
     * @const
     */
    const FILTER_TYPE_TEXT = 10;

    /**
     * Filter type - toggle.
     *
     * @const
     */
    const FILTER_TYPE_TOGGLE = 20;

    /**
     * Filter type - number range.
     *
     * @const
     */
    const FILTER_TYPE_NUMBER_RANGE = 30;

    /**
     * Filter type - number.
     *
     * @const
     */
    const FILTER_TYPE_NUMBER = 40;

    /**
     * Filter type - multiple choice.
     *
     * @const
     */
    const FILTER_TYPE_MULTIPLE_CHOICE = 50;

    /**
     * Filter type - date.
     *
     * @const
     */
    const FILTER_TYPE_DATE = 60;

    /**
     * Filter type - date range.
     *
     * @const
     */
    const FILTER_TYPE_DATE_RANGE = 70;

    /**
     * Gets available DB types.
     *
     * @return array
     */
    public static function getDBTypes()
    {
        return array(
            self::DB_TYPE_DOCTRINE_ORM,
            self::DB_TYPE_DOCTRINE_MONGODB,
            self::DB_TYPE_SPHINX_API,
        );
    }

    /**
     * Gets available item types.
     *
     * @return array
     */
    public static function getItemTypes()
    {
        return array(
            self::DB_TYPE_DOCTRINE_ORM     => self::TYPE_DOCTRINE_ITEM,
            self::DB_TYPE_DOCTRINE_MONGODB => self::TYPE_DOCTRINE_ITEM,
            self::DB_TYPE_SPHINX_API       => self::TYPE_LINKED_SPHINX_API,
        );
    }

    /**
     * Gets default item type.
     *
     * @return int
     */
    public static function getDefaultItemType()
    {
        return self::TYPE_DOCTRINE_ITEM;
    }

    /**
     * Gets item type by DB type.
     *
     * @param int $dbType
     *
     * @return int
     */
    public static function getItemTypeByDBType($dbType)
    {
        $itemTypes = self::getItemTypes();

        return array_key_exists($dbType, $itemTypes) ? $itemTypes[$dbType] : self::getDefaultItemType();
    }

    /**
     * Gets filter types.
     *
     * @return array
     */
    public static function getFilterTypes()
    {
        return array(
            self::FILTER_TYPE_TEXT            => 'Text',
            self::FILTER_TYPE_TOGGLE          => 'Toggle',
            self::FILTER_TYPE_NUMBER          => 'Number',
            self::FILTER_TYPE_NUMBER_RANGE    => 'NumberRange',
            self::FILTER_TYPE_MULTIPLE_CHOICE => 'MultipleChoice',
            self::FILTER_TYPE_DATE            => 'Date',
            self::FILTER_TYPE_DATE_RANGE      => 'DateRange'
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

    /**
     * Gets default namespace for items.
     *
     * @param string $type
     * @param null   $dbDriver
     *
     * @return string
     * @throws \Exception
     */
    public static function getDefaultNamespace($type = 'sorting', $dbDriver)
    {
        if ($type == 'sorting') {
            $ns = self::DOCTRINE_SORTING_NAMESPACE;
        } else {
            $ns = self::DOCTRINE_FILTER_NAMESPACE;
        }

        switch ($dbDriver) {
            case self::DB_TYPE_DOCTRINE_ORM:
                $ns = sprintf($ns, self::ITEM_DOCTRINE_ORM_NAMESPACE);
                break;
            case self::DB_TYPE_DOCTRINE_MONGODB:
                $ns = sprintf($ns, self::ITEM_DOCTRINE_MONGODB_NAMESPACE);
                break;
            case self::DB_TYPE_SPHINX_API:
                $ns = sprintf($ns, self::ITEM_SPHINX_API_NAMESPACE);
                break;
            default:
                throw new \Exception(sprintf('The DB driver "%s" is not supported.', $dbDriver));
        }

        return $ns;
    }
}