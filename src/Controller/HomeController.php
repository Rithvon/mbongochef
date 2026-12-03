<?php

namespace App\Controller;

use App\Repository\CourseRepository;
use App\Repository\NewsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(CourseRepository $courseRepository, NewsRepository $newsRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'courses' => $courseRepository->findLatestPublished(4),
            'news' => $newsRepository->findLatest(4),
        ]);
    }
}
