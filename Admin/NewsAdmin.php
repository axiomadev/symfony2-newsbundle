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
            ->add('createdAt')
            ->add('isActive', null, array('editable' => true))
            ->add('_action', '_action', array(
                'actions' => array(
                    'edit' => array(),
                    'delete' => array(),
                )
            ));
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add('title', 'text', array('required' => true))
            ->add('slug', null,
                array(
                    'help' => 'Это поле представляет собой параметр URL: http://site.ru/news/{slug}.
                     <br> Если оставить пустым - сгенерируется автоматически.'
                )
            )
            ->add(
                'content',
                'textarea',
                array(
                    'required' => true,
                    'attr' => array('class' => 'tinymce')
                )
            )
            ->add('created_at')
            ->add('isActive');
    }

}