<?php

namespace App\Entity;

use App\Repository\BoardGameRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BoardGameRepository::class)]
class BoardGame
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $gameName = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $gameDescription = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $addAt = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $minPlayers = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $maxPlayers = null;

    // Durée moyenne d'une partie, en minutes
    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $averageDuration = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $minAge = null;

    // Un jeu appartient à UNE catégorie (la clé étrangère category_id est dans board_game)
    #[ORM\ManyToOne(inversedBy: 'boardGames')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;

    /**
     * @var Collection<int, PartyGame>
     */
    #[ORM\OneToMany(targetEntity: PartyGame::class, mappedBy: 'boardGame')]
    private Collection $partyGames;

    public function __construct()
    {
        $this->partyGames = new ArrayCollection();
        // Date d'ajout renseignée automatiquement (plus besoin de la saisir dans le formulaire)
        $this->addAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGameName(): ?string
    {
        return $this->gameName;
    }

    public function setGameName(string $gameName): static
    {
        $this->gameName = $gameName;

        return $this;
    }

    public function getGameDescription(): ?string
    {
        return $this->gameDescription;
    }

    public function setGameDescription(string $gameDescription): static
    {
        $this->gameDescription = $gameDescription;

        return $this;
    }

    public function getAddAt(): ?\DateTimeImmutable
    {
        return $this->addAt;
    }

    public function setAddAt(\DateTimeImmutable $addAt): static
    {
        $this->addAt = $addAt;

        return $this;
    }

    public function getMinPlayers(): ?int
    {
        return $this->minPlayers;
    }

    public function setMinPlayers(int $minPlayers): static
    {
        $this->minPlayers = $minPlayers;

        return $this;
    }

    public function getMaxPlayers(): ?int
    {
        return $this->maxPlayers;
    }

    public function setMaxPlayers(int $maxPlayers): static
    {
        $this->maxPlayers = $maxPlayers;

        return $this;
    }

    public function getAverageDuration(): ?int
    {
        return $this->averageDuration;
    }

    public function setAverageDuration(int $averageDuration): static
    {
        $this->averageDuration = $averageDuration;

        return $this;
    }

    public function getMinAge(): ?int
    {
        return $this->minAge;
    }

    public function setMinAge(int $minAge): static
    {
        $this->minAge = $minAge;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, PartyGame>
     */
    public function getPartyGames(): Collection
    {
        return $this->partyGames;
    }

    public function addPartyGame(PartyGame $partyGame): static
    {
        if (!$this->partyGames->contains($partyGame)) {
            $this->partyGames->add($partyGame);
            $partyGame->setBoardGame($this);
        }

        return $this;
    }

    public function removePartyGame(PartyGame $partyGame): static
    {
        if ($this->partyGames->removeElement($partyGame)) {
            // set the owning side to null (unless already changed)
            if ($partyGame->getBoardGame() === $this) {
                $partyGame->setBoardGame(null);
            }
        }

        return $this;
    }

    public function __toString(): string
{
    return (string) $this->gameName;
}

}
