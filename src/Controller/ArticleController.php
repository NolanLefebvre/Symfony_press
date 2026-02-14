<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\AsciiSlugger;

final class ArticleController extends AbstractController
{

     #[Route('/article/{slug}', name: 'app_article')]
    public function index(ArticleRepository $ArticleRepository,$slug): Response
    {
        $articles = $ArticleRepository -> getAtriclesBySlug($slug);
        return $this->render('pages/article/show.html.twig', [
            'controller_name' => 'ArticleController',
            "articles" => $articles
        ]);
    }

     #[Route('/article/user/{id}', name: 'app_Myarticle')]
    public function myArticles(ArticleRepository $articleRepository): Response
    {
    $userId = $this->getUser()->getId();
    $articles = $articleRepository->getArticlesByUserId($userId);

    return $this->render('pages/article/user_articles.html.twig', [
        'articles' => $articles,
    ]);
    }

    #[Route('/admin/article',name: 'app_article_index', methods: ['GET'])]
    public function indexGET(ArticleRepository $articleRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    }

    #[Route('/admin/article/new', name: 'app_article_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);
        $slugger = new AsciiSlugger();
        $userId = $this->getUser();
        if ($form->isSubmitted() && $form->isValid()) {
            $slug = $slugger->slug($form->get('title')->getData())->lower();
            $article->setSlug($slug);
            $article->setCreatedAt(new \DateTime());
            $article->setUser($userId);
            $entityManager->persist($article);
            $entityManager->flush();

            return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article/new.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

    #[Route('/admin/article/{id}', name: 'app_article_show', methods: ['GET'])]
    public function show(Article $article): Response
    {
        return $this->render('article/show.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/admin/article/{id}/edit', name: 'app_article_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article/edit.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

    #[Route('/admin/article/{id}', name: 'app_article_delete', methods: ['POST'])]
    public function delete(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$article->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($article);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/delete/article/{id}', name: 'app_Myarticle_delete', methods: ['POST'])]
    public function deleteMyArticle(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$article->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($article);
            $entityManager->flush();
        }
        $userId = $this->getUser()->getId();
        return $this->redirectToRoute('app_Myarticle', ["id"=>$userId], Response::HTTP_SEE_OTHER);
    }

    #[Route('/user/article/new', name: 'app_myarticle_new', methods: ['GET', 'POST'])]
    public function newMyArticle(Request $request, EntityManagerInterface $entityManager): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);
        $slugger = new AsciiSlugger();
        $userId = $this->getUser();
        if ($form->isSubmitted() && $form->isValid()) {
            $slug = $slugger->slug($form->get('title')->getData())->lower();
            $article->setSlug($slug);
            $article->setCreatedAt(new \DateTime());
            $article->setUser($userId);
            $entityManager->persist($article);
            $entityManager->flush();

            return $this->redirectToRoute('app_home', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pages/article/createArticle.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

    #[Route('/article/{id}/edit', name: 'app_Myarticle_edit', methods: ['GET', 'POST'])]
public function Myedit(Request $request,Article $article,EntityManagerInterface $entityManager): Response
{
    if ($article->getUser() !== $this->getUser()) {
        throw $this->createAccessDeniedException();
    }
    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $slugger = new \Symfony\Component\String\Slugger\AsciiSlugger();
        $slug = $slugger->slug($article->getTitle())->lower();
        $article->setSlug($slug);
        $entityManager->flush();
        return $this->redirectToRoute('app_Myarticle', [
            'id' => $this->getUser()->getId(),
        ]);
    }
    return $this->render('pages/article/edit.html.twig', [
        'article' => $article,
        'form' => $form->createView(),
    ]);
}

}


