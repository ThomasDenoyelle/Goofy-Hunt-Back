<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Operation;
use App\Filter\HuntSortFilter;
use App\Repository\TreasureHuntRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TreasureHuntRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a treasureHunt',
                description: 'Retrieves a treasureHunt',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_read']],
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves the list of treasureHunts',
                description: 'Retrieves the list of treasureHunts',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_read']],
            parameters: [
                'title' => new QueryParameter(
                    filter: new PartialSearchFilter(),
                    property: 'title',
                ),
                'sort' => new QueryParameter(
                    schema: ['type' => 'string', 'enum' => HuntSortFilter::VALUES],
                    filter: new HuntSortFilter(),
                ),
            ]
        ),
        new Post(
            openapi: new Operation(
                summary: 'Create a treasureHunt',
                description: 'Create a treasureHunt',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_read']],
            denormalizationContext: ['groups' => ['treasure_hunt_write', 'treasure_hunt_create']],
        ),
        new Patch(
            openapi: new Operation(
                summary: 'Modify a treasureHunt',
                description: 'Modify a treasureHunt',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_read']],
            denormalizationContext: ['groups' => ['treasure_hunt_write']],
            security: "is_granted('ROLE_USER') and object.getCreatedBy().getOwner() == user",
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Delete a treasureHunt',
                description: 'Delete a treasureHunt',
            ),
            security: "is_granted('ROLE_USER') and object.getCreatedBy().getOwner() == user",
        ),
    ]
)]
class TreasureHunt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['treasure_hunt_read', 'review_read', 'riddle_read', 'treasure_hunt_attempt_read', 'group_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_write', 'review_read', 'riddle_read', 'treasure_hunt_attempt_read', 'group_read'])]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_write', 'treasure_hunt_create', 'treasure_hunt_attempt_read'])]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'treasureHunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    private ?Team $createdBy = null;

    #[ORM\Column]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, Review>
     */
    #[ORM\OneToMany(targetEntity: Review::class, mappedBy: 'treasureHunts', orphanRemoval: true)]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    private Collection $reviews;

    /**
     * @var Collection<int, TreasureHuntAttempt>
     */
    #[ORM\OneToMany(targetEntity: TreasureHuntAttempt::class, mappedBy: 'treasureHunt', orphanRemoval: true)]
    #[Groups(['treasure_hunt_read'])]
    private Collection $treasureHuntAttempts;

    /**
     * @var Collection<int, Riddle>
     */
    #[ORM\OneToMany(targetEntity: Riddle::class, mappedBy: 'treasureHunt', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['orderNum' => 'ASC'])]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    private Collection $riddles;

    public function __construct()
    {
        $this->reviews = new ArrayCollection();
        $this->treasureHuntAttempts = new ArrayCollection();
        $this->riddles = new ArrayCollection();
    }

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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt ??= new \DateTimeImmutable();
    }

    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    public function getAverageRating(): ?float
    {
        if ($this->reviews->isEmpty()) {
            return null;
        }

        $total = 0.0;
        foreach ($this->reviews as $review) {
            $total += (float) $review->getRating();
        }

        return round($total / $this->reviews->count(), 1);
    }

    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    public function getAttemptCount(): int
    {
        return $this->treasureHuntAttempts->count();
    }

    /**
     * @return Collection<int, Review>
     */
    public function getReviews(): Collection
    {
        return $this->reviews;
    }

    public function addReview(Review $review): static
    {
        if (!$this->reviews->contains($review)) {
            $this->reviews->add($review);
            $review->setTreasureHunts($this);
        }

        return $this;
    }

    public function removeReview(Review $review): static
    {
        if ($this->reviews->removeElement($review)) {
            // set the owning side to null (unless already changed)
            if ($review->getTreasureHunts() === $this) {
                $review->setTreasureHunts(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, TreasureHuntAttempt>
     */
    public function getTreasureHuntAttempts(): Collection
    {
        return $this->treasureHuntAttempts;
    }

    public function addTreasureHuntAttempt(TreasureHuntAttempt $treasureHuntAttempt): static
    {
        if (!$this->treasureHuntAttempts->contains($treasureHuntAttempt)) {
            $this->treasureHuntAttempts->add($treasureHuntAttempt);
            $treasureHuntAttempt->setTreasureHunt($this);
        }

        return $this;
    }

    public function removeTreasureHuntAttempt(TreasureHuntAttempt $treasureHuntAttempt): static
    {
        if ($this->treasureHuntAttempts->removeElement($treasureHuntAttempt)) {
            // set the owning side to null (unless already changed)
            if ($treasureHuntAttempt->getTreasureHunt() === $this) {
                $treasureHuntAttempt->setTreasureHunt(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Riddle>
     */
    public function getRiddles(): Collection
    {
        return $this->riddles;
    }

    public function addRiddle(Riddle $riddle): static
    {
        if (!$this->riddles->contains($riddle)) {
            $this->riddles->add($riddle);
            $riddle->setTreasureHunt($this);
        }

        return $this;
    }

    public function removeRiddle(Riddle $riddle): static
    {
        if ($this->riddles->removeElement($riddle)) {
            // set the owning side to null (unless already changed)
            if ($riddle->getTreasureHunt() === $this) {
                $riddle->setTreasureHunt(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->title;
    }
}
