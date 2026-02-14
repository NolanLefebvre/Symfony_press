<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategoryController extends AbstractController
{

    #[Route('/category', name: 'app_allCategory')]
public function index(CategoryRepository $categoryRepository): Response
{
    $categories = $categoryRepository->findAll();

    return $this->render('pages/category/showCategory.html.twig', [
        'controller_name' => 'CategoryController',
        'categories' => $categories,
    ]);
}


    #[Route('/category/{id}', name: 'app_category')]
    public function showArticle(ArticleRepository $articleRepository, int $id): Response
    {
        $articles = $articleRepository->getArticlesByCategoryId($id);

        return $this->render('pages/category/show.html.twig', [
            'controller_name' => 'ArticleCategoryController',
            'articles' => $articles,
        ]);
    }
}
