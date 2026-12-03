<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/comments')]
#[IsGranted('ROLE_ADMIN')]
final class AdminCommentController extends AbstractController
{
    #[Route('', name: 'admin_comment_index', methods: ['GET'])]
    public function index(Request $request, CommentRepository $repository): Response
    {
        return $this->render('admin/comment/index.html.twig', [
            'page' => $repository->paginateForAdmin($request->query->getInt('page', 1), 10),
        ]);
    }

    /**
     * Désactive un commentaire et prévient l'auteur par email qu'il doit le reformuler.
     */
    #[Route('/{id}/disable', name: 'admin_comment_disable', methods: ['POST'])]
    public function disable(Comment $comment, Request $request, EntityManagerInterface $em, MailerInterface $mailer): Response
    {
        if (!$this->isCsrfTokenValid('disable'.$comment->getId(), $request->getPayload()->getString('_token'))) {
            return $this->redirectToRoute('admin_comment_index');
        }

        $reason = trim($request->getPayload()->getString('reason'));
        if ('' === $reason) {
            $this->addFlash('error', 'Indiquez la raison de la désactivation pour prévenir l\'utilisateur.');

            return $this->redirectToRoute('admin_comment_index', ['page' => $request->query->getInt('page', 1)]);
        }

        $comment->setIsActive(false);
        $em->flush();

        $user = $comment->getUser();
        $email = (new TemplatedEmail())
            ->from(new Address('no-reply@mbongochef.cm', 'Mbongo Chef'))
            ->to(new Address($user->getEmail(), $user->getFullName()))
            ->subject('Votre commentaire doit être reformulé')
            ->htmlTemplate('emails/comment_disabled.html.twig')
            ->context(['comment' => $comment, 'reason' => $reason]);

        try {
            $mailer->send($email);
            $this->addFlash('success', 'Commentaire désactivé. '.$user->getFullName().' a été prévenu(e) par email.');
        } catch (TransportExceptionInterface) {
            $this->addFlash('warning', 'Commentaire désactivé, mais l\'email n\'a pas pu être envoyé.');
        }

        return $this->redirectToRoute('admin_comment_index', ['page' => $request->query->getInt('page', 1)]);
    }

    #[Route('/{id}/enable', name: 'admin_comment_enable', methods: ['POST'])]
    public function enable(Comment $comment, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('enable'.$comment->getId(), $request->getPayload()->getString('_token'))) {
            $comment->setIsActive(true);
            $em->flush();
            $this->addFlash('success', 'Commentaire réactivé.');
        }

        return $this->redirectToRoute('admin_comment_index', ['page' => $request->query->getInt('page', 1)]);
    }

    #[Route('/{id}/delete', name: 'admin_comment_delete', methods: ['POST'])]
    public function delete(Comment $comment, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$comment->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($comment);
            $em->flush();
            $this->addFlash('success', 'Commentaire supprimé.');
        }

        return $this->redirectToRoute('admin_comment_index', ['page' => $request->query->getInt('page', 1)]);
    }
}
