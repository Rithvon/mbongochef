<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    // On injecte le service officiel de Symfony pour chiffrer (hasher) les mots de passe !
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // 1. Ton compte ADMINISTRATEUR principal
        $admin = new User();
        $admin->setEmail('admin@mbongochef.cm');
        $admin->setFirstName('Chef');
        $admin->setLastName('Mbongo');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'password'));
        $admin->setImage('010m.jpg');
        $admin->setCreatedAt(new \DateTimeImmutable());
        $admin->setIsDisabled(false);

        $manager->persist($admin);

        // 2. Un compte MEMBRE de test facile à retenir
        $member = new User();
        $member->setEmail('membre@mbongochef.cm');
        $member->setFirstName('Amina');
        $member->setLastName('Ngo');
        $member->setRoles(['ROLE_USER']);
        $member->setPassword($this->hasher->hashPassword($member, 'password'));
        $member->setImage('011f.jpg');
        $member->setCreatedAt(new \DateTimeImmutable());
        $member->setIsDisabled(false);

        $manager->persist($member);
        $this->addReference('user_0', $member);

        // 3. 15 élèves générés aléatoirement avec Faker
        for ($i = 1; $i <= 15; $i++) {
            $user = new User();
            $gender = $faker->randomElement(['male', 'female']);

            $user->setEmail($faker->unique()->safeEmail());
            $user->setFirstName($faker->firstName($gender));
            $user->setLastName($faker->lastName());
            $user->setRoles(['ROLE_USER']);
            $user->setPassword($this->hasher->hashPassword($user, 'password'));
            
            // Génère un nom de fichier avatar du type "012m.jpg" ou "013f.jpg"
            $num = str_pad((string) ($i + 11), 3, '0', STR_PAD_LEFT);
            $user->setImage($num . ($gender === 'male' ? 'm' : 'f') . '.jpg');

            $user->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-6 months', 'now')));
            $user->setIsDisabled(false);

            $manager->persist($user);

            // On garde la référence pour leur faire poster des commentaires ensuite !
            $this->addReference('user_' . $i, $user);
        }

        $manager->flush();
    }
}