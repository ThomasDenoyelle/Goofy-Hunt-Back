<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Repository\RiddleRepository;
use App\State\RiddleCreateProcessor;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[ORM\Entity(repositoryClass: RiddleRepository::class)]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorMap(['qrCode' => QrCodeRiddle::class, 'textField' => TextFieldRiddle::class, 'multipleChoice' => MultipleChoiceRiddle::class])]
#[Vich\Uploadable]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a riddle',
                description: 'Retrieves a riddle',
            ),
            normalizationContext: ['groups' => ['riddle_read']]
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves a collection of riddles',
                description: 'Retrieves a collection of riddles',
            ),
            normalizationContext: ['groups' => ['riddle_read']]
        ),
        new Post(
            openapi: new Operation(
                summary: 'Creates a new riddle',
                description: 'Creates a new riddle',
            ),
            normalizationContext: ['groups' => ['riddle_read']],
            denormalizationContext: ['groups' => ['riddle_create', 'riddle_update']],
            security: 'is_granted("ROLE_USER")',
            processor: RiddleCreateProcessor::class,
        ),
        new Patch(
            openapi: new Operation(
                summary: 'Updates a riddle',
                description: 'Partially updates an existing riddle',
            ),
            normalizationContext: ['groups' => ['riddle_read']],
            denormalizationContext: ['groups' => ['riddle_update']],
            security: 'is_granted("ROLE_USER") and object.getTreasureHunt()?.getCreatedBy()?.getOwner() == user',
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Deletes a riddle',
                description: 'Deletes a riddle',
            ),
            security: 'is_granted("ROLE_USER") and object.getTreasureHunt()?.getCreatedBy()?.getOwner() == user',
        ),
    ]
)]
abstract class Riddle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['treasure_hunt_read', 'riddle_attempt_read', 'riddle_read', 'treasure_hunt_attempt_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['treasure_hunt_read', 'riddle_read', 'riddle_create', 'riddle_update', 'riddle_attempt_read'])]
    private ?string $question = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update', 'treasure_hunt_read'])]
    private ?float $penalityValue = null;

    #[ORM\Column]
    #[Assert\Positive]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update'])]
    private ?int $orderNum = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update', 'treasure_hunt_read'])]
    private ?string $address = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update', 'treasure_hunt_read'])]
    private ?string $city = null;

    #[ORM\Column(length: 5)]
    #[Assert\NotBlank]
    #[Assert\Regex(
        pattern: '/^\d{5}$/',
        message: 'Format de code postal invalide !'
    )]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update', 'treasure_hunt_read'])]
    private ?string $postalCode = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['riddle_read', 'riddle_create', 'riddle_update', 'treasure_hunt_read'])]
    private ?string $placeDescription = null;

    /**
     * @var Collection<int, RiddleAttempt>
     */
    #[ORM\OneToMany(targetEntity: RiddleAttempt::class, mappedBy: 'riddle', orphanRemoval: true)]
    private Collection $riddleAttempts;

    #[ORM\ManyToOne(inversedBy: 'riddles')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['riddle_read', 'riddle_create'])]
    private ?TreasureHunt $treasureHunt = null;

    #[Vich\UploadableField(mapping: 'riddle_photo', fileNameProperty: 'placePhotoName')]
    #[Assert\Image(
        maxSize: '2M',
        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
        maxSizeMessage: 'Votre image est trop lourde ({{ size }} {{ suffix }}). La taille maximum autorisée est de {{ limit }} {{ suffix }}.',
        mimeTypesMessage: 'Veuillez uploader une image valide (JPEG, PNG, WEBP).'
    )]
    #[Groups(['riddle_update', 'riddle_create'])]
    private ?File $placePhotoFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['riddle_read', 'treasure_hunt_read'])]
    private ?string $placePhotoName = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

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

    #[Groups(['riddle_read', 'treasure_hunt_read'])]
    abstract public function getType(): string;

    public function getPlacePhotoName(): ?string
    {
        return $this->placePhotoName;
    }

    public function setPlacePhotoName(?string $placePhotoName): static
    {
        $this->placePhotoName = $placePhotoName;

        return $this;
    }

    public function getPlacePhotoFile(): ?File
    {
        return $this->placePhotoFile;
    }

    public function setPlacePhotoFile(?File $placePhotoFile): void
    {
        $this->placePhotoFile = $placePhotoFile;
        if (null !== $placePhotoFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}
