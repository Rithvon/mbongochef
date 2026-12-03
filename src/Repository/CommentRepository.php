<?php

namespace App\Repository;

use App\Entity\Comment;
use App\Pagination\Page;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    public function paginateForAdmin(int $page, int $perPage = 10): Page
    {
        $qb = $this->createQueryBuilder('c')
            ->addSelect('u', 'co')
            ->join('c.user', 'u')
            ->join('c.course', 'co')
            ->orderBy('c.createdAt', 'DESC');

        return Page::fromQueryBuilder($qb, $page, $perPage);
    }
}
