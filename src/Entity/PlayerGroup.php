<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Repository\PlayerGroupRepository;
use App\State\PlayerGroupCreateProcessor;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PlayerGroupRepository::class)]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a group',
                description: 'Retrieves a group',
            ),
            normalizationContext: ['groups' => ['group_read']]
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves the list of groups',
                description: 'Retrieves the list of groups',
            ),
            normalizationContext: ['groups' => ['group_read']]
        ),
        new Patch(
            openapi: new Operation(
                summary: 'Modify a group',
                description: 'Modify a group',
            ),
            normalizationContext: ['groups' => ['group_read']],
            denormalizationContext: ['groups' => ['group_write']],
            security: 'is_granted("ROLE_USER") and object.getOwner() == user',
            securityMessage: 'Seul le propriétaire du groupe peut la modifier.',
        ),
        new Post(
            openapi: new Operation(
                summary: 'Creates a group',
                description: 'Creates a new player group.',
            ),
            normalizationContext: ['groups' => ['group_read']],
            denormalizationContext: ['groups' => ['group_write']],
            security: 'is_granted("ROLE_USER")',
            securityMessage: 'Seul une personne connectée peut créer un groupe.',
            processor: PlayerGroupCreateProcessor::class,
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Delete a group',
                description: 'Delete a group',
            ),
            security: 'is_granted("ROLE_USER") and object.getOwner() == user',
            securityMessage: 'Seul le propriétaire du groupe peut le supprimer.',
        ),
    ]
)]
class PlayerGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['group_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['group_read', 'group_write', 'treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    private string $groupName;

    #[ORM\Column(length: 15)]
    #[Groups(['group_read', 'group_write'])]
    private string $groupCode;

    #[ORM\ManyToOne(inversedBy: 'playerOwnedGroups')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['group_read', 'group_write', 'treasure_hunt_read'])]
    private ?User $owner = null;

    /**
     * @var Collection<int, JoinGroupRequest>
     */
    #[ORM\OneToMany(targetEntity: JoinGroupRequest::class, mappedBy: 'playerGroup', orphanRemoval: true)]
    private Collection $joinGroupRequests;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'playerGroups')]
    #[Groups(['group_read', 'group_write'])]
    private Collection $players;

    /**
     * @var Collection<int, TreasureHuntAttempt>
     */
    #[ORM\OneToMany(targetEntity: TreasureHuntAttempt::class, mappedBy: 'playerGroup')]
    #[Groups(['group_read'])]
    private Collection $treasureHuntAttempts;

    public function __construct()
    {
        $this->joinGroupRequests = new ArrayCollection();
        $this->players = new ArrayCollection();
        $this->treasureHuntAttempts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGroupName(): ?string
    {
        return $this->groupName;
    }

    public function setGroupName(string $groupName): static
    {
        $this->groupName = $groupName;

        return $this;
    }

    public function getGroupCode(): ?string
    {
        return $this->groupCode;
    }

    public function setGroupCode(string $groupCode): static
    {
        $this->groupCode = $groupCode;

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
     * @return Collection<int, JoinGroupRequest>
     */
    public function getJoinGroupRequests(): Collection
    {
        return $this->joinGroupRequests;
    }

    public function addJoinGroupRequest(JoinGroupRequest $joinGroupRequest): static
    {
        if (!$this->joinGroupRequests->contains($joinGroupRequest)) {
            $this->joinGroupRequests->add($joinGroupRequest);
            $joinGroupRequest->setPlayerGroup($this);
        }

        return $this;
    }

    public function removeJoinGroupRequest(JoinGroupRequest $joinGroupRequest): static
    {
        if ($this->joinGroupRequests->removeElement($joinGroupRequest)) {
            // set the owning side to null (unless already changed)
            if ($joinGroupRequest->getPlayerGroup() === $this) {
                $joinGroupRequest->setPlayerGroup(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getPlayers(): Collection
    {
        return $this->players;
    }

    public function addPlayer(User $player): static
    {
        if (!$this->players->contains($player)) {
            $this->players->add($player);
        }

        return $this;
    }

    public function removePlayer(User $player): static
    {
        $this->players->removeElement($player);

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
            $treasureHuntAttempt->setPlayerGroup($this);
        }

        return $this;
    }

    public function removeTreasureHuntAttempt(TreasureHuntAttempt $treasureHuntAttempt): static
    {
        if ($this->treasureHuntAttempts->removeElement($treasureHuntAttempt)) {
            // set the owning side to null (unless already changed)
            if ($treasureHuntAttempt->getPlayerGroup() === $this) {
                $treasureHuntAttempt->setPlayerGroup(null);
            }
        }

        return $this;
    }
}
