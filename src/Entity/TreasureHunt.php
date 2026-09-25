<?php

namespace App\Entity;

use App\Repository\TreasureHuntRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TreasureHuntRepository::class)]
class TreasureHunt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $title = null;

    #[ORM\Column(length: 300, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'treasureHunts')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Team $createdBy = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCreatedBy(): ?Team
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?Team $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }
}
