<?php

namespace App\Controller;

use App\Entity\PartyGame;
use App\Entity\Reservation;
use App\Service\ReservationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReservationController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/party/{id}/reserver', name: 'party_reserve', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function reserver(Request $request, PartyGame $party, ReservationService $reservationService): Response
    {
        if (!$this->isCsrfTokenValid('reserver_' . $party->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Jeton de sécurité invalide');
            return $this->redirectToRoute('app_game');
        }

        $erreur = $reservationService->reserver($party, $this->getUser());

        if ($erreur !== null) {
            $this->addFlash('error', $erreur);
            return $this->redirectToRoute('app_game');
        }

        $this->addFlash('success', sprintf(
            'Réservation confirmée pour la soirée « %s » le %s !',
            $party->getPartyName(),
            $party->getPartyDate()->format('d/m/Y à H:i')
        ));

        return $this->redirectToRoute('app_game');
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/reservation/myReservation', name: 'my_reservation', methods: ['GET'])]
    public function mesReservations(EntityManagerInterface $em): Response
    {
        $reservations = $em->getRepository(Reservation::class)->findBy([
            'user' => $this->getUser(),
        ]);

        return $this->render('reservation/myReservation.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/reservation/{id}/annuler', name: 'cancel_reservation', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function annuler(Request $request, Reservation $reservation, ReservationService $reservationService): Response
    {
        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if (!$this->isCsrfTokenValid('annuler_' . $reservation->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Jeton de sécurité invalide');
            return $this->redirectToRoute('my_reservation');
        }

        $nomSoiree = $reservation->getPartyGame()->getPartyName();

        $reservationService->annuler($reservation);

        $this->addFlash('success', sprintf('Votre réservation pour la soirée « %s » a été annulée.', $nomSoiree));

        return $this->redirectToRoute('my_reservation');
    }
}