<?php

namespace App\Twig\Components;

use App\Entity\User;
use App\Repository\UserRepository;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class UserSearch
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $query = '';

    #[LiveProp(writable: true)]
    public int $page = 1;

    public function __construct(
        private UserRepository $userRepository,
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
     * @return PaginationInterface<int, User>
     */
    public function getUsers(): PaginationInterface
    {
        $queryBuilder = $this->userRepository->search($this->query);

        return $this->paginator->paginate(
            $queryBuilder,
            $this->page,
            10
        );
    }
}
