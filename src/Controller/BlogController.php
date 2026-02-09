<?php

namespace App\Controller;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BlogController extends AbstractController
{
    #[Route('/blog', name: 'blog_list')]
    public function list(
        ArticleRepository $articleRepository, 
        CategoryRepository $categoryRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response
    {

        $criteria = [];
        $searchTerm = $request->query->get('q');
        if ($searchTerm) {
            $criteria['title'] = $searchTerm;
        }
        
        $category = $request->query->get('category');
        if ($category) {
            $criteria['category'] = $category;
        }

        $status = $request->query->get('status');
        if ($status) { 
        }
        

        if (!empty($criteria)) {
             $query = $articleRepository->search($criteria);
        } else {
             $query = $articleRepository->createQueryBuilder('a')
                ->select('a', 'c', 'u')
                ->leftJoin('a.category', 'c')
                ->leftJoin('a.author', 'u')
                ->orderBy('a.createdAt', 'DESC')
                ->getQuery();
        }


        $pagination = $paginator->paginate(
            $query, 
            $request->query->getInt('page', 1), 
            9 /*limit per page*/
        );

        return $this->render('blog/index.html.twig', [
            'pagination' => $pagination,
            'categories' => $categoryRepository->findAll()
        ]);
    }

    #[Route('/blog/{id}', name: 'blog_show', requirements: ['id' => '\d+'])]
    public function show(Article $article): Response
    {

        return $this->render('blog/show.html.twig', [
            'post' => $article
        ]);
    }
}
