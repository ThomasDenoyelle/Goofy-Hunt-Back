<?php

namespace App\Twig\Components;

use App\Entity\Team;
use App\Entity\User;
use App\Repository\TeamRepository;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class TeamSearch
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $query = '';

    #[LiveProp(writable: true)]
    public int $page = 1;

    public function __construct(
        private TeamRepository $teamRepository,
        private PaginatorInterface $paginator,
    ) {
    }

    public function updatedQuery(): void
    {
        $this->page = 1;
    }

    #[LiveAction]
    public function changePage(#[LiveArg] int $page): void
    {
        $this->page = $page;
    }

    /**
     * @return PaginationInterface<int, Team>
     */
    public function getTeams(): PaginationInterface
    {
        $teams = $this->teamRepository->search($this->query);

        return $this->paginator->paginate(
            $teams,
            $this->page,
            10
        );
    }

    /**
     * @return PaginationInterface<int, Team>
     */
    public function getUserTeams(User $user): PaginationInterface
    {
        $teams = array_merge(
            $this->teamRepository->findByUserOwnerOf($user),
            $this->teamRepository->findByUserMemberOf($user)
        );

        return $this->paginator->paginate(
            $teams,
            $this->page,
            10
        );
    }
}
