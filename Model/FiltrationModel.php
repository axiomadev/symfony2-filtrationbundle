<?php

namespace Axioma\FiltrationBundle\Model;

/**
 * The model contains all necessary constants with namespaces, types, etc.
 *
 * Class FiltrationModel
 * @package Axioma\FiltrationBundle\Model
 */
class FiltrationModel
{
    // Names of the supported DB types
    const DB_TYPE_DOCTRINE_ORM = 'doctrine_orm';
    const DB_TYPE_DOCTRINE_MONGODB = 'doctrine_mongodb';
    const DB_TYPE_SPHINX_API = 'sphinx_api';

    // Supported DB types namespaces
    const DOCTRINE_SORTING_NAMESPACE = '\\Axioma\\FiltrationBundle\\Sorting\\Doctrine\\%s\\';
    const DOCTRINE_FILTER_NAMESPACE = '\\Axioma\\FiltrationBundle\\Filter\\Doctrine\\%s\\';
    const SPHINX_SORTING_NAMESPACE = '\\Axioma\\FiltrationBundle\\Sorting\\Sphinx\\%s\\';
    const SPHINX_FILTER_NAMESPACE = '\\Axioma\\FiltrationBundle\\Filter\\Sphinx\\%s\\';

    // Item namespaces
    const ITEM_DOCTRINE_ORM_NAMESPACE = 'ORM';
    const ITEM_DOCTRINE_MONGODB_NAMESPACE = 'MongoDB';
    const ITEM_SPHINX_API_NAMESPACE = 'API';

    // Item types
    const TYPE_DOCTRINE_ITEM = 10;
    const TYPE_SPHINX_API_ITEM = 20;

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
                if ($type == 'sorting') {
                    $ns = self::SPHINX_SORTING_NAMESPACE;
                } else {
                    $ns = self::SPHINX_FILTER_NAMESPACE;
                }

                $ns = sprintf($ns, self::ITEM_SPHINX_API_NAMESPACE);
                break;
            default:
                throw new \Exception(sprintf('The DB driver "%s" is not supported.', $dbDriver));
        }

        return $ns;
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
            self::DB_TYPE_SPHINX_API       => self::TYPE_SPHINX_API_ITEM,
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
}