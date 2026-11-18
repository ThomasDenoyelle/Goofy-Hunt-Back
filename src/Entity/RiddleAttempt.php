<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Repository\RiddleAttemptRepository;
use App\State\RiddleAttemptProcessor;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: RiddleAttemptRepository::class)]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a riddleAttempt',
                description: 'Retrieves a riddleAttempt',
            ),
            normalizationContext: ['groups' => ['riddle_attempt_read']],
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves the list of riddleAttempts',
                description: 'Retrieves the list riddleAttempts',
            ),
            normalizationContext: ['groups' => ['riddle_attempt_read']],
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Delete a riddleAttempt',
                description: 'Delete a riddleAttempt',
            ),
            security: "is_granted('ROLE_ADMIN')",
        ),
        new Post(
            openapi: new Operation(
                summary: 'Create a riddleAttempt',
                description: 'Create a riddleAttempt',
            ),
            normalizationContext: ['groups' => ['riddle_attempt_read']],
            denormalizationContext: ['groups' => ['riddle_attempt_create']],
            security: "is_granted('ROLE_USER')",
            processor: RiddleAttemptProcessor::class,
        ),
    ]
)]
class RiddleAttempt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['treasure_hunt_attempt_read', 'riddle_attempt_read'])]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['treasure_hunt_attempt_read', 'riddle_attempt_create', 'riddle_attempt_read'])]
    private ?float $solvingTime = null;

    #[ORM\Column]
    #[Groups(['treasure_hunt_attempt_read', 'riddle_attempt_read'])]
    private ?bool $isValid = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['riddle_attempt_read', 'riddle_attempt_create'])]
    private ?string $answer = null;

    #[ORM\Column]
    #[Groups(['treasure_hunt_attempt_read', 'riddle_attempt_read'])]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['treasure_hunt_attempt_read', 'riddle_attempt_read'])]
    private ?\DateTimeImmutable $finishedAt = null;

    #[ORM\ManyToOne(inversedBy: 'riddleAttempts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['riddle_attempt_create'])]
    private ?TreasureHuntAttempt $treasureHuntAttempt = null;

    #[ORM\ManyToOne(inversedBy: 'riddleAttempts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['riddle_attempt_read', 'riddle_attempt_create', 'treasure_hunt_attempt_read'])]
    private ?Riddle $riddle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSolvingTime(): ?float
    {
        return $this->solvingTime;
    }

    public function setSolvingTime(?float $solvingTime): static
    {
        $this->solvingTime = $solvingTime;

        return $this;
    }

    public function isValid(): ?bool
    {
        return $this->isValid;
    }

    public function getIsValid(): ?bool
    {
        return $this->isValid;
    }

    public function setIsValid(bool $isValid): static
    {
        $this->isValid = $isValid;

        return $this;
    }

    public function getAnswer(): ?string
    {
        return $this->answer;
    }

    public function setAnswer(?string $answer): static
    {
        $this->answer = $answer;

        return $this;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(\DateTimeImmutable $startedAt): static
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getFinishedAt(): ?\DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function setFinishedAt(?\DateTimeImmutable $finishedAt): static
    {
        $this->finishedAt = $finishedAt;

        return $this;
    }

    public function getTreasureHuntAttempt(): ?TreasureHuntAttempt
    {
        return $this->treasureHuntAttempt;
    }

    public function setTreasureHuntAttempt(?TreasureHuntAttempt $treasureHuntAttempt): static
    {
        $this->treasureHuntAttempt = $treasureHuntAttempt;

        return $this;
    }

    public function getRiddle(): ?Riddle
    {
        return $this->riddle;
    }

    public function setRiddle(?Riddle $riddle): static
    {
        $this->riddle = $riddle;

        return $this;
    }
}
