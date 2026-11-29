<?php

namespace App\Entity;

use App\Repository\PartyGameRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PartyGameRepository::class)]
class PartyGame
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $partyName = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $partyDescription = null;

    #[ORM\Column]
    private ?\DateTime $partyDate = null;

    #[ORM\Column]
    private ?int $capacity = null;

    // Une soirée utilise UN jeu (la clé étrangère board_game_id est dans party_game)
    #[ORM\ManyToOne(inversedBy: 'partyGames')]
    #[ORM\JoinColumn(nullable: false)]
    private ?BoardGame $boardGame = null;

    /**
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'partyGame', orphanRemoval: true)]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPartyName(): ?string
    {
        return $this->partyName;
    }

    public function setPartyName(string $partyName): static
    {
        $this->partyName = $partyName;

        return $this;
    }

    public function getPartyDescription(): ?string
    {
        return $this->partyDescription;
    }

    public function setPartyDescription(string $partyDescription): static
    {
        $this->partyDescription = $partyDescription;

        return $this;
    }

    public function getPartyDate(): ?\DateTime
    {
        return $this->partyDate;
    }

    public function setPartyDate(\DateTime $partyDate): static
    {
        $this->partyDate = $partyDate;

        return $this;
    }

    public function getCapacity(): ?int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): static
    {
        $this->capacity = $capacity;

        return $this;
    }

    public function getBoardGame(): ?BoardGame
    {
        return $this->boardGame;
    }

    public function setBoardGame(?BoardGame $boardGame): static
    {
        $this->boardGame = $boardGame;

        return $this;
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection
    {
        return $this->reservations;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setPartyGame($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getPartyGame() === $this) {
                $reservation->setPartyGame(null);
            }
        }

        return $this;
    }

    public function __toString(): string
{
    return (string) $this->partyName;
}
}
