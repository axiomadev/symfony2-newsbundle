<?php

namespace Axioma\NewsBundle\DependencyInjection;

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

        $treeBuilder->root('axioma_news')
            ->children()
                ->booleanNode('i18n')
                    ->defaultFalse()
                ->end()
                ->arrayNode('admin')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('translation_field_alias')
                            ->defaultValue('a2lix_translations_gedmo')
                            ->info(
                                'Translation form type alias, which is used by FormMapper to map the translation fields. ' .
                                'This property is ignored, if "i18n" is turned off.'
                            )
                        ->end()
                        ->scalarNode('group')
                            ->defaultValue('admin.News.group_label')
                        ->end()
                        ->scalarNode('label')
                            ->defaultValue('admin.News.label')
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('class')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('entity')
                            ->defaultValue('Axioma\NewsBundle\Entity\News')
                        ->end()
                        ->scalarNode('admin')
                            ->defaultValue('Axioma\NewsBundle\Admin\NewsAdmin')
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('date')
                    ->addDefaultsIfNotSet()
                        ->children()
                        ->scalarNode('locale')
                            ->defaultValue('ru_RU')
                        ->end()
                        ->scalarNode('format')
                            ->defaultValue('dd MMMM y\' г.\', HH:mm:ss')
                        ->end()
                        ->scalarNode('js_locale')
                            ->defaultValue('ru')
                        ->end()
                        ->scalarNode('js_format')
                            ->defaultValue('dd.MM.yyyy')
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
