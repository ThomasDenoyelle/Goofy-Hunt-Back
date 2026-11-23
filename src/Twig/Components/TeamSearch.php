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

    /** @var PaginationInterface<int, Team>|null */
    private ?PaginationInterface $teams = null;

    /** @var PaginationInterface<int, Team>|null */
    private ?PaginationInterface $userTeams = null;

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
        $this->teams = null;
        $this->userTeams = null;
    }

    #[LiveAction]
    public function changePage(#[LiveArg] int $page): void
    {
        $this->page = $page;
        $this->teams = null;
        $this->userTeams = null;
    }

    /**
     * @return PaginationInterface<int, Team>
     */
    public function getTeams(): PaginationInterface
    {
        if (null === $this->teams) {
            $qb = $this->teamRepository->teamSearch($this->query);

            $this->teams = $this->paginator->paginate(
                $qb,
                $this->page,
                10
            );
        }

        return $this->teams;
    }

    /**
     * @return PaginationInterface<int, Team>
     */
    public function getUserTeams(User $user): PaginationInterface
    {
        if (null === $this->userTeams) {
            $qb = $this->teamRepository->userTeamSearch($this->query, $user);

            $this->userTeams = $this->paginator->paginate(
                $qb,
                $this->page,
                10
            );
        }

        return $this->userTeams;
    }
}
