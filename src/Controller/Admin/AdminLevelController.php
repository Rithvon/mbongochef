<?php

namespace App\Controller\Admin;

use App\Entity\Level;
use App\Form\LevelType;
use App\Repository\LevelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/levels')]
#[IsGranted('ROLE_ADMIN')]
final class AdminLevelController extends AbstractController
{
    #[Route('', name: 'admin_level_index', methods: ['GET'])]
    public function index(LevelRepository $repository): Response
    {
        return $this->render('admin/level/index.html.twig', ['levels' => $repository->findAll()]);
    }

    #[Route('/new', name: 'admin_level_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'admin_level_edit', methods: ['GET', 'POST'])]
    public function form(Request $request, EntityManagerInterface $em, ?Level $level = null): Response
    {
        $isNew = null === $level;
        $level ??= new Level();
        $form = $this->createForm(LevelType::class, $level);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($level);
            $em->flush();
            $this->addFlash('success', $isNew ? 'Niveau créé.' : 'Niveau modifié.');

            return $this->redirectToRoute('admin_level_index');
        }

        return $this->render('admin/level/form.html.twig', ['form' => $form, 'level' => $level, 'isNew' => $isNew]);
    }

    #[Route('/{id}/delete', name: 'admin_level_delete', methods: ['POST'])]
    public function delete(Level $level, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$level->getId(), $request->getPayload()->getString('_token'))) {
            if (!$level->getCourses()->isEmpty()) {
                $this->addFlash('error', 'Impossible de supprimer un niveau utilisé par des formations.');
            } else {
                $em->remove($level);
                $em->flush();
                $this->addFlash('success', 'Niveau supprimé.');
            }
        }

        return $this->redirectToRoute('admin_level_index');
    }
}
