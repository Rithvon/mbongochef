<?php

namespace App\Repository;

use App\Entity\News;
use App\Pagination\Page;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<News>
 */
class NewsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, News::class);
    }

    /** @return News[] */
    public function findLatest(int $limit = 4): array
    {
        return $this->findBy([], ['createdAt' => 'DESC'], $limit);
    }

    public function paginate(int $page, int $perPage = 6): Page
    {
        $qb = $this->createQueryBuilder('n')->orderBy('n.createdAt', 'DESC');

        return Page::fromQueryBuilder($qb, $page, $perPage);
    }
}
