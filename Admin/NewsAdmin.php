<?php

namespace Axioma\NewsBundle\Admin;

use Imagine\Gd\Imagine;
use Doctrine\ORM\QueryBuilder;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class NewsAdmin
 *
 * @package Axioma\NewsBundle\Admin
 */
class NewsAdmin extends Admin
{
    /**
     * @var bool
     */
    public $imageEnabled;

    /**
     * @var bool
     */
    public $imageRequired;

    /**
     * @var array
     */
    public $thumbs;

    /**
     * @var array
     */
    public $dimensions;

    /**
     * @var boolean
     */
    protected $i18nSupport = false;

    /**
     * @param string $code
     * @param string $class
     * @param string $baseControllerName
     * @param array  $imageParameters
     */
    public function __construct($code, $class, $baseControllerName, $imageParameters)
    {
        parent::__construct($code, $class, $baseControllerName);

        $this->imageEnabled = $imageParameters['enabled'];
        $this->imageRequired = $imageParameters['required'];
        $this->thumbs = $imageParameters['thumbs'];
        $this->dimensions = $imageParameters['dimensions'];
    }

    // Start of image processing

    /**
     * @param \Axioma\NewsBundle\Entity\News $object
     *
     * @return mixed|void
     */
    public function preUpdate($object)
    {
        if ($this->imageEnabled) {
            $this->uploadImages($object);
        }
    }

    /**
     * @param \Axioma\NewsBundle\Entity\News $object
     *
     * @return mixed|void
     */
    public function prePersist($object)
    {
        if ($this->imageEnabled) {
            $this->uploadImages($object);
        }
    }

    /**
     * @param \Axioma\NewsBundle\Entity\News $object
     */
    public function uploadImages($object)
    {
        // 1. Upload original image
        if (false !== $image = $this->uploadFile($object)) {

            // 2. Delete old image if exists
            if ($object->getImage()) {
                $this->deleteFiles($object);
            }

            // 3. Update entity fields
            $object->setImage($image);
            $object->setFile(null);

            // 4. Check if thumbs are needed
            foreach ($this->thumbs as $imageThumb) {

                $setter = 'setImage' . ucfirst($imageThumb);

                $fullImagePath = $object->getRootWebPath() . $image;
                $imagine = new Imagine();
                $original = $imagine->open($fullImagePath);
                $thumb = $imagine->open($fullImagePath);
                $thumbPath = $object->getRootWebPath() . $object->getFullUploadPath()
                    . DIRECTORY_SEPARATOR . $imageThumb . '-' . basename($image);
                $thumbName = $object->getFullUploadPath() . '/' . $imageThumb . '-' . basename($image);

                // 4a. Check if resize is needed
                if (array_key_exists($imageThumb, $this->dimensions)) {

                    if (array_key_exists('width', $this->dimensions[$imageThumb]) && $original->getSize()->getWidth(
                        ) > $this->dimensions[$imageThumb]['width']
                    ) {
                        $thumb->resize($thumb->getSize()->widen($this->dimensions[$imageThumb]['width']));
                    }

                    if (array_key_exists('height', $this->dimensions[$imageThumb]) && $thumb->getSize()->getHeight(
                        ) > $this->dimensions[$imageThumb]['height']
                    ) {
                        $thumb->resize($thumb->getSize()->heighten($this->dimensions[$imageThumb]['height']));
                    }
                }

                // 4b. Save thumbs
                $thumb->save($thumbPath);
                $object->$setter($thumbName);
            }
        }
    }

    /**
     * Upload file
     *
     * @param \Axioma\NewsBundle\Entity\News $object
     * @param string                         $uploadPath
     * @param string                         $fileName
     *
     * @return bool|string
     */
    protected function uploadFile($object, $uploadPath = null, $fileName = null)
    {
        $file = $object->getFile();
        if (!$file instanceof UploadedFile) {
            return false;
        }

        if (null === $fileName) {
            if (null === $ext = $file->guessExtension()) {
                $ext = $file->getExtension();
            }

            $fileName = sha1(uniqid(mt_rand(), true));

            if (null !== $ext) {
                $fileName .= '.' . $ext;
            }
        }

        $fullUploadPath = $object->getFullUploadPath($uploadPath);
        $rootPath = $object->getRootWebPath();

        $movePath = $rootPath . $fullUploadPath;

        $file->move($movePath, $fileName);

        return $fullUploadPath . '/' . $fileName;
    }

    /**
     * @param \Axioma\NewsBundle\Entity\News $object
     */
    protected function deleteFiles($object)
    {
        $fs = new Filesystem();

        // Remove main file
        if ($object->getImage() !== null && $fs->exists($object->getRootWebPath() . $object->getImage())) {
            $fs->remove($object->getRootWebPath() . $object->getImage());
        }

        // Remove thumbs if any
        foreach ($this->thumbs as $imageThumb) {
            $getter = 'getImage' . ucfirst($imageThumb);
            if ($object->$getter() !== null && $fs->exists($object->getRootWebPath() . $object->$getter())) {
                $fs->remove($object->getRootWebPath() . $object->$getter());
            }
        }
    }

    // End of image processing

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
    protected function configureDatagridFilters(DatagridMapper $mapper)
    {
        $mapper
            ->add('title', null, array('label' => 'admin.News.title',))
            ->add('isActive', null, array('label' => 'admin.News.isActive'));
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('title', null, array('label' => 'admin.News.title',))
            ->add(
                'publishedAt',
                null,
                array(
                    'pattern' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.format'),
                    'locale' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.locale'),
                    'label' => 'admin.News.publishedAt',
                )
            )
            ->add(
                'updatedAt',
                null,
                array(
                    'pattern' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.format'),
                    'locale' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.locale'),
                    'label' => 'admin.News.updatedAt',
                )
            )
            ->add('isActive', null, array('label' => 'admin.News.isActive', 'editable' => true))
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
        $container = $this->getConfigurationPool()->getContainer();

        $formMapper
            ->add(
                'slug',
                null,
                array(
                    'required' => false,
                    'label' => 'admin.News.slug',
                    'help' => 'admin.News.slugHelp'
                )
            )
            ->add(
                'createdAt',
                'genemu_jquerydate',
                array(
                    'label' => 'admin.News.createdAt',
                    'required' => false,
                    'widget' => 'single_text',
                    'disabled' => true,
                    'format' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.js_format'),
                    'culture' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.js_locale'),
                    'read_only' => true
                )
            )
            ->add(
                'publishedAt',
                'genemu_jquerydate',
                array(
                    'label' => 'admin.News.publishedAt',
                    'required' => true,
                    'widget' => 'single_text',
                    'format' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.js_format'),
                    'culture' => $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.date.js_locale'),
                    'years' => array(
                        'min' => date("Y"),
                        'max' => date("Y") + 2
                    )
                )
            )
            ->add('isActive', null, array('label' => 'admin.News.isActive'));

        if ($this->imageEnabled) {

            $obj = $this->getSubject();
            $path = $obj->getId() ? $obj->getImage() : '';
            $required = $this->imageRequired && !$obj->getId();

            $config = $this->getConfigurationPool()->getContainer()->getParameter('axioma.news.image');

            $formMapper->add(
                'file',
                'image',
                array(
                    'label' => 'admin.News.file',
                    'required' => $required,
                    'path' => $path,
                    'width' => 300,
                    'height' => 300,
                    'constraints' => array(
                        new Assert\Image(array(
                            'maxSize' => $config['max_size']
                        ))
                    )
                )
            );
        }

        if (!$this->i18nSupport) {
            $formMapper
                ->add(
                    'title',
                    null,
                    array(
                        'required' => true,
                        'label' => 'admin.News.title',
                    )
                )
                ->add(
                    'content',
                    'textarea',
                    array(
                        'required' => true,
                        'attr' => array('class' => 'tinymce'),
                        'label' => 'admin.News.content',
                    )
                );
        } else {
            $transClass = $container->getParameter('axioma.news.class.entity');
            $transField = $container->getParameter('axioma.news.admin.translation_field_alias');

            $formMapper->add('translations', $transField, array(
                'required'           => true,
                'translatable_class' => $transClass,
                'fields'             => $this->getI18nFields()
            ));
        }
    }

    /**
     * Delete images before object delete
     *
     * @param mixed $object
     *
     * @return mixed|void
     */
    public function preRemove($object)
    {
        if ($this->imageEnabled) {
            $this->deleteFiles($object);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function configure()
    {
        $container = $this->getConfigurationPool()->getContainer();
        $this->i18nSupport = $container->getParameter('axioma.news.i18n');
    }


    /**
     * Gets I18N fields for FormMapper.
     *
     * @return array
     */
    protected function getI18nFields()
    {
        return array(
            'title' => array(
                'field_type' => 'text',
                'label' => 'admin.News.title'
            ),
            'content' => array(
                'field_type' => 'textarea',
                'label'      => 'admin.News.content',
                'attr'       => array(
                    'class'      => 'tinymce',
                    'data-theme' => 'advanced'
                )
            )
        );
    }
}