<?php

namespace App\Entity;

use App\Repository\RiddleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RiddleRepository::class)]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorMap(['qrCode' => QrCodeRiddle::class, 'textField' => TextFieldRiddle::class, 'multipleChoice' => MultipleChoiceRiddle::class])]
class Riddle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['treasure_hunt_read', 'riddle_attempt_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['treasure_hunt_read', 'riddle_attempt_read'])]
    private ?string $question = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private ?float $penalityValue = null;

    #[ORM\Column]
    #[Assert\Positive]
    private ?int $orderNum = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $address = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $city = null;

    #[ORM\Column(length: 5)]
    #[Assert\NotBlank]
    #[Assert\Regex(pattern: '/^\d{5}$/',
        message: 'Format de code postal invalide !')]
    private ?string $postalCode = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $placeDescription = null;

    /**
     * @var Collection<int, RiddleAttempt>
     */
    #[ORM\OneToMany(targetEntity: RiddleAttempt::class, mappedBy: 'riddle', orphanRemoval: true)]
    private Collection $riddleAttempts;

    #[ORM\ManyToOne(inversedBy: 'riddles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TreasureHunt $treasureHunt = null;

    public function __construct()
    {
        $this->riddleAttempts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(string $question): static
    {
        $this->question = $question;

        return $this;
    }

    public function getPenalityValue(): ?float
    {
        return $this->penalityValue;
    }

    public function setPenalityValue(float $penalityValue): static
    {
        $this->penalityValue = $penalityValue;

        return $this;
    }

    public function getOrderNum(): ?int
    {
        return $this->orderNum;
    }

    public function setOrderNum(int $orderNum): static
    {
        $this->orderNum = $orderNum;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getPlaceDescription(): ?string
    {
        return $this->placeDescription;
    }

    public function setPlaceDescription(?string $placeDescription): static
    {
        $this->placeDescription = $placeDescription;

        return $this;
    }

    /**
     * @return Collection<int, RiddleAttempt>
     */
    public function getRiddleAttempts(): Collection
    {
        return $this->riddleAttempts;
    }

    public function addRiddleAttempt(RiddleAttempt $riddleAttempt): static
    {
        if (!$this->riddleAttempts->contains($riddleAttempt)) {
            $this->riddleAttempts->add($riddleAttempt);
            $riddleAttempt->setRiddle($this);
        }

        return $this;
    }

    public function removeRiddleAttempt(RiddleAttempt $riddleAttempt): static
    {
        if ($this->riddleAttempts->removeElement($riddleAttempt)) {
            // set the owning side to null (unless already changed)
            if ($riddleAttempt->getRiddle() === $this) {
                $riddleAttempt->setRiddle(null);
            }
        }

        return $this;
    }

    public function getTreasureHunt(): ?TreasureHunt
    {
        return $this->treasureHunt;
    }

    public function setTreasureHunt(?TreasureHunt $treasureHunt): static
    {
        $this->treasureHunt = $treasureHunt;

        return $this;
    }
}
