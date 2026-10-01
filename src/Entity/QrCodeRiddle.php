<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\QrCodeRiddleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: QrCodeRiddleRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['riddle_read']]
)]
class QrCodeRiddle extends Riddle
{
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Groups(['riddle_create', 'riddle_update'])]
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

    #[Groups(['riddle_read', 'treasure_hunt_read'])]
    public function getType(): string
    {
        return 'qrCode';
    }
}
