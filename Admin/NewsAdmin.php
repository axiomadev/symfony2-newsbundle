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
     * @var string
     */
    public $imageMaxSize;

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
        $this->imageMaxSize = $imageParameters['max_size'];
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
        if ($this->i18nSupport) {

            $mapper->add(
                'title',
                'doctrine_orm_callback',
                [
                    'callback' => [$this, 'getTitleFilter'],
                    'label'    => 'admin.news.title'
                ]
            );

        } else {
            $mapper->add('title', null, ['label' => 'admin.page.title']);
        }

        $mapper->add('active', null, ['label' => 'admin.news.active']);
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('title', null, ['label' => 'admin.news.title',])
            ->add(
                'publishedAt',
                null,
                [
                    'label'   => 'admin.news.publishedAt',
                    'pattern' => 'd MMMM y',
                ]
            )
            ->add(
                'updatedAt',
                null,
                [
                    'label'   => 'admin.news.updatedAt',
                    'pattern' => 'd MMMM y HH:mm:ss',
                ]
            )
            ->add(
                'active',
                null,
                [
                    'label'    => 'admin.news.active',
                    'editable' => true
                ]
            )
            ->add(
                '_action',
                '_action',
                [
                    'actions' => [
                        'edit'   => [],
                        'delete' => [],
                    ]
                ]
            );
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $container = $this->getConfigurationPool()->getContainer();

        $useTabs = $container->getParameter('axioma.page.admin.use_tabs');

        if ($this->i18nSupport) {
            $transClass = $container->getParameter('axioma.news.class.entity');
            $transField = $container->getParameter('axioma.news.admin.translation_field_alias');

            if ($useTabs) {
                $formMapper
                    ->with('admin.news.tabGeneral', ['tab' => true])
                    ->with('');
            } else {
                $formMapper->with('admin.news.tabGeneral', ['class' => 'col-md-8']);
            }

            $formMapper->add(
                'translations',
                $transField,
                [
                    'required'           => true,
                    'translatable_class' => $transClass,
                    'fields'             => $this->getI18nFields()
                ]
            );

            if ($useTabs) {
                $formMapper->end();
            }
            $formMapper->end();

        } else {

            if ($useTabs) {
                $formMapper
                    ->with('admin.news.tabGeneral', ['tab' => true])
                    ->with('');
            } else {
                $formMapper->with('admin.news.tabGeneral', ['class' => 'col-md-8']);
            }

            $formMapper
                ->add(
                    'title',
                    null,
                    [
                        'required' => true,
                        'label'    => 'admin.news.title',
                    ]
                )
                ->add(
                    'content',
                    'textarea',
                    [
                        'required' => true,
                        'attr'     => ['class' => 'tinymce'],
                        'label'    => 'admin.news.content',
                    ]
                );

            if ($useTabs) {
                $formMapper->end();
            }
            $formMapper->end();

        }

        if ($useTabs) {
            $formMapper
                ->with('admin.news.tabOptions', ['tab' => true])
                ->with('');
        } else {
            $formMapper->with('admin.news.tabOptions', ['class' => 'col-md-4']);
        }

        $formMapper
            ->add(
                'slug',
                null,
                [
                    'required' => false,
                    'label'    => 'admin.news.slug',
                    'help'     => 'admin.news.slugHelp'
                ]
            )
            ->add(
                'publishedAt',
                'genemu_jquerydate',
                [
                    'label'    => 'admin.news.publishedAt',
                    'required' => true,
                    'widget'   => 'single_text',
                    'format'   => $container->getParameter('axioma.news.date.format'),
                    'culture'  => $container->getParameter('axioma.news.date.locale'),
                    'years'    => [
                        'min' => date("Y"),
                        'max' => date("Y") + 2
                    ]
                ]
            )
            ->add('active', null, ['label' => 'admin.news.active']);

        $isUpdate = $this->getSubject()->getId();
        if ($isUpdate) {

            $formatter = new \IntlDateFormatter(
                \Locale::getDefault(),
                \IntlDateFormatter::MEDIUM,
                \IntlDateFormatter::MEDIUM,
                date_default_timezone_get()
            );
            $formatter->setLenient(false);

            $formMapper
                ->add(
                    'createdAt',
                    'text',
                    [
                        'label'     => 'admin.news.createdAt',
                        'required'  => false,
                        'disabled'  => true,
                        'data' => $formatter->format($this->getSubject()->getCreatedAt())
                    ]
                )
                ->add(
                    'updatedAt',
                    'text',
                    [
                        'label'     => 'admin.news.createdAt',
                        'required'  => false,
                        'disabled'  => true,
                        'data'     => $formatter->format($this->getSubject()->getUpdatedAt())
                    ]
                );
        }


        if ($this->imageEnabled) {

            $obj = $this->getSubject();
            $path = $obj->getId() ? $obj->getImage() : '';
            $required = $this->imageRequired && !$obj->getId();

            $formMapper->add(
                'file',
                'image',
                [
                    'label'       => 'admin.news.file',
                    'required'    => $required,
                    'path'        => $path,
                    'width'       => 300,
                    'constraints' => [
                        new Assert\Image(['maxSize' => $this->imageMaxSize])
                    ]
                ]
            );
        }

        if ($useTabs) {
            $formMapper->end();
        }
        $formMapper->end();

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
        return [
            'title'   => [
                'field_type' => 'text',
                'label'      => 'admin.news.title'
            ],
            'content' => [
                'field_type' => 'textarea',
                'label'      => 'admin.news.content',
                'attr'       => [
                    'class'      => 'tinymce',
                    'data-theme' => 'advanced'
                ]
            ]
        ];
    }

    /**
     * Gets title filter.
     *
     * @param QueryBuilder $queryBuilder
     * @param string       $alias
     * @param string       $field
     * @param array        $value
     */
    public function getTitleFilter($queryBuilder, $alias, $field, $value)
    {
        if (!$value['value']) {
            return;
        }

        if ($this->i18nSupport) {
            $queryBuilder
                ->leftJoin(sprintf('%s.translations', $alias), 't')
                ->where(sprintf('%s.title LIKE :value', $alias))
                ->orWhere('t.field = :titleField AND t.content LIKE :value')
                ->setParameters(['titleField' => 'title', 'value' => '%' . $value['value'] . '%']);
        }
    }
}