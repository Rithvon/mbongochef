<?php

namespace App\Controller\Admin;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/categories')]
#[IsGranted('ROLE_ADMIN')]
final class AdminCategoryController extends AbstractController
{
    #[Route('', name: 'admin_category_index', methods: ['GET'])]
    public function index(CategoryRepository $repository): Response
    {
        return $this->render('admin/category/index.html.twig', ['categories' => $repository->findBy([], ['name' => 'ASC'])]);
    }

    #[Route('/new', name: 'admin_category_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'admin_category_edit', methods: ['GET', 'POST'])]
    public function form(Request $request, EntityManagerInterface $em, ?Category $category = null): Response
    {
        $isNew = null === $category;
        $category ??= new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($category);
            $em->flush();
            $this->addFlash('success', $isNew ? 'Catégorie créée.' : 'Catégorie modifiée.');

            return $this->redirectToRoute('admin_category_index');
        }

        return $this->render('admin/category/form.html.twig', ['form' => $form, 'category' => $category, 'isNew' => $isNew]);
    }

    #[Route('/{id}/delete', name: 'admin_category_delete', methods: ['POST'])]
    public function delete(Category $category, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$category->getId(), $request->getPayload()->getString('_token'))) {
            // On interdit la suppression d'une catégorie qui contient encore des formations
            if (!$category->getCourses()->isEmpty()) {
                $this->addFlash('error', 'Impossible de supprimer une catégorie qui contient des formations.');
            } else {
                $em->remove($category);
                $em->flush();
                $this->addFlash('success', 'Catégorie supprimée.');
            }
        }

        return $this->redirectToRoute('admin_category_index');
    }
}
