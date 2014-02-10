<?php

namespace Axioma\FiltrationBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * This is the class that validates and merges configuration from your app/config files
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html#cookbook-bundles-extension-config-class}
 */
class Configuration implements ConfigurationInterface
{
    /**
     * {@inheritDoc}
     */
    public function getConfigTreeBuilder()
    {
        $treeBuilder = new TreeBuilder();
        $rootNode = $treeBuilder->root('axioma_filtration');

        $rootNode->children()
            ->scalarNode('db_driver')
                ->defaultValue('doctrine_orm')
                ->info('Default DB driver (supports only Doctrine ORM and MongoDB ODM)')
                ->example('doctrine_orm');

        return $treeBuilder;
    }
}
