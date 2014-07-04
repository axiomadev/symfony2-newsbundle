<?php

namespace Axioma\NewsBundle\Entity;

use Doctrine\ORM\Mapping AS ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="news")
 */
class News extends BaseNews implements NewsInterface
{

}
 