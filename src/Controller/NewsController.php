<?php

namespace App\Controller;

use App\Repository\NewsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NewsController extends AbstractController
{
    #[Route('/news', name: 'app_news')]
    public function index(Request $request, NewsRepository $newsRepository): Response
    {
        return $this->render('news/index.html.twig', [
            'page' => $newsRepository->paginate($request->query->getInt('page', 1), 6),
        ]);
    }
}
