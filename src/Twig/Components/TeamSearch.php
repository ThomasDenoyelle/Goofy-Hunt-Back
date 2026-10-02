<?php

namespace App\Twig\Components;

use App\Entity\Team;
use App\Entity\User;
use App\Repository\TeamRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class TeamSearch
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $query = '';

    public function __construct(private TeamRepository $teamRepository)
    {
    }

    /**
     * @return Team[]
     */
    public function getTeams(): array
    {
        return $this->teamRepository->search($this->query);
    }

    /**
     * @return Team[]|null
     */
    public function getUserTeams(User $user): ?array
    {
        return array_merge(
            $this->teamRepository->findByUserOwnerOf($user),
            $this->teamRepository->findByUserMemberOf($user)
        );
    }
}
