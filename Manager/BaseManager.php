<?php

namespace Axioma\FiltrationBundle\Manager;

use Axioma\FiltrationBundle\Model\FiltrationModel;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\Form\Form;
use Symfony\Component\Form\FormTypeInterface;

/**
 * Class BaseManager
 * @package Axioma\FiltrationBundle\Manager
 */
class BaseManager
{
    /**
     * @var \Symfony\Component\Form\FormFactory
     */
    protected $formFactory;

    /**
     * @var FilterTypeChain
     */
    protected $filterChain;

    /**
     * The name of the collection form widget.
     *
     * @var string
     */
    protected $collectionFormName = 'axioma_flr_col';

    /**
     * The name of the filter widgets.
     *
     * @var string
     */
    protected $filterFormName = 'filters';

    /**
     * @param FormFactory     $formFactory
     * @param FilterTypeChain $filterChain
     *
     * @throws \Exception
     */
    public function __construct(FormFactory $formFactory, FilterTypeChain $filterChain)
    {
        $this->formFactory = $formFactory;
        $this->filterChain = $filterChain;
    }

    /**
     * Generates query path.
     *
     * @param string|array $name Widget name
     *
     * @return string
     */
    public function generateQueryPath($name)
    {
        if (!is_array($name)) {
            $name = array($name => '');
        }

        $path = array(
            $this->getCollectionFormName() => array(
                $this->getFilterFormName() => $name
            )
        );

        return http_build_query($path);
    }

    /**
     * @return string
     */
    public function getCollectionFormName()
    {
        return $this->collectionFormName;
    }

    /**
     * @return string
     */
    public function getFilterFormName()
    {
        return $this->filterFormName;
    }

    /**
     * Creates and returns a Form instance from the type of the form.
     *
     * @param string|FormTypeInterface $type The built type of the form
     * @param mixed                    $data The initial data for the form
     * @param array                    $options Options for the form
     * @param null|string              $name Name of the form for FormFactory::createNamed()
     *
     * @return Form
     */
    protected function createForm($type, $data = null, array $options = array(), $name = null)
    {
        if ($name !== null) {
            return $this->formFactory->createNamed($name, $type, $data, $options);
        }

        return $this->formFactory->create($type, $data, $options);
    }
}
