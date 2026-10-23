<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\OpenApi\Model\Operation;
use App\Repository\TeamRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TeamRepository::class)]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a team',
                description: 'Retrieves a team',
            ),
            normalizationContext: ['groups' => ['team_read']]
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves the list of team',
                description: 'Retrieves the list of team',
            ),
            normalizationContext: ['groups' => ['team_read']]
        ),
        new Patch(
            openapi: new Operation(
                summary: 'Modify a team',
                description: 'Modify a team',
            ),
            normalizationContext: ['groups' => ['team_read']],
            denormalizationContext: ['groups' => ['team_write']],
            security: 'is_granted("ROLE_USER") and object.getOwner() == user',
            securityMessage: 'Seul le propriétaire de l\'équipe peut la modifier.',
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Delete a team',
                description: 'Delete a team',
            ),
            security: 'is_granted("ROLE_USER") and object.getOwner() == user',
            securityMessage: 'Seul le propriétaire de l\'équipe peut la supprimer.',
        ),
    ]
)]
class Team
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['team_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Groups(['team_read', 'team_write', 'treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    private ?string $name = null;

    #[ORM\ManyToOne(inversedBy: 'ownedTeams')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['team_read', 'team_write', 'treasure_hunt_read'])]
    private ?User $owner = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'teams')]
    #[Groups(['team_read', 'team_write'])]
    private Collection $teamates;

    /**
     * @var Collection<int, TreasureHunt>
     */
    #[ORM\OneToMany(targetEntity: TreasureHunt::class, mappedBy: 'createdBy', orphanRemoval: true)]
    #[Groups(['team_read'])]
    private Collection $treasureHunts;

    /**
     * @var Collection<int, JoinTeamRequest>
     */
    #[ORM\OneToMany(targetEntity: JoinTeamRequest::class, mappedBy: 'team', orphanRemoval: true)]
    private Collection $joinTeamRequests;

    public function __construct()
    {
        $this->teamates = new ArrayCollection();
        $this->treasureHunts = new ArrayCollection();
        $this->joinTeamRequests = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getTeamates(): Collection
    {
        return $this->teamates;
    }

    public function addTeamate(User $teamate): static
    {
        if (!$this->teamates->contains($teamate)) {
            $this->teamates->add($teamate);
        }

        return $this;
    }

    public function removeTeamate(User $teamate): static
    {
        $this->teamates->removeElement($teamate);

        return $this;
    }

    /**
     * @return Collection<int, TreasureHunt>
     */
    public function getTreasureHunts(): Collection
    {
        return $this->treasureHunts;
    }

    public function addTreasureHunt(TreasureHunt $treasureHunt): static
    {
        if (!$this->treasureHunts->contains($treasureHunt)) {
            $this->treasureHunts->add($treasureHunt);
            $treasureHunt->setCreatedBy($this);
        }

        return $this;
    }

    public function removeTreasureHunt(TreasureHunt $treasureHunt): static
    {
        if ($this->treasureHunts->removeElement($treasureHunt)) {
            // set the owning side to null (unless already changed)
            if ($treasureHunt->getCreatedBy() === $this) {
                $treasureHunt->setCreatedBy(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->name;
    }

    /**
     * @return Collection<int, JoinTeamRequest>
     */
    public function getJoinTeamRequests(): Collection
    {
        return $this->joinTeamRequests;
    }

    public function addJoinTeamRequest(JoinTeamRequest $joinTeamRequest): static
    {
        if (!$this->joinTeamRequests->contains($joinTeamRequest)) {
            $this->joinTeamRequests->add($joinTeamRequest);
            $joinTeamRequest->setTeam($this);
        }

        return $this;
    }

    public function removeJoinTeamRequest(JoinTeamRequest $joinTeamRequest): static
    {
        if ($this->joinTeamRequests->removeElement($joinTeamRequest)) {
            // set the owning side to null (unless already changed)
            if ($joinTeamRequest->getTeam() === $this) {
                $joinTeamRequest->setTeam(null);
            }
        }

        return $this;
    }
}
