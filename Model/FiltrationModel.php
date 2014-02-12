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
                $ns = sprintf($ns, ItemModel::DOCTRINE_ORM_NAMESPACE);
                break;
            case self::DB_TYPE_DOCTRINE_MONGODB:
                $ns = sprintf($ns, ItemModel::DOCTRINE_MONGODB_NAMESPACE);
                break;
            case self::DB_TYPE_SPHINX_API:
                $ns = sprintf($ns, ItemModel::SPHINX_API_NAMESPACE);
                break;
            default:
                throw new \Exception(sprintf('The DB driver "%s" is not supported.', $dbDriver));
        }

        return $ns;
    }
}