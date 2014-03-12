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
     * @param FormFactory $formFactory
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
     * Creates and returns a Form instance from the type of the form.
     *
     * @param string|FormTypeInterface $type The built type of the form
     * @param mixed $data The initial data for the form
     * @param array $options Options for the form
     *
     * @return Form
     */
    protected function createForm($type, $data = null, array $options = array())
    {
        return $this->formFactory->create($type, $data, $options);
    }
}