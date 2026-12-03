<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\AdminUserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Gestion des utilisateurs : on peut en ajouter, les promouvoir et les afficher / masquer,
 * mais pas les éditer (consigne du projet).
 */
#[Route('/admin/users')]
#[IsGranted('ROLE_ADMIN')]
final class AdminUserController extends AbstractController
{
    #[Route('', name: 'admin_user_index', methods: ['GET'])]
    public function index(Request $request, UserRepository $repository): Response
    {
        return $this->render('admin/user/adminuser.html.twig', [
            'page' => $repository->paginate($request->query->getInt('page', 1), 10),
        ]);
    }

    #[Route('/new', name: 'admin_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        $form = $this->createForm(AdminUserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($hasher->hashPassword($user, $form->get('plainPassword')->getData()));
            if ($form->get('isAdmin')->getData()) {
                $user->setRoles(['ROLE_ADMIN']);
            }
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur '.$user->getFullName().' créé.');

            return $this->redirectToRoute('admin_user_index');
        }

        return $this->render('admin/user/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}/promote', name: 'admin_user_promote', methods: ['POST'])]
    public function promote(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('promote'.$user->getId(), $request->getPayload()->getString('_token'))) {
            if ($user === $this->getUser()) {
                $this->addFlash('error', 'Vous ne pouvez pas modifier votre propre rôle.');
            } else {
                $user->setRoles($user->isAdmin() ? [] : ['ROLE_ADMIN']);
                $em->flush();
                $this->addFlash('success', $user->getFullName().($user->isAdmin() ? ' est maintenant administrateur.' : ' n\'est plus administrateur.'));
            }
        }

        return $this->redirectToRoute('admin_user_index', ['page' => $request->query->getInt('page', 1)]);
    }

    #[Route('/{id}/toggle', name: 'admin_user_toggle', methods: ['POST'])]
    public function toggle(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('toggle'.$user->getId(), $request->getPayload()->getString('_token'))) {
            if ($user === $this->getUser()) {
                $this->addFlash('error', 'Vous ne pouvez pas masquer votre propre compte.');
            } else {
                $user->setIsDisabled(!$user->isDisabled());
                $em->flush();
                $this->addFlash('success', $user->isDisabled() ? 'Compte masqué : l\'utilisateur ne peut plus se connecter.' : 'Compte réactivé.');
            }
        }

        return $this->redirectToRoute('admin_user_index', ['page' => $request->query->getInt('page', 1)]);
    }
}
