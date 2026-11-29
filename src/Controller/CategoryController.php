<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CategoryController extends AbstractController
{
    #[Route('/category/add', name: 'category_add', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function addCategory(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();

        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($category);
            $em->flush();

            $this->addFlash('success', 'Une catégorie a été ajoutée.');

            return $this->redirectToRoute('app_game');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('error', "Un problème a été détecté lors de l'enregistrement.");
        }

        return $this->render('category/addCategory.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/category', name: 'category_index')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        return $this->render('category/index.html.twig', [
            'categories' => $categoryRepository->findBy([], ['categoryName' => 'ASC']),
        ]);
    }

    #[Route('/category/{id}/modifier', name: 'category_modify', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function modifyCategory(int $id, Request $request, EntityManagerInterface $em, CategoryRepository $categoryRepository): Response
    {
        $category = $categoryRepository->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable.');
        }

        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'La catégorie a été modifiée.');

            return $this->redirectToRoute('category_index');
        }

        return $this->render('category/modifyCategory.html.twig', [
            'form' => $form,
            'category' => $category,
        ]);
    }

    #[Route('/category/{id}/delete', name: 'category_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteCategory(int $id, Request $request, EntityManagerInterface $em, CategoryRepository $categoryRepository): Response
    {
        $category = $categoryRepository->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable.');
        }

        if ($this->isCsrfTokenValid('delete' . $category->getId(), (string) $request->request->get('_token'))) {
            if (!$category->getBoardGames()->isEmpty()) {
                $this->addFlash('error', 'Cette catégorie contient des jeux : déplacez ou supprimez-les d\'abord.');

                return $this->redirectToRoute('category_index');
            }

            $em->remove($category);
            $em->flush();

            $this->addFlash('success', 'La catégorie a été supprimée.');
        } else {
            $this->addFlash('error', 'Jeton de sécurité invalide, suppression annulée.');
        }

        return $this->redirectToRoute('category_index');
    }
}
