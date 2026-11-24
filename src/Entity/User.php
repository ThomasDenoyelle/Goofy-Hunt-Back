<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\FreeTextQueryFilter;
use ApiPlatform\Doctrine\Orm\Filter\OrFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Operation;
use App\Dto\UserAvatar;
use App\Filter\NameSortFilter;
use App\Repository\UserRepository;
use App\State\MeProvider;
use App\State\UserAvatarProvider;
use App\State\UserPasswordHasherProcessor;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[ORM\HasLifecycleCallbacks]
#[Vich\Uploadable]
#[ApiResource(
    operations: [
        new Get(
            openapi: new Operation(
                summary: 'Retrieves a user',
                description: 'Retrieves a user',
            ),
            normalizationContext: ['groups' => ['user_read']],
        ),
        new Get(
            uriTemplate: '/me',
            openapi: new Operation(
                summary: 'Retrieves the connected user',
                description: 'Retrieves the connected user',
            ),
            normalizationContext: ['groups' => ['user_read', 'user_me']],
            security: "is_granted('ROLE_USER')",
            provider: MeProvider::class,
        ),
        new Get(
            uriTemplate: '/me/avatarName',
            security: "is_granted('ROLE_USER')",
            output: UserAvatar::class,
            provider: UserAvatarProvider::class,
        ),
        new GetCollection(
            openapi: new Operation(
                summary: 'Retrieves the list of users',
                description: 'Retrieves the list of users',
            ),
            normalizationContext: ['groups' => ['user_read']],
            parameters: [
                // Recherche partielle sur le prénom OU le nom : /users?search=dup
                'search' => new QueryParameter(
                    filter: new FreeTextQueryFilter(new OrFilter(new PartialSearchFilter())),
                    properties: ['firstname', 'lastname'],
                ),
                'order' => new QueryParameter(
                    schema: ['type' => 'string', 'enum' => NameSortFilter::VALUES],
                    filter: new NameSortFilter(['lastname', 'firstname']),
                ),
            ]
        ),
        new Patch(
            inputFormats: [
                'json' => ['application/merge-patch+json', 'application/json'],
                'multipart' => ['multipart/form-data'],
            ],
            openapi: new Operation(
                summary: 'Modify a user',
                description: 'Modify a user',
            ),
            normalizationContext: ['groups' => ['user_read', 'user_me']],
            denormalizationContext: ['groups' => ['user_write']],
            security: "is_granted('ROLE_USER') and object == user"
        ),
        new Delete(
            openapi: new Operation(
                summary: 'Delete a user',
                description: 'Delete a user',
            ),
            security: "is_granted('ROLE_USER') and object == user"
        ),
        new Post(
            openapi: new Operation(
                summary: 'Creates a user (Register)',
                description: 'Creates a new user account and hashes the password.',
            ),
            normalizationContext: ['groups' => ['user_read']],
            denormalizationContext: ['groups' => ['user_write']],
            security: "is_granted('PUBLIC_ACCESS')",
            processor: UserPasswordHasherProcessor::class
        ),
    ]
)]
#[UniqueEntity(fields: ['email'], message: 'Un compte existe déjà avec cette adresse e-mail.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user_read', 'team_read', 'review_read', 'treasure_hunt_attempt_read', 'treasure_hunt_read', 'group_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\Email(message: "L'adresse e-mail {{ value }} n'est pas valide.")]
    #[Groups(['user_read', 'user_write', 'user_me', 'team_read'])]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    #[Groups(['user_read'])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    #[Assert\Length(max: 100)]
    #[Groups(['user_write'])]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['user_read', 'user_write', 'user_me', 'team_read', 'review_read', 'treasure_hunt_attempt_read', 'treasure_hunt_read', 'group_read'])]
    private ?string $firstname = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['user_read', 'user_write', 'user_me', 'team_read', 'review_read', 'treasure_hunt_attempt_read', 'treasure_hunt_read', 'group_read'])]
    private ?string $lastname = null;

    #[ORM\Column]
    #[Groups(['user_read'])]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, Team>
     */
    #[ORM\OneToMany(targetEntity: Team::class, mappedBy: 'owner', orphanRemoval: true)]
    private Collection $ownedTeams;

    /**
     * @var Collection<int, Team>
     */
    #[ORM\ManyToMany(targetEntity: Team::class, mappedBy: 'teamates')]
    private Collection $teams;

    /**
     * @var Collection<int, Review>
     */
    #[ORM\OneToMany(targetEntity: Review::class, mappedBy: 'reviewer', orphanRemoval: true)]
    private Collection $reviews;

    /**
     * @var Collection<int, TreasureHuntAttempt>
     */
    #[ORM\OneToMany(targetEntity: TreasureHuntAttempt::class, mappedBy: 'player', orphanRemoval: true)]
    private Collection $treasureHuntAttempts;

    #[Vich\UploadableField(mapping: 'user_avatar', fileNameProperty: 'avatarName')]
    #[Assert\Image(
        maxSize: '2M',
        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
        maxSizeMessage: 'Votre image est trop lourde ({{ size }} {{ suffix }}). La taille maximum autorisée est de {{ limit }} {{ suffix }}.',
        mimeTypesMessage: 'Veuillez uploader une image valide (JPEG, PNG, WEBP).'
    )]
    #[Groups(['user_write'])]
    private ?File $avatarFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['user_read', 'user_me', 'review_read', 'user_write', 'group_read', 'treasure_hunt_attempt_read', 'treasure_hunt_read'])]
    private ?string $avatarName = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    /**
     * @var Collection<int, JoinTeamRequest>
     */
    #[ORM\OneToMany(targetEntity: JoinTeamRequest::class, mappedBy: 'member', orphanRemoval: true)]
    private Collection $joinTeamRequests;

    /**
     * @var Collection<int, PlayerGroup>
     */
    #[ORM\OneToMany(targetEntity: PlayerGroup::class, mappedBy: 'owner', orphanRemoval: true)]
    #[Groups(['user_me'])]
    private Collection $playerOwnedGroups;

    /**
     * @var Collection<int, PlayerGroup>
     */
    #[ORM\ManyToMany(targetEntity: PlayerGroup::class, mappedBy: 'players')]
    #[Groups(['user_me'])]
    private Collection $playerGroups;

    #[ORM\Column]
    private bool $isVerified = false;

    public function __construct()
    {
        $this->ownedTeams = new ArrayCollection();
        $this->teams = new ArrayCollection();
        $this->reviews = new ArrayCollection();
        $this->treasureHuntAttempts = new ArrayCollection();
        $this->joinTeamRequests = new ArrayCollection();
        $this->playerOwnedGroups = new ArrayCollection();
        $this->playerGroups = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);
        unset($data["\0".self::class."\0avatarFile"]);

        return $data;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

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
        $this->createdAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * @return Collection<int, Team>
     */
    public function getOwnedTeams(): Collection
    {
        return $this->ownedTeams;
    }

    public function addTeam(Team $team): static
    {
        if (!$this->ownedTeams->contains($team)) {
            $this->ownedTeams->add($team);
            $team->setOwner($this);
        }

        return $this;
    }

    public function removeTeam(Team $team): static
    {
        if ($this->ownedTeams->removeElement($team)) {
            // set the owning side to null (unless already changed)
            if ($team->getOwner() === $this) {
                $team->setOwner(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Team>
     */
    public function getTeams(): Collection
    {
        return $this->teams;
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
            $review->setReviewer($this);
        }

        return $this;
    }

    public function removeReview(Review $review): static
    {
        if ($this->reviews->removeElement($review)) {
            // set the owning side to null (unless already changed)
            if ($review->getReviewer() === $this) {
                $review->setReviewer(null);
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
            $treasureHuntAttempt->setPlayer($this);
        }

        return $this;
    }

    public function removeTreasureHuntAttempt(TreasureHuntAttempt $treasureHuntAttempt): static
    {
        if ($this->treasureHuntAttempts->removeElement($treasureHuntAttempt)) {
            // set the owning side to null (unless already changed)
            if ($treasureHuntAttempt->getPlayer() === $this) {
                $treasureHuntAttempt->setPlayer(null);
            }
        }

        return $this;
    }

    // Ajout de cette méthode pour le bon affichage dans le dashboard
    public function __toString(): string
    {
        return $this->firstname.' '.$this->lastname;
    }

    public function setAvatarFile(?File $avatarFile = null): void
    {
        $this->avatarFile = $avatarFile;

        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getAvatarFile(): ?File
    {
        return $this->avatarFile;
    }

    public function setAvatarName(?string $avatar): void
    {
        $this->avatarName = $avatar;
    }

    public function getAvatarName(): ?string
    {
        return $this->avatarName;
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
            $joinTeamRequest->setMember($this);
        }

        return $this;
    }

    public function removeJoinTeamRequest(JoinTeamRequest $joinTeamRequest): static
    {
        if ($this->joinTeamRequests->removeElement($joinTeamRequest)) {
            // set the owning side to null (unless already changed)
            if ($joinTeamRequest->getMember() === $this) {
                $joinTeamRequest->setMember(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PlayerGroup>
     */
    public function getPlayerOwnedGroups(): Collection
    {
        return $this->playerOwnedGroups;
    }

    public function addPlayerOwnedGroup(PlayerGroup $playerOwnedGroups): static
    {
        if (!$this->playerOwnedGroups->contains($playerOwnedGroups)) {
            $this->playerOwnedGroups->add($playerOwnedGroups);
            $playerOwnedGroups->setOwner($this);
        }

        return $this;
    }

    public function removePlayerOwnedGroup(PlayerGroup $playerOwnedGroups): static
    {
        if ($this->playerOwnedGroups->removeElement($playerOwnedGroups)) {
            // set the owning side to null (unless already changed)
            if ($playerOwnedGroups->getOwner() === $this) {
                $playerOwnedGroups->setOwner(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PlayerGroup>
     */
    public function getPlayerGroups(): Collection
    {
        return $this->playerGroups;
    }

    public function addPlayerGroup(PlayerGroup $playerGroup): static
    {
        if (!$this->playerGroups->contains($playerGroup)) {
            $this->playerGroups->add($playerGroup);
            $playerGroup->addPlayer($this);
        }

        return $this;
    }

    public function removePlayerGroup(PlayerGroup $playerGroup): static
    {
        if ($this->playerGroups->removeElement($playerGroup)) {
            $playerGroup->removePlayer($this);
        }

        return $this;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;

        return $this;
    }
}
