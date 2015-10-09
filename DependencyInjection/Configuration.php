<?php

namespace Axioma\FiltrationBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * Class Configuration
 * @package Axioma\FiltrationBundle\DependencyInjection
 */
class Configuration implements ConfigurationInterface
{
    /**
     * {@inheritDoc}
     */
    public function getConfigTreeBuilder()
    {
        $treeBuilder = new TreeBuilder();

        $treeBuilder->root('axioma_filtration')
            ->children()
                ->arrayNode('filters')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('doctrine_orm')
                            ->defaultFalse()
                        ->end()
                        ->scalarNode('doctrine_mongodb')
                            ->defaultFalse()
                        ->end()
                        ->scalarNode('sphinx_api')
                            ->defaultFalse()
                        ->end()
                    ->end()
                ->end()
                ->scalarNode('form_filters_theme')
                    ->defaultValue('FiltrationBundle:Form:form_filters_theme.html.twig')
                ->end()
            ->end();

        return $treeBuilder;
    }
}
