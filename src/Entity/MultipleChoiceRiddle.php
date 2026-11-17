<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\MultipleChoiceRiddleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: MultipleChoiceRiddleRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['riddle_read']]
)]
class MultipleChoiceRiddle extends Riddle
{
    /**
     * @var Collection<int, Choice>
     */
    #[ORM\OneToMany(targetEntity: Choice::class, mappedBy: 'riddle', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update', 'treasure_hunt_read'])]
    private Collection $choices;

    public function __construct()
    {
        parent::__construct();
        $this->choices = new ArrayCollection();
    }

    /**
     * @return Collection<int, Choice>
     */
    public function getChoices(): Collection
    {
        return $this->choices;
    }

    public function addChoice(Choice $choice): static
    {
        if (!$this->choices->contains($choice)) {
            $this->choices->add($choice);
            $choice->setRiddle($this);
        }

        return $this;
    }

    public function removeChoice(Choice $choice): static
    {
        if ($this->choices->removeElement($choice)) {
            // set the owning side to null (unless already changed)
            if ($choice->getRiddle() === $this) {
                $choice->setRiddle(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->getQuestion();
    }

    #[Groups(['riddle_read', 'treasure_hunt_read'])]
    public function getType(): string
    {
        return 'multipleChoice';
    }
}
