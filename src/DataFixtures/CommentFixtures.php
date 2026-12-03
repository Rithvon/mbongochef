<?php

namespace App\DataFixtures;

use App\Entity\Comment;
use App\Entity\Course;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class CommentFixtures extends Fixture implements DependentFixtureInterface
{
    private const array TEXTS = [
        5 => ['Excellente formation, mon ndolé n\'a jamais été aussi bon !', 'Le chef explique très bien chaque étape. Je recommande à 100 %.', 'Toute ma famille a adoré le résultat. Merci !'],
        4 => ['Très bonne formation, quelques passages un peu rapides.', 'Recettes claires et bien expliquées, j\'aurais aimé plus d\'astuces sur les épices.', 'Très bon rapport qualité-prix.'],
        3 => ['Correct, mais il faut déjà avoir quelques bases.', 'Bonne formation dans l\'ensemble, le programme PDF pourrait être plus détaillé.'],
        2 => ['Un peu déçu, certaines étapes ne sont pas assez détaillées.'],
    ];

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Pour chaque formation publiée, quelques utilisateurs différents laissent un avis
        for ($c = 0; $c <= 4; ++$c) {
            $course = $this->getReference('course_'.$c, Course::class);
            $userIds = $faker->randomElements(range(0, 15), $faker->numberBetween(2, 5));

            foreach ($userIds as $u) {
                $rating = $faker->randomElement([5, 5, 4, 4, 3, 2]);
                $comment = (new Comment())
                    ->setCourse($course)
                    ->setUser($this->getReference('user_'.$u, User::class))
                    ->setRating($rating)
                    ->setContent($faker->randomElement(self::TEXTS[$rating]))
                    ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-2 months')));
                $manager->persist($comment);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [CourseFixtures::class, UserFixtures::class];
    }
}
