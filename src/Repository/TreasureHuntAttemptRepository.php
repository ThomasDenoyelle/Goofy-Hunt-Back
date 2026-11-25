<?php

namespace App\Repository;

use App\Entity\TreasureHunt;
use App\Entity\TreasureHuntAttempt;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TreasureHuntAttempt>
 */
class TreasureHuntAttemptRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TreasureHuntAttempt::class);
    }

    /**
     * @param TreasureHunt[] $treasureHunts
     *
     * @return TreasureHuntAttempt[]
     */
    public function findCompletedAttemptsForHunts(array $treasureHunts): array
    {
        $huntIds = [];
        foreach ($treasureHunts as $hunt) {
            $huntIds[] = $hunt->getId();
        }

        if ([] === $huntIds) {
            return [];
        }

        return $this->createQueryBuilder('attempt')
            ->addSelect('player', 'hunt')
            ->join('attempt.player', 'player')
            ->join('attempt.treasureHunt', 'hunt')
            ->andWhere('hunt.id IN (:huntIds)')
            ->andWhere('attempt.status = :status')
            ->andWhere('attempt.totalTime IS NOT NULL')
            ->setParameter('huntIds', $huntIds)
            ->setParameter('status', 'COMPLETED')
            ->orderBy('attempt.totalTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function hasCompletedAttempt(User $player, TreasureHunt $treasureHunt): bool
    {
        return null !== $this->createQueryBuilder('attempt')
            ->select('attempt.id')
            ->andWhere('attempt.player = :player')
            ->andWhere('attempt.treasureHunt = :treasureHunt')
            ->andWhere('attempt.status = :status')
            ->setParameter('player', $player)
            ->setParameter('treasureHunt', $treasureHunt)
            ->setParameter('status', 'COMPLETED')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
