<?php

namespace App\Repository;

use App\Entity\User;
use App\Pagination\Page;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function paginate(int $page, int $perPage = 10): Page
    {
        $qb = $this->createQueryBuilder('u')->orderBy('u.createdAt', 'DESC');

        return Page::fromQueryBuilder($qb, $page, $perPage);
    }

    /**
     * Les administrateurs actifs (pour la liste déroulante du formulaire de contact).
     * Les rôles sont stockés en JSON : on filtre avec LIKE.
     */
    public function adminsQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.roles LIKE :role')
            ->andWhere('u.isDisabled = false')
            ->setParameter('role', '%"ROLE_ADMIN"%')
            ->orderBy('u.lastName', 'ASC');
    }
}
