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
use App\Controller\PlayerGroupController;
use App\Filter\NameSortFilter;
use App\Repository\PlayerGroupRepository;
use App\State\PlayerGroupCreateProcessor;
use App\State\UserPlayerGroupProvider;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PlayerGroupRepository::class)]
#[ApiResource(
    operations: [
        new Get(
            requirements: ['id' => '\d+'],
            openapi: new Operation(
                summary: 'Retrieves a group',
                description: 'Retrieves a group',
            ),
            normalizationContext: ['groups' => ['group_read']]
        ),
        new Get(
            uriTemplate: '/player_groups/{id}/groupCode',
            requirements: ['id' => '\d+'],
            openapi: new Operation(
                summary: 'Get the group code',
                description: 'Get the group code',
            ),
            normalizationContext: ['groups' => ['group_owner_read']],
            security: 'is_granted("ROLE_USER") and object.getOwner() == user'
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves the list of groups',
                description: 'Retrieves the list of groups',
            ),
            normalizationContext: ['groups' => ['group_read']],
            parameters: [
                'groupName' => new QueryParameter(
                    filter: new PartialSearchFilter(),
                    property: 'groupName',
                ),
                'order' => new QueryParameter(
                    schema: ['type' => 'string', 'enum' => NameSortFilter::VALUES],
                    filter: new NameSortFilter(['groupName']),
                ),
            ]
        ),
        new Patch(
            requirements: ['id' => '\d+'],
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
            requirements: ['id' => '\d+'],
            openapi: new Operation(
                summary: 'Delete a group',
                description: 'Delete a group',
            ),
            security: 'is_granted("ROLE_USER") and object.getOwner() == user',
            securityMessage: 'Seul le propriétaire du groupe peut le supprimer.',
        ),

        new GetCollection(
            uriTemplate: '/player_groups/owner_of',
            openapi: new Operation(summary: 'List of groups where I am the owner'),
            normalizationContext: ['groups' => ['group_read', 'group_owner_read']],
            security: 'is_granted("ROLE_USER")',
            provider: UserPlayerGroupProvider::class,
        ),
        new GetCollection(
            uriTemplate: '/player_groups/member_of',
            openapi: new Operation(summary: 'List of groups where I am a member'),
            normalizationContext: ['groups' => ['group_read']],
            security: 'is_granted("ROLE_USER")',
            provider: UserPlayerGroupProvider::class,
        ),
        new Post(
            uriTemplate: '/player_groups/join',
            controller: PlayerGroupController::class.'::join',
            openapi: new Operation(summary: 'Enter a group by code'),
            normalizationContext: ['groups' => ['group_read']],
            denormalizationContext: ['groups' => ['group_join']],
            security: 'is_granted("ROLE_USER")',
            read: false,
            deserialize: false
        ),
        new Post(
            uriTemplate: '/player_groups/{id}/leave',
            requirements: ['id' => '\d+'],
            controller: PlayerGroupController::class.'::leave',
            openapi: new Operation(summary: 'Leave a group'),
            security: 'is_granted("ROLE_USER")',
            input: false,
            read: false,
            deserialize: false
        ),
    ]
)]
class PlayerGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['group_read', 'treasure_hunt_attempt_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le nom du groupe est obligatoire.')]
    #[Groups(['group_read', 'group_write', 'treasure_hunt_read', 'treasure_hunt_attempt_read'])]
    private ?string $groupName = null;

    #[ORM\Column(length: 15, unique: true)]
    #[Groups(['user_me', 'group_owner_read', 'group_join'])]
    private ?string $groupCode = null;

    #[ORM\ManyToOne(inversedBy: 'playerOwnedGroups')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['group_read', 'treasure_hunt_read'])]
    private ?User $owner = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'playerGroups')]
    #[Groups(['group_read'])]
    private Collection $players;

    /**
     * @var Collection<int, TreasureHuntAttempt>
     */
    #[ORM\OneToMany(targetEntity: TreasureHuntAttempt::class, mappedBy: 'playerGroup')]
    #[Groups(['group_read'])]
    private Collection $treasureHuntAttempts;

    public function __construct()
    {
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
