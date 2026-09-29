<?php

namespace App\Entity;

use App\Repository\TextFieldRiddleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TextFieldRiddleRepository::class)]
class TextFieldRiddle extends Riddle
{
    #[ORM\Column(length: 255)]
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
}
