<?php 

namespace App\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('d07');

        $treeBuilder->getRootNode()
            ->children()
                ->integerNode('number')->defaultValue(0)->end()
                ->booleanNode('enable')->defaultFalse()->end()
            ->end();

        return $treeBuilder;
    }
}