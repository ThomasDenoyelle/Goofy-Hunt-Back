<?php

namespace App\Repository;

use App\Entity\Team;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function search(string $query = ''): QueryBuilder
    {
        $qb = $this->createQueryBuilder('u')
            ->orderBy('u.id', 'ASC');

        if (!empty(trim($query))) {
            $qb->andWhere('UPPER(u.firstname) LIKE UPPER(:query) OR UPPER(u.lastname) LIKE UPPER(:query)')
                ->setParameter('query', '%'.trim($query).'%');
        }

        return $qb;
    }

    /**
     * @return Query<int, User>
     */
    public function queryAllOrderedByDate(): Query
    {
        return $this->createQueryBuilder('u')
            ->leftJoin('u.teams', 't')
            ->addSelect('t')
            ->leftJoin('u.ownedTeams', 'ot')
            ->addSelect('ot')
            ->orderBy('u.createdAt', 'DESC')
            ->getQuery();
    }

    //    /**
    //     * @return User[] Returns an array of User objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('u.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?User
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    /**
     * @return User[]
     */
    public function findByIsMemberOfTeam(Team $team): array
    {
        return $this->createQueryBuilder('u')
            ->innerJoin('u.teams', 't')
            ->andWhere('t.id = :id')
            ->setParameter('id', $team->getId())
            ->getQuery()
            ->getResult();
    }

    /**
     * @return User[]
     */
    public function findByIsOwnerOfTeam(Team $team): array
    {
        return $this->createQueryBuilder('u')
            ->innerJoin('u.ownedTeams', 't')
            ->andWhere('t.id = :id')
            ->setParameter('id', $team->getId())
            ->getQuery()
            ->getResult();
    }

    /**
     * @return User[]
     */
    public function findByRequestedToJoinATeam(Team $team): array
    {
        return $this->createQueryBuilder('u')
            ->innerJoin('u.joinTeamRequests', 'jtr')
            ->andWhere('jtr.team = :id')
            ->setParameter('id', $team->getId())
            ->getQuery()
            ->getResult();
    }
}
