<?php

namespace App\Entity;

use App\Repository\QrCodeRiddleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: QrCodeRiddleRepository::class)]
class QrCodeRiddle extends Riddle
{
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $qrCodeValue = null;

    public function getQrCodeValue(): ?string
    {
        return $this->qrCodeValue;
    }

    public function setQrCodeValue(string $qrCodeValue): static
    {
        $this->qrCodeValue = $qrCodeValue;

        return $this;
    }

    public function __toString(): string
    {
        return $this->getQuestion();
    }
}
