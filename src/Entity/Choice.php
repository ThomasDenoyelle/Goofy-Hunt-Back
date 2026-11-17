<?php

namespace App\Entity;

use App\Repository\ChoiceRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ChoiceRepository::class)]
class Choice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['riddle_read', 'treasure_hunt_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update', 'treasure_hunt_read'])]
    private ?string $label = null;

    #[ORM\Column]
    private ?bool $isTrue = null;

    #[ORM\ManyToOne(inversedBy: 'choices')]
    #[ORM\JoinColumn(nullable: false)]
    private ?MultipleChoiceRiddle $riddle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function isTrue(): ?bool
    {
        return $this->isTrue;
    }

    public function setIsTrue(bool $isTrue): static
    {
        $this->isTrue = $isTrue;

        return $this;
    }

    public function getRiddle(): ?MultipleChoiceRiddle
    {
        return $this->riddle;
    }

    public function setRiddle(?MultipleChoiceRiddle $riddle): static
    {
        $this->riddle = $riddle;

        return $this;
    }

    public function __toString(): string
    {
        return $this->label;
    }
}
