<?php

namespace Axioma\NewsBundle\Entity;

use Axioma\NewsBundle\Entity\MappedSuperclass\BaseNews;
use Doctrine\ORM\Mapping AS ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="news")
 *
 * @Axioma\AdminBundle\Validator\Constraints\Translatable
 *
 * @Gedmo\Mapping\Annotation\TranslationEntity(class="Axioma\NewsBundle\Entity\NewsTranslation")
 */
class News extends BaseNews implements NewsInterface
{

}
