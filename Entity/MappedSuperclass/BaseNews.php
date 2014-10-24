<?php

namespace Axioma\NewsBundle\Entity\MappedSuperclass;

use Axioma\NewsBundle\Entity\NewsInterface;
use Axioma\NewsBundle\Entity\NewsTranslation;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping AS ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Class BaseNews
 *
 * @package Axioma\NewsBundle\Entity\MappedSuperclass
 *
 * @ORM\MappedSuperclass
 *
 * @ORM\HasLifecycleCallbacks
 *
 * @UniqueEntity("slug")
 */
class BaseNews implements NewsInterface
{
    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @var string
     *
     * @ORM\Column(type="string", unique=true, length=255, nullable=false)
     * @Gedmo\Mapping\Annotation\Slug(fields={"title"})
     */
    protected $slug;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="string", length=255, nullable=false)
     * @Assert\NotBlank()
     * @Assert\Length(max="255")
     * @Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation(notNull=true)
     * @Gedmo\Mapping\Annotation\Translatable
     */
    protected $title;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_active", type="boolean", nullable=false)
     */
    protected $active = true;

    /**
     * @var string
     *
     * @ORM\Column(name="content", type="text", nullable=false)
     *
     * @Assert\NotBlank()
     * @Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation(notNull=true)
     *
     * @Gedmo\Mapping\Annotation\Translatable
     */
    protected $content;

    /**
     *
     * @var \DateTime
     *
     * @ORM\Column(name="published_at", type="datetime", nullable=false)
     * @Assert\NotBlank
     */
    protected $publishedAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime", nullable=false)
     */
    protected $createdAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="updated_at", type="datetime", nullable=false)
     */
    protected $updatedAt;

    /**
     *
     * @var string
     *
     * @ORM\Column(name="image", type="string", length=255, nullable=true)
     */
    protected $image;

    /**
     *
     * @var string
     *
     * @ORM\Column(name="image_thumb", type="string", length=255, nullable=true)
     */
    protected $imageThumb;

    /**
     *
     * @var string
     *
     * @ORM\Column(name="image_big_thumb", type="string", length=255, nullable=true)
     */
    protected $imageBigThumb;

    /**
     * Variable for file uploading
     *
     * @var UploadedFile|null
     */
    protected $file;

    /**
     * @var NewsTranslation[]|ArrayCollection
     *
     * @ORM\OneToMany(
     *      targetEntity="Axioma\NewsBundle\Entity\NewsTranslation",
     *      mappedBy="object",
     *      cascade={"persist", "remove"}
     * )
     */
    protected $translations;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->translations = new ArrayCollection();
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->getTitle() ?: '';
    }

    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * {@inheritdoc}
     */
    public function setSlug($slug)
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getSlug()
    {
        return $this->slug;
    }

    /**
     * {@inheritdoc}
     */
    public function isActive()
    {
        return $this->active;
    }

    /**
     * {@inheritdoc}
     */
    public function setActive($active)
    {
        $this->active = $active;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getActive()
    {
        return $this->active;
    }

    /**
     * {@inheritdoc}
     */
    public function setContent($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * {@inheritdoc}
     */
    public function setImage($image)
    {
        $this->image = $image;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getImage()
    {
        return $this->image;
    }

    /**
     * {@inheritdoc}
     */
    public function setImageThumb($image)
    {
        $this->imageThumb = $image;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getImageThumb()
    {
        return $this->imageThumb;
    }

    /**
     * {@inheritdoc}
     */
    public function setImageBigThumb($image)
    {
        $this->imageBigThumb = $image;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getImageBigThumb()
    {
        return $this->imageBigThumb;
    }

    /**
     * {@inheritdoc}
     */
    public function setPublishedAt($date)
    {
        $this->publishedAt = $date;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getPublishedAt()
    {
        return $this->publishedAt;
    }

    /**
     * @ORM\PrePersist
     *
     * @return $this
     */
    public function setCreatedAt()
    {
        $this->createdAt = new \Datetime();

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * @ORM\PreUpdate
     * @ORM\PrePersist
     *
     * @return $this
     */
    public function setUpdatedAt()
    {
        $this->updatedAt = new \Datetime();

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     * Sets file.
     *
     * @param UploadedFile|null $file
     *
     * @return $this
     */
    public function setFile($file)
    {
        $this->file = $file;

        return $this;
    }

    /**
     * Get file.
     *
     * @return UploadedFile|null
     */
    public function getFile()
    {
        return $this->file;
    }

    /**
     * Get uplaod path for image files relative to root upload path
     *
     * @return string
     */
    public function getUploadPath()
    {
        return '/news';
    }

    /**
     * Get root web path
     *
     * @return string
     */
    public function getRootWebPath()
    {
        return realpath(__DIR__ . '/../../../../../../../web');
    }

    /**
     * Get full upload path relative to root web path
     *
     * @return string
     */
    public function getFullUploadPath()
    {
        return '/uploads' . $this->getUploadPath();
    }


    /**
     * Add translations
     *
     * @param $translation
     *
     * @return $this
     */
    public function addTranslation($translation)
    {
        if (!$this->translations->contains($translation)) {
            $translation->setObject($this);
            $this->translations[] = $translation;
        }

        return $this;
    }

    /**
     * Remove translations
     *
     * @param $translation
     *
     * @return $this
     */
    public function removeTranslation($translation)
    {
        $this->translations->removeElement($translation);

        return $this;
    }

    /**
     * Get translations
     *
     * @return ArrayCollection
     */
    public function getTranslations()
    {
        return $this->translations;
    }
}