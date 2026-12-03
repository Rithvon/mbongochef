<?php

namespace App\Controller\Admin;

use App\Entity\News;
use App\Form\NewsType;
use App\Repository\NewsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/news')]
#[IsGranted('ROLE_ADMIN')]
final class AdminNewsController extends AbstractController
{
    #[Route('', name: 'admin_news_index', methods: ['GET'])]
    public function index(Request $request, NewsRepository $repository): Response
    {
        return $this->render('admin/news/index.html.twig', [
            'page' => $repository->paginate($request->query->getInt('page', 1), 10),
        ]);
    }

    #[Route('/new', name: 'admin_news_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'admin_news_edit', methods: ['GET', 'POST'])]
    public function form(Request $request, EntityManagerInterface $em, ?News $news = null): Response
    {
        $isNew = null === $news;
        $news ??= new News();
        $form = $this->createForm(NewsType::class, $news);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$isNew) {
                $news->setUpdatedAt(new \DateTimeImmutable());
            }
            $em->persist($news);
            $em->flush();
            $this->addFlash('success', $isNew ? 'Actualité publiée.' : 'Actualité modifiée.');

            return $this->redirectToRoute('admin_news_index');
        }

        return $this->render('admin/news/form.html.twig', ['form' => $form, 'news' => $news, 'isNew' => $isNew]);
    }

    #[Route('/{id}/delete', name: 'admin_news_delete', methods: ['POST'])]
    public function delete(News $news, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$news->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($news);
            $em->flush();
            $this->addFlash('success', 'Actualité supprimée.');
        }

        return $this->redirectToRoute('admin_news_index');
    }
}
