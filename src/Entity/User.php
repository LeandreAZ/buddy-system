<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 32)]
    #[Assert\NotBlank(message: 'register.error.nom.not_blank')]
    #[Assert\Length(
        min: 2,
        max: 32,
        minMessage: 'register.error.nom.min_length',
        maxMessage: 'register.error.nom.max_length'
    )]
    private ?string $nom = null;

    #[ORM\Column(length: 32)]
    #[Assert\NotBlank(message: 'register.error.prenom.not_blank')]
    #[Assert\Length(
        min: 2,
        max: 32,
        minMessage: 'register.error.prenom.min_length',
        maxMessage: 'register.error.prenom.max_length'
    )]
    private ?string $prenom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'register.error.dateNais.not_null')]
    #[Assert\LessThan('today', message: 'register.error.dateNais.less_than_today')]
    private ?\DateTime $dateNais = null;

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'register.error.adresse.not_blank')]
    #[Assert\Length(max: 64, maxMessage: 'register.error.adresse.max_length')]
    private ?string $adresse = null;

    #[ORM\Column(enumType: EnumNationalite::class)]
    #[Assert\NotNull(message: 'register.error.nationalite.not_null')]
    private ?EnumNationalite $nationalite = null;

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'register.error.ville.not_blank')]
    #[Assert\Length(max: 64, maxMessage: 'register.error.ville.max_length')]
    private ?string $ville = null;

    #[ORM\Column(length: 32)]
    #[Assert\Choice(choices: ['Homme', 'Femme', 'Autre'], message: 'register.error.genre.invalid')]
    private ?string $genre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 2500, maxMessage: 'register.error.bio.max_length')]
    private ?string $bio = null;

    #[ORM\Column(enumType: EnumNationalite::class)]
    private ?EnumNationalite $langue = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $centre_interet = null;

    #[ORM\Column(length: 11)]
    #[Assert\Regex(
        pattern: '/^[0-9]{10}[0-9A-Z]{1}$/',
        message: 'register.error.numINE.invalid'
    )]
    private ?string $numINE = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'filleuls')]
    private ?self $parrain = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'parrain')]
    private Collection $filleuls;

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'register.error.email.not_blank')]
    #[Assert\Email(message: 'register.error.email.invalid')]
    #[Assert\Length(max: 64, maxMessage: 'register.error.email.max_length')]
    private ?string $login = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(type: 'json')]
    private array $roles = [];

    #[ORM\Column]
    private ?bool $etranger = null;

    #[ORM\Column(length: 5, nullable: true)]
    #[Assert\Regex(
        pattern: "/^\d{5}$/",
        message: 'register.error.cp.invalid'
    )]
    private ?string $CP = null;

    /**
     * @var Collection<int, Chat>
     */
    #[ORM\ManyToMany(targetEntity: Chat::class, mappedBy: 'participants')]
    private Collection $chats;

    /**
     * @var Collection<int, Message>
     */
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'envoyeur')]
    private Collection $messages;

    #[ORM\ManyToMany(targetEntity: Famille::class, mappedBy: 'membres')]
    private Collection $familles;

    /**
     * @var Collection<int, Evenement>
     */
    #[ORM\ManyToMany(targetEntity: Evenement::class, mappedBy: 'participants')]
    private Collection $evenements;

    #[ORM\Column(type: Types::BLOB, nullable: true)]
    private $avatar;

    public function __construct()
    {
        $this->filleuls = new ArrayCollection();
        $this->chats = new ArrayCollection();
        $this->messages = new ArrayCollection();
        $this->evenements = new ArrayCollection();
        $this->familles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getDateNais(): ?\DateTime
    {
        return $this->dateNais;
    }

    public function setDateNais(\DateTime $dateNais): static
    {
        $this->dateNais = $dateNais;

        return $this;
    }

    public function getAge(): ?int
    {
        if (!$this->dateNais) {
            return null;
        }

        $today = new \DateTimeImmutable();
        $diff = $today->diff($this->dateNais);

        return $diff->y; // nombre d'années
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getNationalite(): ?EnumNationalite
    {
        return $this->nationalite;
    }

    public function setNationalite(EnumNationalite $nationalite): static
    {
        $this->nationalite = $nationalite;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): static
    {
        $this->genre = $genre;

        return $this;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(?string $bio): static
    {
        $this->bio = $bio;

        return $this;
    }

    public function getLangue(): ?EnumNationalite
    {
        return $this->langue;
    }

    public function setLangue(?EnumNationalite $langue): static
    {
        $this->langue = $langue;

        return $this;
    }

    public function getCentreInteret(): ?string
    {
        return $this->centre_interet;
    }

    public function setCentreInteret(?string $centre_interet): static
    {
        $this->centre_interet = $centre_interet;

        return $this;
    }

    public function getNumINE(): ?string
    {
        return $this->numINE;
    }

    public function setNumINE(string $numINE): static
    {
        $this->numINE = $numINE;

        return $this;
    }

    public function getParrain(): ?self
    {
        return $this->parrain;
    }

    public function setParrain(?self $parrain): static
    {
        $this->parrain = $parrain;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getFilleuls(): Collection
    {
        return $this->filleuls;
    }

    public function addFilleul(self $filleul): static
    {
        if (!$this->filleuls->contains($filleul)) {
            $this->filleuls->add($filleul);
            $filleul->setParrain($this);
        }

        return $this;
    }

    public function removeFilleul(self $filleul): static
    {
        if ($this->filleuls->removeElement($filleul)) {
            // set the owning side to null (unless already changed)
            if ($filleul->getParrain() === $this) {
                $filleul->setParrain(null);
            }
        }

        return $this;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(string $login): static
    {
        $this->login = $login;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /*  ------ GESTION DES ROLES -------- */

    public const ROLE_LOCAL = 'ROLE_LOCAL';
    public const ROLE_ETRANGER = 'ROLE_ETRANGER';
    public const ROLE_ADMIN = 'ROLE_ADMIN';

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_unique($roles); // Pour ne pas créer de role dupliqué
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }
    /*  ------ -------------- -------- */

    public function isEtranger(): ?bool
    {
        return $this->etranger;
    }

    public function setEtranger(bool $etranger): static
    {
        $this->etranger = $etranger;

        return $this;
    }

    public function getCP(): ?string
    {
        return $this->CP;
    }

    public function setCP(?string $CP): static
    {
        $this->CP = $CP;

        return $this;
    }

    /**
     * @return Collection<int, Chat>
     */
    public function getChats(): Collection
    {
        return $this->chats;
    }

    public function addChat(Chat $chat): static
    {
        if (!$this->chats->contains($chat)) {
            $this->chats->add($chat);
            $chat->addParticipant($this);
        }

        return $this;
    }

    public function removeChat(Chat $chat): static
    {
        if ($this->chats->removeElement($chat)) {
            $chat->removeParticipant($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Message>
     */
    public function getMessages(): Collection
    {
        return $this->messages;
    }

    public function addMessage(Message $message): static
    {
        if (!$this->messages->contains($message)) {
            $this->messages->add($message);
            $message->setEnvoyeur($this);
        }

        return $this;
    }

    public function removeMessage(Message $message): static
    {
        if ($this->messages->removeElement($message)) {
            // set the owning side to null (unless already changed)
            if ($message->getEnvoyeur() === $this) {
                $message->setEnvoyeur(null);
            }
        }

        return $this;
    }

    public function getFamilles(): Collection
    {
        return $this->familles;
    }

    public function addFamille(Famille $famille): static
    {
        if (!$this->familles->contains($famille)) {
            $this->familles->add($famille);
            $famille->addMembre($this);
        }

        return $this;
    }

    public function removeFamille(Famille $famille): static
    {
        if ($this->familles->removeElement($famille)) {
            $famille->removeMembre($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Evenement>
     */
    public function getEvenements(): Collection
    {
        return $this->evenements;
    }

    public function addEvenement(Evenement $evenement): static
    {
        if (!$this->evenements->contains($evenement)) {
            $this->evenements->add($evenement);
            $evenement->addParticipant($this);
        }

        return $this;
    }

    public function removeEvenement(Evenement $evenement): static
    {
        if ($this->evenements->removeElement($evenement)) {
            $evenement->removeParticipant($this);
        }

        return $this;
    }

    public function eraseCredentials(): void
    {
        // TODO: Implement eraseCredentials() method.
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->login;
    }

    public function getAvatar(): mixed
    {
        return $this->avatar;
    }

    public function setAvatar(mixed $avatar): static
    {
        $this->avatar = $avatar;

        return $this;
    }
}
