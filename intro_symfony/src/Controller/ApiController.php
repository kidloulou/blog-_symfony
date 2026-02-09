<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class ApiController extends AbstractController
{
    #[Route('/api/posts', name: 'api_posts_list', methods: ['GET'])]
    public function list(ArticleRepository $repository): JsonResponse
    {
     
        
        $articles = $repository->findAll();
        $data = [];
        
        foreach ($articles as $article) {
            $data[] = [
                'id' => $article->getId(),
                'title' => $article->getTitle(),
                'content' => $article->getContent(),
                'publishedAt' => $article->getCreatedAt()->format('c'),
                'author' => $article->getAuthor() ? $article->getAuthor()->getUsername() : 'Anonyme',
                'category' => $article->getCategory() ? $article->getCategory()->getName() : null,
            ];
        }

        return $this->json($data);
    }

    #[Route('/api/posts/{id}', name: 'api_posts_show', methods: ['GET'])]
    public function show(int $id, ArticleRepository $repository): JsonResponse
    {
        $article = $repository->find($id);

        if (!$article) {
            return $this->json(['error' => 'Post not found'], 404);
        }

        $data = [
            'id' => $article->getId(),
            'title' => $article->getTitle(),
            'content' => $article->getContent(),
            'publishedAt' => $article->getCreatedAt()->format('c'),
             'author' => $article->getAuthor() ? $article->getAuthor()->getUsername() : 'Anonyme',
        ];

        return $this->json($data);
    }
}
