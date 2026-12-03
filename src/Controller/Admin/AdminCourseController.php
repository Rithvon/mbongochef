<?php

namespace App\Controller\Admin;

use App\Entity\Course;
use App\Form\CourseType;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/courses')]
#[IsGranted('ROLE_ADMIN')]
final class AdminCourseController extends AbstractController
{
    #[Route('', name: 'admin_course_index', methods: ['GET'])]
    public function index(CourseRepository $repository): Response
    {
        return $this->render('admin/course/index.html.twig', ['courses' => $repository->findAllForAdmin()]);
    }

    #[Route('/new', name: 'admin_course_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $course = new Course();
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($course);
            $em->flush();
            $this->addFlash('success', 'La formation « '.$course->getName().' » a été créée.');

            return $this->redirectToRoute('admin_course_index');
        }

        return $this->render('admin/course/form.html.twig', ['form' => $form, 'course' => $course]);
    }

    #[Route('/{id}/edit', name: 'admin_course_edit', methods: ['GET', 'POST'])]
    public function edit(Course $course, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $course->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();
            $this->addFlash('success', 'La formation a été modifiée.');

            return $this->redirectToRoute('admin_course_index');
        }

        return $this->render('admin/course/form.html.twig', ['form' => $form, 'course' => $course]);
    }

    #[Route('/{id}/toggle', name: 'admin_course_toggle', methods: ['POST'])]
    public function toggle(Course $course, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('toggle'.$course->getId(), $request->getPayload()->getString('_token'))) {
            $course->setIsPublished(!$course->isPublished());
            $em->flush();
            $this->addFlash('success', $course->isPublished() ? 'Formation affichée sur le site.' : 'Formation masquée.');
        }

        return $this->redirectToRoute('admin_course_index');
    }

    #[Route('/{id}/delete', name: 'admin_course_delete', methods: ['POST'])]
    public function delete(Course $course, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$course->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($course);
            $em->flush();
            $this->addFlash('success', 'La formation a été supprimée.');
        }

        return $this->redirectToRoute('admin_course_index');
    }
}
