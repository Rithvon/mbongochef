<?php

namespace App\Controller\Admin;

use App\Repository\CategoryRepository;
use App\Repository\CommentRepository;
use App\Repository\CourseRepository;
use App\Repository\NewsRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
final class AdminDashboardController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(
        CourseRepository $courses,
        CategoryRepository $categories,
        UserRepository $users,
        CommentRepository $comments,
        NewsRepository $news,
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'stats' => [
                ['label' => 'Formations', 'value' => $courses->count([]), 'route' => 'admin_course_index', 'icon' => '🍲'],
                ['label' => 'Catégories', 'value' => $categories->count([]), 'route' => 'admin_category_index', 'icon' => '🗂️'],
                ['label' => 'Utilisateurs', 'value' => $users->count([]), 'route' => 'admin_user_index', 'icon' => '👥'],
                ['label' => 'Commentaires', 'value' => $comments->count([]), 'route' => 'admin_comment_index', 'icon' => '💬'],
                ['label' => 'Actualités', 'value' => $news->count([]), 'route' => 'admin_news_index', 'icon' => '📰'],
            ],
            'latestComments' => $comments->findBy([], ['createdAt' => 'DESC'], 5),
        ]);
    }
}
