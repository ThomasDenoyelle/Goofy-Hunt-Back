<?php

namespace App\Repository;

use App\Entity\Team;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Team>
 */
class TeamRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Team::class);
    }

    //    /**
    //     * @return Team[] Returns an array of Team objects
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

    //    public function findOneBySomeField($value): ?Team
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function teamSearch(string $query): QueryBuilder
    {
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.owner', 'o')
            ->addSelect('o')
            ->orderBy('t.id', 'ASC');

        if ('' !== trim($query)) {
            $qb->andWhere('UPPER(t.name) LIKE UPPER(:name)')
                ->setParameter('name', '%'.trim($query).'%');
        }

        return $qb;
    }

    public function userTeamSearch(string $query, User $user): QueryBuilder
    {
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.owner', 'o')
            ->addSelect('o')
            ->leftJoin('t.teamates', 'm')
            ->where('t.owner = :user OR m = :user')
            ->setParameter('user', $user)
            ->orderBy('t.id', 'ASC');

        if ('' !== trim($query)) {
            $qb->andWhere('UPPER(t.name) LIKE UPPER(:name)')
                ->setParameter('name', '%'.trim($query).'%');
        }

        return $qb;
    }
}
