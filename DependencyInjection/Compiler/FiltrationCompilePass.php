<?php

namespace Axioma\FiltrationBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Reference;

/**
 * Class FiltrationCompilePass
 * @package Axioma\FiltrationBundle\DependencyInjection\Compiler
 */
class FiltrationCompilePass implements CompilerPassInterface
{
    /**
     * {@inheritdoc}
     */
    public function process(ContainerBuilder $container)
    {
        if (!$container->hasDefinition('axioma.filtration.manager.filter_type_chain')) {
            return;
        }

        $definition = $container->getDefinition(
            'axioma.filtration.manager.filter_type_chain'
        );

        $taggedServices = $container->findTaggedServiceIds(
            'axioma.filtration.manager.filter'
        );

        foreach ($taggedServices as $id => $tagAttributes) {
            foreach ($tagAttributes as $attributes) {
                $definition->addMethodCall(
                    'addType',
                    array(new Reference($id), $attributes["alias"])
                );
            }
        }
    }
}