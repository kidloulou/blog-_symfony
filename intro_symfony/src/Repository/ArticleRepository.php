<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    // Mini-Exo 25: findPublished
    public function findPublished(): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.status = :status')
            ->setParameter('status', 'published')
            ->getQuery()
            ->getResult();
    }

    // Mini-Exo 25: findRecent
    public function findRecent(): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.createdAt', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();
    }

    // Mini-Exo 28: findByCategory
    public function findByCategory(int $categoryId): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.category', 'c')
            ->andWhere('c.id = :categoryId')
            ->setParameter('categoryId', $categoryId)
            ->getQuery()
            ->getResult();
    }

    // Mini-Exo 28: findByAuthor
    public function findByAuthor(int $userId): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.author', 'u')
            ->andWhere('u.id = :userId')
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getResult();
    }

    // Mini-Exo 31 & 46: Search
    public function search(array $criteria): array
    {
        $qb = $this->createQueryBuilder('a')
            // Mini-Exo 32: Optimisation JOIN FETCH
            ->select('a', 'c', 'u')
            ->leftJoin('a.category', 'c')
            ->leftJoin('a.author', 'u');

        if (!empty($criteria['title'])) {
            $qb->andWhere('a.title LIKE :title')
               ->setParameter('title', '%' . $criteria['title'] . '%');
        }

        if (!empty($criteria['category'])) {
            $qb->andWhere('c.id = :categoryId')
               ->setParameter('categoryId', $criteria['category']);
        }
        
        if (!empty($criteria['status'])) {
            $qb->andWhere('a.status = :status')
               ->setParameter('status', $criteria['status']);
        } else {
            // Default behaviour: show only published if not specified? 
            // Or show all? Let's show all for now or maybe only published for blog?
            // The prompt says "Checkbox pour afficher uniquement les articles publiés ou inclure les brouillons"
            // So if checkbox check -> show all or specifc?
            // Let's assume frontend passes status='published' by default or empty.
        }

        $order = $criteria['order'] ?? 'DESC';
        $qb->orderBy('a.createdAt', $order);

        return $qb->getQuery()->getResult();
    }
}
