<?php

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Course;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Course>
 */
class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Course::class);
    }

    /** @return Course[] Les X dernières formations publiées */
    public function findLatestPublished(int $limit = 4): array
    {
        return $this->createQueryBuilder('c')
            ->addSelect('cat', 'l')
            ->join('c.category', 'cat')
            ->join('c.level', 'l')
            ->andWhere('c.isPublished = true')
            ->orderBy('c.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /** @return Course[] Formations publiées, éventuellement filtrées par catégorie */
    public function findPublished(?Category $category = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->addSelect('cat', 'l')
            ->join('c.category', 'cat')
            ->join('c.level', 'l')
            ->andWhere('c.isPublished = true')
            ->orderBy('c.createdAt', 'DESC');

        if ($category) {
            $qb->andWhere('c.category = :category')->setParameter('category', $category);
        }

        return $qb->getQuery()->getResult();
    }

    /** @return Course[] Toutes les formations pour l'administration */
    public function findAllForAdmin(): array
    {
        return $this->createQueryBuilder('c')
            ->addSelect('cat', 'l')
            ->join('c.category', 'cat')
            ->join('c.level', 'l')
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
