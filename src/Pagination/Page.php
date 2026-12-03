<?php

namespace App\Pagination;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;

/**
 * Pagination simple basée sur le Paginator de Doctrine.
 * Contient les éléments de la page courante et les infos utiles pour Twig.
 */
final class Page
{
    /** @param list<object> $items */
    private function __construct(
        public readonly array $items,
        public readonly int $current,
        public readonly int $perPage,
        public readonly int $total,
    ) {
    }

    public static function fromQueryBuilder(QueryBuilder $qb, int $page, int $perPage): self
    {
        $page = max(1, $page);
        $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage);
        $paginator = new Paginator($qb);
        $total = count($paginator);

        return new self(iterator_to_array($paginator), $page, $perPage, $total);
    }

    public function getPages(): int
    {
        return max(1, (int) ceil($this->total / $this->perPage));
    }

    public function hasPrevious(): bool
    {
        return $this->current > 1;
    }

    public function hasNext(): bool
    {
        return $this->current < $this->getPages();
    }
}
