<?php

namespace Axioma\NewsBundle\Entity\Repository;

use Doctrine\ORM\EntityRepository;

/**
 * Class NewsRepository
 *
 * @package Axioma\NewsBundle\Entity\Repository
 */
class NewsRepository extends EntityRepository
{
    /**
     * @param $offset
     * @param $limit
     * @return mixed
     */
    public function getActiveNewsByPagination($offset, $limit)
    {
        $qb = $this->createQueryBuilder('n')
            ->where('n.isActive = true')
            ->andWhere('n.publishedAt <= :dt')
            ->setParameter('dt', new \DateTime())
            ->orderBy('n.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        return $qb->getQuery()->getResult();
    }

    /**
     * @return int
     */
    public function getActiveNewsCount()
    {
        $qb = $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->where('n.isActive = true')
            ->andWhere('n.publishedAt <= :dt')
            ->setParameter('dt', new \DateTime());

        return (int) $qb->getQuery()->getSingleScalarResult();
    }
}
