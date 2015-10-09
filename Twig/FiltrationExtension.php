<?php

namespace Axioma\FiltrationBundle\Twig;

use Axioma\FiltrationBundle\Manager\FilterManager;

/**
 * Class FiltrationExtension
 * @package Axioma\FiltrationBundle\Twig
 */
class FiltrationExtension extends \Twig_Extension
{
    /**
     * @var FilterManager $container
     */
    private $manager;

    /**
     * @param FilterManager $manager
     */
    public function __construct(FilterManager $manager)
    {
        $this->manager = $manager;
    }

    /**
     * {@inheritdoc}
     */
    public function getFunctions()
    {
        return array(
            new \Twig_SimpleFunction('axioma_flr_generate_query_path', array($this->manager, 'generateQueryPath'))
        );
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'axioma_filtration_extension';
    }
}
