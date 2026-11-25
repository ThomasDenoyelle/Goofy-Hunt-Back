<?php

namespace App\Repository;

use App\Entity\TreasureHunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TreasureHunt>
 */
class TreasureHuntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TreasureHunt::class);
    }

    /**
     * @return Query<int, TreasureHunt>
     */
    public function queryFindAllUserHunts(int $userId): Query
    {
        return $this->createQueryBuilder('h')
            ->leftJoin('h.createdBy', 't')->addSelect('t')
            ->leftJoin('t.teamates', 'u')->addSelect('u')
            ->leftJoin('h.riddles', 'r')->addSelect('r')
            ->leftJoin('h.reviews', 'rev')->addSelect('rev')
            ->leftJoin('rev.reviewer', 'rv')->addSelect('rv')
            ->andWhere('t.owner = :userId OR :userId MEMBER OF t.teamates')
            ->setParameter('userId', $userId)
            ->orderBy('h.title', 'ASC')
            ->getQuery()
        ;
    }

    /**
     * @return Query<int, TreasureHunt>
     */
    public function queryFindAll(): Query
    {
        return $this->createQueryBuilder('h')
            ->leftJoin('h.createdBy', 't')->addSelect('t')
            ->leftJoin('t.teamates', 'u')->addSelect('u')
            ->leftJoin('h.riddles', 'r')->addSelect('r')
            ->leftJoin('h.reviews', 'rev')->addSelect('rev')
            ->leftJoin('rev.reviewer', 'rv')->addSelect('rv')
            ->orderBy('h.title', 'ASC')
            ->getQuery()
        ;
    }

    //    /**
    //     * @return TreasureHunt[] Returns an array of TreasureHunt objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?TreasureHunt
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
