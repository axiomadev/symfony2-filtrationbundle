<?php

namespace Axioma\FiltrationBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Axioma\FiltrationBundle\DependencyInjection\Compiler\FiltrationCompilePass;

/**
 * Class FiltrationBundle
 * @package Axioma\FiltrationBundle
 */
class FiltrationBundle extends Bundle
{


    public function build(ContainerBuilder $container)
    {
        parent::build($container);

        $container->addCompilerPass(new FiltrationCompilePass());
    }

}
