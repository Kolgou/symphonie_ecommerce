<?php

namespace App\Repository;

use App\Entity\Sweatshirt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SweatshirtRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sweatshirt::class);
    }

    public function findFeatured(): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.featured = true')
            ->orderBy('s.id', 'ASC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();
    }

    public function searchByPriceRange(?float $min, ?float $max): array
    {
        $qb = $this->createQueryBuilder('s');

        if (null !== $min) {
            $qb->andWhere('s.price >= :min')->setParameter('min', $min);
        }

        if (null !== $max) {
            $qb->andWhere('s.price <= :max')->setParameter('max', $max);
        }

        return $qb->orderBy('s.price', 'ASC')->getQuery()->getResult();
    }
}