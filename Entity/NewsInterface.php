<?php

namespace Axioma\NewsBundle\Entity;

interface NewsInterface
{
    /**
     * @param string $title
     */
    public function setTitle($title);

    /**
     * Get image
     *
     * @return string
     */
    public function getImage();

    /**
     * Sets file.
     *
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile|null $file
     */
    public function setFile($file);

    /**
     * Method setCreatedAt
     *
     *
     * @return self
     */
    public function setCreatedAt();

    /**
     * Get publishedAt
     *
     * @return \DateTime
     */
    public function getPublishedAt();

    /**
     * Set image thumb
     *
     * @param string $image
     * @return News
     */
    public function setImageThumb($image);

    /**
     * Get content
     *
     * @return mixed
     */
    public function getContent();

    /**
     * Get id
     *
     * @return int
     */
    public function getId();

    /**
     * Get full upload path relative to root web path
     *
     * @return string
     */
    public function getFullUploadPath();

    /**
     * @return boolean
     */
    public function isActive();

    /**
     * @return boolean
     */
    public function getActive();

    /**
     * @param boolean $active
     */
    public function setActive($active);

    /**
     * Get file.
     *
     * @return \Symfony\Component\HttpFoundation\File\UploadedFile|null
     */
    public function getFile();

    /**
     * Get createdAt
     *
     * @return \DateTime
     */
    public function getCreatedAt();

    /**
     * @param \DateTime $date
     */
    public function setPublishedAt($date);

    /**
     * Set image big thumb
     *
     * @param string $image
     * @return News
     */
    public function setImageBigThumb($image);

    /**
     * Set image
     *
     * @param string $image
     * @return News
     */
    public function setImage($image);

    /**
     * Get image thumb
     *
     * @return string
     */
    public function getImageThumb();

    /**
     * Get slug
     *
     * @return string
     */
    public function getSlug();

    /**
     * Get uplaod path for image files relative to root upload path
     *
     * @return string
     */
    public function getUploadPath();

    /**
     * Get image thumb
     *
     * @return string
     */
    public function getImageBigThumb();

    /**
     * Get title
     *
     * @return string
     */
    public function getTitle();

    /**
     * Get root web path
     *
     * @return string
     */
    public function getRootWebPath();

    /**
     * @param mixed $content
     */
    public function setContent($content);

    /**
     * @param string $slug
     */
    public function setSlug($slug);

    /**
     * Get updatedAt
     *
     * @return \DateTime
     */
    public function getUpdatedAt();

    /**
     * Method setUpdatedAt
     */
    public function setUpdatedAt();
}
