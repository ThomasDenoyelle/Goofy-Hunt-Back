<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Repository\ReviewRepository;
use App\State\ReviewCreateProcessor;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ReviewRepository::class)]
#[ORM\UniqueConstraint(
    name: 'uniq_review_reviewer_hunt',
    columns: ['reviewer_id', 'treasure_hunts_id'],
)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a review',
                description: 'Retrieves a review',
            ),
            normalizationContext: ['groups' => ['review_read']]
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves a collection of reviews',
                description: 'Retrieves a collection of reviews',
            ),
            normalizationContext: ['groups' => ['review_read']]
        ),
        new Post(
            openapi: new Operation(
                summary: 'Creates a new review',
                description: 'Creates a new review',
            ),
            normalizationContext: ['groups' => ['review_read']],
            denormalizationContext: ['groups' => ['review_create', 'review_update']],
            security: 'is_granted("ROLE_USER")',
            processor: ReviewCreateProcessor::class,
        ),
        new Patch(
            openapi: new Operation(
                summary: 'Updates a review',
                description: 'Partially updates an existing review',
            ),
            normalizationContext: ['groups' => ['review_read']],
            denormalizationContext: ['groups' => ['review_update']],
            security: 'is_granted("ROLE_USER") and object.getReviewer() == user',
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Deletes a review',
                description: 'Deletes a review',
            ),
            security: 'is_granted("ROLE_USER") and object.getReviewer() == user',
        ),
    ]
)]
#[UniqueEntity(
    fields: ['reviewer', 'treasureHunts'],
    message: 'Vous avez déjà laissé un avis pour cette chasse au trésor.',
    errorPath: 'treasureHunts',
)]
class Review
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['review_read', 'treasure_hunt_read'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Range(
        min: 1,
        max: 5,
    )]
    #[Groups(['review_read', 'review_create', 'review_update', 'treasure_hunt_read'])]
    private ?float $rating = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\NotBlank]
    #[Groups(['review_read', 'review_create', 'review_update', 'treasure_hunt_read'])]
    private ?string $comment = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['review_read', 'treasure_hunt_read'])]
    private ?\DateTime $reviewDate = null;

    #[ORM\ManyToOne(inversedBy: 'reviews')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['review_read', 'treasure_hunt_read'])]
    private ?User $reviewer = null;

    #[ORM\ManyToOne(inversedBy: 'reviews')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['review_read', 'review_create'])]
    private ?TreasureHunt $treasureHunts = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function setRating(float $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }

    public function getReviewDate(): ?\DateTime
    {
        return $this->reviewDate;
    }

    public function setReviewDate(?\DateTime $reviewDate): static
    {
        $this->reviewDate = $reviewDate;

        return $this;
    }

    public function getReviewer(): ?User
    {
        return $this->reviewer;
    }

    public function setReviewer(?User $reviewer): static
    {
        $this->reviewer = $reviewer;

        return $this;
    }

    public function getTreasureHunts(): ?TreasureHunt
    {
        return $this->treasureHunts;
    }

    public function setTreasureHunts(?TreasureHunt $treasureHunts): static
    {
        $this->treasureHunts = $treasureHunts;

        return $this;
    }

    #[ORM\PrePersist]
    public function setReviewDateValue(): void
    {
        $this->reviewDate = new \DateTime();
    }
}
