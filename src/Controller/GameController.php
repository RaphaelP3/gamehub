<?php

namespace App\Controller;

use App\Entity\BoardGame;
use App\Form\BoardGameType;
use App\Repository\BoardGameRepository;
use App\Repository\PartyGameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class GameController extends AbstractController
{
    #[Route('/game', name: 'app_game')]
    public function index(BoardGameRepository $boardGameRepository, PartyGameRepository $partyGameRepository): Response
    {
        return $this->render('game/index.html.twig', [
            'games' => $boardGameRepository->findAll(),
            'parties' => $partyGameRepository->findBy([], ['partyDate' => 'ASC']),
        ]);
    }

    #[Route('/game/search', name: 'game_search')]
    public function search(BoardGameRepository $boardGameRepository, Request $request): Response
    {
        $gameName = trim((string) $request->query->get('gameName', ''));

        $gamesFound = [];
        if ($gameName !== '') {
            $gamesFound = $boardGameRepository->searchByName($gameName);
        }

        return $this->render('game/search.html.twig', [
            'games' => $gamesFound,
            'gameName' => $gameName,
        ]);
    }

    #[Route('/game/admin', name: 'game_admin', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function admin(BoardGameRepository $boardGameRepository): Response
    {
        return $this->render('game/admin.html.twig', [
            'games' => $boardGameRepository->findBy([], ['gameName' => 'ASC']),
        ]);
    }

    #[Route('/game/add', name: 'game_add', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function addGame(Request $request, EntityManagerInterface $em): Response
    {
        $game = new BoardGame();

        $form = $this->createForm(BoardGameType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($game);
            $em->flush();

            $this->addFlash('success', 'Un jeu a été ajouté.');

            return $this->redirectToRoute('game_admin');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('error', "Un problème a été détecté lors de l'enregistrement.");
        }

        return $this->render('game/addGame.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/game/{id}', name: 'game_description', requirements: ['id' => '\d+'])]
    public function showDescription(int $id, BoardGameRepository $boardGameRepository): Response
    {
        $game = $boardGameRepository->find($id);

        if (!$game) {
            throw $this->createNotFoundException('Jeu introuvable.');
        }

        return $this->render('game/description.html.twig', [
            'game' => $game,
        ]);
    }

    #[Route('/game/{id}/modifier', name: 'game_modify', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function modifyGame(int $id, Request $request, EntityManagerInterface $em, BoardGameRepository $boardGameRepository): Response
    {
        $game = $boardGameRepository->find($id);

        if (!$game) {
            throw $this->createNotFoundException('Jeu introuvable.');
        }

        $form = $this->createForm(BoardGameType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Le jeu a été modifié.');

            return $this->redirectToRoute('game_admin');
        }

        return $this->render('game/modifyGame.html.twig', [
            'form' => $form,
            'game' => $game,
        ]);
    }

    #[Route('/game/{id}/delete', name: 'game_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteGame(int $id, Request $request, EntityManagerInterface $em, BoardGameRepository $boardGameRepository): Response
    {
        $game = $boardGameRepository->find($id);

        if (!$game) {
            throw $this->createNotFoundException('Jeu introuvable.');
        }

        if ($this->isCsrfTokenValid('delete' . $game->getId(), (string) $request->request->get('_token'))) {
            // Un jeu utilisé par une soirée ne peut pas être supprimé (clé étrangère)
            if (!$game->getPartyGames()->isEmpty()) {
                $this->addFlash('error', 'Ce jeu est utilisé par au moins une soirée : impossible de le supprimer.');

                return $this->redirectToRoute('game_admin');
            }

            $em->remove($game);
            $em->flush();

            $this->addFlash('success', 'Un jeu a été retiré.');
        } else {
            $this->addFlash('error', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('game_admin');
    }
}

