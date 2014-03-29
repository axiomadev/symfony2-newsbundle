<?php

namespace Axioma\NewsBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;

/**
 * News admin
 */
class NewsAdmin extends Admin
{
    protected $baseRouteName = 'news';
    protected $baseRoutePattern = 'news';
    protected $classnameLabel = 'news';


    /**
     * Get administer icon
     *
     * @return string
     */
    public function getIcon()
    {
        return 'bundles/news/icons/news.png';
    }

    /**
     * {@inheritDoc}
     */
    public function getBatchActions()
    {
        return array();
    }

    /**
     * {@inheritDoc}
     */
    protected function configureDatagridFilters(DatagridMapper $mapper)
    {
        $mapper
            ->add('title');
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('title')
            ->add('publishedAt')
            ->add('updatedAt')
            ->add('isActive', null, array('editable' => true))
            ->add(
                '_action',
                '_action',
                array(
                    'actions' => array(
                        'edit' => array(),
                        'delete' => array(),
                    )
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $i18nFormType = $this->getConfigurationPool()
            ->getContainer()
            ->getParameter('axioma.news.admin.i18n_form_type');

        $i18nFields = array(
            'title' => array(
                'required' => true
            ),
            'content' => array(
                'required' => true,
                'attr' => array('class' => 'tinymce'),
            )
        );

        $formMapper
            ->add(
                'slug',
                null,
                array(
                    'help' => 'Это поле представляет собой параметр URL: http://site.ru/news/{slug}.
                     <br> Если оставить пустым - сгенерируется автоматически.'
                )
            )
            ->add(
                'createdAt',
                'genemu_jquerydate',
                array(
                    'required' => false,
                    'widget' => 'single_text',
                    'disabled' => true,
                    'read_only' => true
                )
            )
            ->add(
                'publishedAt',
                'genemu_jquerydate',
                array(
                    'required' => true,
                    'widget' => 'single_text',
                    'years' => array(
                        'min' => date("Y"),
                        'max' => date("Y") + 2
                    )
                )
            )
            ->add('isActive');

        $formMapper
            ->add(
                'translations',
                $i18nFormType,
                array(
                    'translatable_class' => 'Axioma\NewsBundle\Entity\News',
                    'fields' => $i18nFields
                )
            );
    }

}