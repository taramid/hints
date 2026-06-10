<?php

namespace App\Repository;

use App\Entity\Wisdom;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Wisdom>
 */
class WisdomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Wisdom::class);
    }

    //    /**
    //     * @return Wisdom[] Returns an array of Wisdom objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('w')
    //            ->andWhere('w.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('w.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Wisdom
    //    {
    //        return $this->createQueryBuilder('w')
    //            ->andWhere('w.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findOneRandomBut(?int $excludeId = null): ?Wisdom
    {
        $qb = $this->createQueryBuilder('w');

        if ($excludeId !== null) {
            $qb->andWhere('w.id != :excludeId')
               ->setParameter('excludeId', $excludeId);
        }

        $count = (int) $qb->select('COUNT(w.id)')
            ->getQuery()
            ->getSingleScalarResult();

        if (0 === $count) {
            // If excluding leaves no results, fall back to any random item
            return $excludeId !== null ? $this->findOneRandomBut() : null;
        }

        $qb = $this->createQueryBuilder('w')
            ->setFirstResult(random_int(0, $count - 1))
            ->setMaxResults(1);

        if (null !== $excludeId) {
            $qb->andWhere('w.id != :excludeId')
               ->setParameter('excludeId', $excludeId);
        }

        return $qb->getQuery()->getOneOrNullResult();
    }
}
