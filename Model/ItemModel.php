<?php

namespace Axioma\FiltrationBundle\Model;

/**
 * Class ItemModel
 * @package Axioma\FiltrationBundle\Model
 */
class ItemModel
{
    /**
     * Item namespace - Doctrine ORM.
     *
     * @const
     */
    const DOCTRINE_ORM_NAMESPACE = 'Doctrine';

    /**
     * Item namespace - Doctrine MongoDB ODM.
     *
     * @const
     */
    const DOCTRINE_MONGODB_NAMESPACE = 'MongoDB';

    /**
     * Item namespace - Sphinx API.
     *
     * @const
     */
    const SPHINX_API_NAMESPACE = 'API';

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
    const TYPE_SPHINX_API_ITEM = 20;

    /**
     * Gets available item types.
     *
     * @return array
     */
    public static function getItemTypes()
    {
        return array(
            FiltrationModel::DB_TYPE_DOCTRINE_ORM     => self::TYPE_DOCTRINE_ITEM,
            FiltrationModel::DB_TYPE_DOCTRINE_MONGODB => self::TYPE_DOCTRINE_ITEM,
            FiltrationModel::DB_TYPE_SPHINX_API       => self::TYPE_SPHINX_API_ITEM,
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