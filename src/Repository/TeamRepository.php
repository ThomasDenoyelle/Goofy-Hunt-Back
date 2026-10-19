<?php

namespace App\Repository;

use App\Entity\Team;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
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

    /**
     * @return Team[]
     */
    public function teamSearch(string $query): array
    {
        if (!$query) {
            return $this->findAll();
        }

        return $this->createQueryBuilder('t')
            ->andWhere('UPPER(t.name) LIKE UPPER(:name)')
            ->setParameter('name', '%'.$query.'%')
            ->orderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Team[]
     */
    public function userTeamSearch(string $query, User $user): array
    {
        // Teams where user is owner
        $ownedTeams = $this->createQueryBuilder('t')
            ->innerJoin('t.owner', 'u')
            ->andWhere('u.id = :id')
            ->andWhere('UPPER(t.name) LIKE UPPER(:name)')
            ->setParameter('name', '%'.$query.'%')
            ->setParameter('id', $user->getId())
            ->orderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();

        // Teams where user is member
        $teamsMemberOf = $this->createQueryBuilder('t')
            ->innerJoin('t.teamates', 'u')
            ->andWhere('u.id = :id')
            ->andWhere('UPPER(t.name) LIKE UPPER(:name)')
            ->setParameter('name', '%'.$query.'%')
            ->setParameter('id', $user->getId())
            ->orderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();

        return array_merge($ownedTeams, $teamsMemberOf);
    }
}
