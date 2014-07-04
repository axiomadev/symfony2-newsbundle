<?php

namespace Axioma\NewsBundle\DependencyInjection;

use Doctrine\Common\Annotations\AnnotationReader;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;

/**
 * This is the class that loads and manages your bundle configuration
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html}
 */
class NewsExtension extends Extension
{
    /**
     * {@inheritDoc}
     */
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        // Ignoring exceptions of this annotations,
        // because Gedmo\Translatable is required only when using i18n support.
        AnnotationReader::addGlobalIgnoredName('Gedmo\Mapping\Annotation\TranslationEntity');
        AnnotationReader::addGlobalIgnoredName('Gedmo\Mapping\Annotation\Translatable');

        // Ignoring these too, because Axioma AdminBundle is not a required dependency for this bundle.
        AnnotationReader::addGlobalIgnoredName('Axioma\AdminBundle\Validator\Constraints\Translatable');
        AnnotationReader::addGlobalIgnoredName('Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation');

        $this->mapParameters($config, $container, array(
            'i18n'  => 'axioma.news.i18n',
            'class' => array(
                'entity' => 'axioma.news.class.entity',
                'admin'  => 'axioma.news.class.admin',
            ),
            'admin' => array(
                'translation_field_alias' => 'axioma.news.admin.translation_field_alias',
                'group'                   => 'axioma.news.admin.group',
                'label'                   => 'axioma.news.admin.label',
            ),
            'date' => array(
                'locale' => 'axioma.news.date.locale',
                'js_locale' => 'axioma.news.date.js_locale',
                'format' => 'axioma.news.date.format',
                'js_format' => 'axioma.news.date.js_format',
            )
        ));

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('services.yml');
    }

    /**
     * Maps necessary config parameters to the global parameter scope ($container->setParameter()).
     *
     * @param array            $config Bundle config array
     * @param ContainerBuilder $container
     * @param array            $names Array of parameters to be mapped. Must consist of the following structure:
     *                                  [
     *                                      'config_key' => 'mapped_config_key',
     *                                      'config_key2' => [
     *                                          'config_key3' => 'mapped_config_key3',
     *                                      ]
     *                                  ]
     */
    protected function mapParameters(array $config, ContainerBuilder $container, array $names)
    {
        foreach ($config as $key => $value) {
            if (!array_key_exists($key, $names)) {
                continue;
            }

            $mappedElement = $names[$key];

            if (!is_array($value)) {
                $container->setParameter($mappedElement, $value);

                continue;
            }

            // Otherwise, it is an array.
            foreach ($value as $childKey => $childValue) {
                if (!array_key_exists($childKey, $mappedElement)) {
                    continue;
                }

                if (is_array($childValue)) {
                    $this->mapParameters($childValue, $container, $mappedElement);
                } else {
                    $container->setParameter($mappedElement[$childKey], $childValue);
                }
            }
        }
    }
}
