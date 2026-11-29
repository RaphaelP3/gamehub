<?php

namespace App\Controller;

use App\Entity\PartyGame;
use App\Form\PartyGameType;
use App\Repository\PartyGameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class PartyGameController extends AbstractController
{
    #[Route('/party', name: 'party_index')]
    public function index(): Response
    {
        // Les soirées sont déjà affichées sur la page des jeux
        return $this->redirectToRoute('app_game');
    }

    #[Route('/party/admin', name: 'party_admin', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function admin(PartyGameRepository $partyGameRepository): Response
    {
        return $this->render('party/admin.html.twig', [
            'parties' => $partyGameRepository->findBy([], ['partyDate' => 'ASC']),
        ]);
    }

    #[Route('/party/add', name: 'party_add', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function addParty(Request $request, EntityManagerInterface $em): Response
    {
        $party = new PartyGame();

        $form = $this->createForm(PartyGameType::class, $party);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($party);
            $em->flush();

            $this->addFlash('success', 'Une soirée a été créée.');

            return $this->redirectToRoute('party_admin');
        }

        return $this->render('party/addParty.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/party/{id}', name: 'party_description', requirements: ['id' => '\d+'])]
    public function showDescription(int $id, PartyGameRepository $partyGameRepository): Response
    {
        $party = $partyGameRepository->find($id);

        if (!$party) {
            throw $this->createNotFoundException('Soirée introuvable.');
        }

        return $this->render('party/description.html.twig', [
            'party' => $party,
        ]);
    }

    #[Route('/party/{id}/modifier', name: 'party_modify', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function modifyParty(int $id, Request $request, EntityManagerInterface $em, PartyGameRepository $partyGameRepository): Response
    {
        $party = $partyGameRepository->find($id);

        if (!$party) {
            throw $this->createNotFoundException('Soirée introuvable.');
        }

        $form = $this->createForm(PartyGameType::class, $party);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // On ne peut pas descendre sous le nombre de places déjà réservées
            $taken = $party->getReservations()->count();

            if ($party->getCapacity() < $taken) {
                $form->get('capacity')->addError(new FormError(
                    sprintf('%d place(s) sont déjà réservées : la capacité ne peut pas être inférieure.', $taken)
                ));
            } else {
                $em->flush();

                $this->addFlash('success', 'La soirée a été modifiée.');

                return $this->redirectToRoute('party_admin');
            }
        }

        return $this->render('party/modifyParty.html.twig', [
            'form' => $form,
            'party' => $party,
        ]);
    }

    #[Route('/party/{id}/delete', name: 'party_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteParty(int $id, Request $request, EntityManagerInterface $em, PartyGameRepository $partyGameRepository): Response
    {
        $party = $partyGameRepository->find($id);

        if (!$party) {
            throw $this->createNotFoundException('Soirée introuvable.');
        }

        if ($this->isCsrfTokenValid('delete' . $party->getId(), (string) $request->request->get('_token'))) {
            // Les réservations de la soirée sont supprimées avec elle
            $em->remove($party);
            $em->flush();

            $this->addFlash('success', 'Une soirée a été supprimée.');
        } else {
            $this->addFlash('error', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('party_admin');
    }
}