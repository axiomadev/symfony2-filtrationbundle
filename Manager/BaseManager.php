<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Model\FiltrationModel;

/**
 * Class BaseManager
 * @package Axioma\FiltrationBundle\Manager
 */
class BaseManager
{
    /**
     * The name of the DB driver.
     *
     * @var null|string
     */
    protected $dbDriver = null;

    /**
     * The service container.
     *
     * @var Container
     */
    protected $container = null;

    /**
     * @param null           $dbDriver
     * @param ContainerAware $container
     *
     * @throws \Exception
     */
    public function __construct($dbDriver = null, ContainerAware $container)
    {
        if (is_null($dbDriver)) {
            throw new \Exception('You must define the DB driver.');
        }

        if (!array_key_exists($dbDriver, FiltrationModel::getDBTypes())) {
            throw new \Exception(sprintf('Given DB driver "%s" is not supported.', $dbDriver));
        }

        $this->dbDriver = $dbDriver;
        $this->container = $container;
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
    public function getDefaultNamespace($type = 'sorting', $dbDriver = null)
    {
        if (is_null($dbDriver)) {
            $dbDriver = $this->dbDriver;
        }

        return FiltrationModel::getDefaultNamespace($type, $dbDriver);
    }

    /**
     * Creates and returns a Form instance from the type of the form.
     *
     * @param string|FormTypeInterface $type The built type of the form
     * @param mixed                    $data The initial data for the form
     * @param array                    $options Options for the form
     *
     * @return Form
     */
    public function createForm($type, $data = null, array $options = array())
    {
        return $this->container->get('form.factory')->create($type, $data, $options);
    }

    /**
     * @param ContainerAware $container
     *
     * @return static
     */
    public function setContainer($container)
    {
        $this->container = $container;

        return $this;
    }

    /**
     * @return ContainerAware
     */
    public function getContainer()
    {
        return $this->container;
    }

    /**
     * @param null|string $dbDriver
     *
     * @return static
     */
    public function setDbDriver($dbDriver)
    {
        $this->dbDriver = $dbDriver;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getDbDriver()
    {
        return $this->dbDriver;
    }
}