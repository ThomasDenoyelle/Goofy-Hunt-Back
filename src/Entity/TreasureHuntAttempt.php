<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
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
use App\Repository\TreasureHuntAttemptRepository;
use App\State\FinishTreasureHuntAttemptProcessor;
use App\State\PauseTreasureHuntAttemptProcessor;
use App\State\ResumeTreasureHuntAttemptProcessor;
use App\State\TreasureHuntAttemptProcessor;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TreasureHuntAttemptRepository::class)]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a treasureHuntAttempt',
                description: 'Retrieves a treasureHuntAttempt',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_attempt_read']],
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves the list of treasureHuntAttempts',
                description: 'Retrieves a list of treasureHuntAttempts',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_attempt_read']],
            parameters: [
                'player.id' => new QueryParameter(
                    filter: new ExactFilter(),
                    property: 'player.id'
                ),
                'treasureHunt.id' => new QueryParameter(
                    filter: new ExactFilter(),
                    property: 'treasureHunt.id',
                ),
                'treasureHunt.title' => new QueryParameter(
                    filter: new PartialSearchFilter(),
                    property: 'treasureHunt.title',
                ),
                'status' => new QueryParameter(
                    filter: new ExactFilter(),
                    property: 'status',
                ),
                'sort' => new QueryParameter(
                    schema: ['type' => 'string', 'enum' => HuntSortFilter::VALUES],
                    filter: new HuntSortFilter(),
                ),
            ]
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Delete a treasureHuntAttempt',
                description: 'Delete a treasureHuntAttempt',
            ),
            security: "is_granted('ROLE_ADMIN')",
        ),
        new Post(
            normalizationContext: ['groups' => ['treasure_hunt_attempt_read']],
            denormalizationContext: ['groups' => ['treasure_hunt_attempt_write']],
            security: "is_granted('ROLE_USER')",
            processor: TreasureHuntAttemptProcessor::class,
        ),
        new Patch(
            openapi: new Operation(
                summary: 'Reset the status of the attempt when the user finish',
                description: 'Reset the status of the attempt when the user finish',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_attempt_read']],
            denormalizationContext: ['groups' => ['treasure_hunt_attempt_finish']],
            security: "is_granted('ROLE_USER') and object.getPlayer() == user",
            processor: FinishTreasureHuntAttemptProcessor::class,
        ),
        new Patch(
            uriTemplate: '/treasure_hunt_attempts/{id}/pause',
            openapi: new Operation(
                summary: 'Pause the attempt',
                description: 'Pause the attempt',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_attempt_read']],
            denormalizationContext: ['groups' => ['treasure_hunt_attempt_pause']],
            security: "is_granted('ROLE_USER') and object.getPlayer() == user",
            processor: PauseTreasureHuntAttemptProcessor::class,
        ),
        new Patch(
            uriTemplate: '/treasure_hunt_attempts/{id}/resume',
            openapi: new Operation(
                summary: 'Resume the attempt',
                description: 'Resume the attempt',
            ),
            normalizationContext: ['groups' => ['treasure_hunt_attempt_read']],
            security: "is_granted('ROLE_USER') and object.getPlayer() == user",
            processor: ResumeTreasureHuntAttemptProcessor::class,
        ),
    ]
)]
class TreasureHuntAttempt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read', 'group_read'])]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read', 'group_read', 'treasure_hunt_attempt_finish', 'treasure_hunt_attempt_pause'])]
    private ?float $totalTime = null;

    #[ORM\Column]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read', 'group_read'])]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read', 'group_read'])]
    private ?\DateTimeImmutable $completedAt = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(
        choices: [
            'IN_PROGRESS',
            'PAUSED',
            'COMPLETED',
        ]
    )]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read', 'group_read'])]
    private ?string $status = null;

    #[ORM\ManyToOne(inversedBy: 'treasureHuntAttempts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['treasure_hunt_read', 'treasure_hunt_attempt_read', 'group_read'])]
    private ?User $player = null;

    /**
     * @var Collection<int, RiddleAttempt>
     */
    #[ORM\OneToMany(targetEntity: RiddleAttempt::class, mappedBy: 'treasureHuntAttempt', orphanRemoval: true)]
    #[Groups(['treasure_hunt_attempt_read'])]
    private Collection $riddleAttempts;

    #[ORM\ManyToOne(inversedBy: 'treasureHuntAttempts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['treasure_hunt_attempt_read', 'treasure_hunt_attempt_write', 'group_read'])]
    private ?TreasureHunt $treasureHunt = null;

    #[ORM\ManyToOne(inversedBy: 'treasureHuntAttempts')]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    #[Groups(['treasure_hunt_attempt_read', 'treasure_hunt_attempt_write'])]
    private ?PlayerGroup $playerGroup = null;

    public function __construct()
    {
        $this->riddleAttempts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotalTime(): ?float
    {
        return $this->totalTime;
    }

    public function setTotalTime(?float $totalTime): static
    {
        $this->totalTime = $totalTime;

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

    public function getCompletedAt(): ?\DateTimeImmutable
    {
        return $this->completedAt;
    }

    public function setCompletedAt(?\DateTimeImmutable $completedAt): static
    {
        $this->completedAt = $completedAt;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getPlayer(): ?User
    {
        return $this->player;
    }

    public function setPlayer(?User $player): static
    {
        $this->player = $player;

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
            $riddleAttempt->setTreasureHuntAttempt($this);
        }

        return $this;
    }

    public function removeRiddleAttempt(RiddleAttempt $riddleAttempt): static
    {
        if ($this->riddleAttempts->removeElement($riddleAttempt)) {
            // set the owning side to null (unless already changed)
            if ($riddleAttempt->getTreasureHuntAttempt() === $this) {
                $riddleAttempt->setTreasureHuntAttempt(null);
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

    public function __toString(): string
    {
        return $this->treasureHunt;
    }

    public function getPlayerGroup(): ?PlayerGroup
    {
        return $this->playerGroup;
    }

    public function setPlayerGroup(?PlayerGroup $playerGroup): static
    {
        $this->playerGroup = $playerGroup;

        return $this;
    }
}
