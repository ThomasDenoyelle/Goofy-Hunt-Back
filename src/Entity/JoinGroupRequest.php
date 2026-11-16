<?php

namespace App\Entity;

use App\Repository\JoinGroupRequestRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JoinGroupRequestRepository::class)]
class JoinGroupRequest
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'joinGroupRequests')]
    #[ORM\JoinColumn(nullable: false)]
    private User $member;

    #[ORM\ManyToOne(inversedBy: 'joinGroupRequests')]
    #[ORM\JoinColumn(nullable: false)]
    private PlayerGroup $playerGroup;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMember(): ?User
    {
        return $this->member;
    }

    public function setMember(?User $member): static
    {
        $this->member = $member;

        return $this;
    }

    public function getPlayerGroup(): ?PlayerGroup
    {
        return $this->playerGroup;
    }

    public function setPlayerGroup(?PlayerGroup $playerGroup): static
    {
        $this->playerGroup = $playerGroup;

        return $this;
    }
}
