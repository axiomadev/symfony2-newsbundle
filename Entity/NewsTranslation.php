<?php

namespace Axioma\NewsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Gedmo\Translatable\Entity\MappedSuperclass\AbstractPersonalTranslation;

/**
 * @ORM\Entity
 * @ORM\Table(name="news_translation",
 *      uniqueConstraints={@ORM\UniqueConstraint(name="translation_unique_idx", columns={
 *          "locale", "object_id", "field"
 *      })}
 * )
 */
class NewsTranslation extends AbstractPersonalTranslation implements NewsTranslationInterface
{
    /**
     * @ORM\ManyToOne(targetEntity="Axioma\NewsBundle\Entity\News", inversedBy="translations")
     * @ORM\JoinColumn(name="object_id", referencedColumnName="id", onDelete="CASCADE", nullable=false)
     */
    protected $object;

    /**
     * @param string $locale
     * @param string $field
     * @param string $value
     */
    public function __construct($locale = null, $field = null, $value = null)
    {
        $this->setLocale($locale);
        $this->setField($field);
        $this->setContent($value);
    }
}