<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ArticleRepository;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ArticleRepository $ArticleRepository): Response
    {
        $articles = $ArticleRepository -> getAtricles();
        return $this->render('pages/home/index.html.twig', [
            'controller_name' => 'HomeController',
            "articles" => $articles
        ]);
    }
}
