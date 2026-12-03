<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Course;
use App\Entity\User;
use App\Form\CommentType;
use App\Repository\CategoryRepository;
use App\Repository\CommentRepository;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CourseController extends AbstractController
{
    #[Route('/courses', name: 'app_course')]
    public function index(Request $request, CourseRepository $courseRepository, CategoryRepository $categoryRepository): Response
    {
        // Filtre facultatif : /courses?category=slug-de-la-categorie
        $current = null;
        if ($slug = $request->query->getString('category')) {
            $current = $categoryRepository->findOneBy(['slug' => $slug]);
        }

        return $this->render('course/index.html.twig', [
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']),
            'courses' => $courseRepository->findPublished($current),
            'currentCategory' => $current,
        ]);
    }

    #[Route('/course/{slug}', name: 'app_course_show', methods: ['GET', 'POST'])]
    public function show(
        #[MapEntity(mapping: ['slug' => 'slug'])] Course $course,
        Request $request,
        CommentRepository $commentRepository,
        EntityManagerInterface $em,
    ): Response {
        // Une formation masquée n'est visible que par un admin
        if (!$course->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException('Formation introuvable.');
        }

        /** @var User|null $user */
        $user = $this->getUser();
        $commentForm = null;
        $myComment = null;

        if ($user) {
            // Un membre ne peut poster qu'un seul commentaire par formation :
            // s'il en a déjà un, le formulaire sert à le modifier.
            $myComment = $commentRepository->findOneBy(['user' => $user, 'course' => $course]);
            $comment = $myComment ?? (new Comment())->setUser($user)->setCourse($course);

            $form = $this->createForm(CommentType::class, $comment);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $isNew = null === $comment->getId();
                if (!$isNew) {
                    $comment->setCreatedAt(new \DateTimeImmutable());
                }
                $em->persist($comment);
                $em->flush();

                if (!$comment->isActive()) {
                    $this->addFlash('info', 'Votre commentaire a été modifié. Il sera de nouveau visible après validation par un administrateur.');
                } else {
                    $this->addFlash('success', $isNew ? 'Merci ! Votre commentaire a été publié.' : 'Votre commentaire a été modifié.');
                }

                return $this->redirectToRoute('app_course_show', ['slug' => $course->getSlug(), '_fragment' => 'comments']);
            }

            $commentForm = $form;
        }

        return $this->render('course/show.html.twig', [
            'course' => $course,
            'commentForm' => $commentForm,
            'myComment' => $myComment,
            'openComments' => $commentForm?->isSubmitted() ?? false,
        ]);
    }
}
