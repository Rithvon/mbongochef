<?php

namespace App\EventListener;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

/**
 * Enregistre la date de dernière connexion de l'utilisateur.
 */
final class LoginListener
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[AsEventListener]
    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
        if ($user instanceof User) {
            $user->setLastLogAt(new \DateTimeImmutable());
            $this->em->flush();
        }
    }
}
