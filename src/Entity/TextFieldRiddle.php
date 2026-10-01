<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\TextFieldRiddleRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TextFieldRiddleRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['riddle_read']]
)]
class TextFieldRiddle extends Riddle
{
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['riddle_create', 'riddle_update'])]
    private ?string $answer = null;

    public function getAnswer(): ?string
    {
        return $this->answer;
    }

    public function setAnswer(string $answer): static
    {
        $this->answer = $answer;

        return $this;
    }

    public function __toString(): string
    {
        return $this->getQuestion();
    }

    #[Groups(['riddle_read', 'treasure_hunt_read'])]
    public function getType(): string
    {
        return 'textField';
    }
}
