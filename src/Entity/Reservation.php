<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
// Un utilisateur ne peut pas réserver deux fois la même soirée
#[ORM\UniqueConstraint(name: 'uniq_reservation_user_party', columns: ['user_id', 'party_game_id'])]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $reservationDate = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?PartyGame $partyGame = null;

    public function __construct()
    {
        // Date de réservation renseignée automatiquement
        $this->reservationDate = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReservationDate(): ?\DateTime
    {
        return $this->reservationDate;
    }

    public function setReservationDate(\DateTime $reservationDate): static
    {
        $this->reservationDate = $reservationDate;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getPartyGame(): ?PartyGame
    {
        return $this->partyGame;
    }

    public function setPartyGame(?PartyGame $partyGame): static
    {
        $this->partyGame = $partyGame;

        return $this;
    }

    public function __toString(): string
{
    return '#' . $this->id;
}
}
