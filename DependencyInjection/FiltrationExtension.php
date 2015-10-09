<?php

namespace Axioma\FiltrationBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;

/**
 * Class FiltrationExtension
 * @package Axioma\FiltrationBundle\DependencyInjection
 */
class FiltrationExtension extends Extension
{
    /**
     * {@inheritDoc}
     */
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        // Setting base form filters theme.
        $theme = $config['form_filters_theme'];

        if ($theme === null) {
            $theme = 'FiltrationBundle:Form:form_filters_theme.html.twig';
        }

        $container->setParameter('twig.form.resources', array_merge(
            $container->getParameter('twig.form.resources'),
            array($theme)
        ));

        // Loading additional configs.
        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yml');

        // Loading enabled filter services.
        foreach ($config['filters'] as $type => $isEnabled) {
            if ($isEnabled === true) {
                $loader->load(sprintf('%s_filters.yml', $type));
            }
        }
    }
}
