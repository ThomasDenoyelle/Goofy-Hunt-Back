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

    /** @var PaginationInterface<int, User>|null */
    private ?PaginationInterface $users = null;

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
        $this->users = null;
    }

    #[LiveAction]
    public function changePage(#[LiveArg] int $page): void
    {
        $this->page = $page;
        $this->users = null;
    }

    /**
     * @return PaginationInterface<int, User>
     */
    public function getUsers(): PaginationInterface
    {
        if (null === $this->users) {
            $queryBuilder = $this->userRepository->search($this->query);

            $this->users = $this->paginator->paginate(
                $queryBuilder,
                $this->page,
                10
            );
        }

        return $this->users;
    }
}
