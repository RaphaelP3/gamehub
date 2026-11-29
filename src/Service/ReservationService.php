<?php

namespace App\Service;

use App\Entity\PartyGame;
use App\Entity\Reservation;
use App\Entity\User;
use App\Repository\ReservationRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

class ReservationService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ReservationRepository $reservationRepository,
    ) {
    }

    /**
     * Renvoie null si la réservation a réussi, sinon le message d'erreur.
     */
    public function reserver(PartyGame $party, User $user): ?string
    {
        if ($party->getPartyDate() <= new \DateTime()) {
            return 'Cette soirée est terminée.';
        }

        if ($this->reservationRepository->findOneBy(['user' => $user, 'partyGame' => $party])) {
            return 'Vous avez déjà une réservation pour cette soirée.';
        }

        if ($party->getCapacity() - $party->getReservations()->count() <= 0) {
            return 'Plus de place pour cette soirée.';
        }

        $reservation = new Reservation();
        $reservation->setUser($user);
        $reservation->setPartyGame($party);

        try {
            $this->em->persist($reservation);
            $this->em->flush();
        } catch (UniqueConstraintViolationException) {
            return 'Vous avez déjà une réservation pour cette soirée.';
        }

        return null;
    }

    public function annuler(Reservation $reservation): void
    {
        $this->em->remove($reservation);
        $this->em->flush();
    }
}