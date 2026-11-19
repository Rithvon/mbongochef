<?php

namespace App\DataFixtures;

use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LevelFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Les 3 niveaux de difficulté pour nos cours de cuisine camerounaise
        $levels = [
            ['name' => 'Débutant', 'prerequisite' => 'Aucune expérience requise, juste l’envie d’apprendre !'],
            ['name' => 'Intermédiaire', 'prerequisite' => 'Connaître les bases de la découpe et de la cuisson mijotée.'],
            ['name' => 'Chef Confirmé', 'prerequisite' => 'Maîtrise des épices traditionnelles et des cuissons longues.'],
        ];

        foreach ($levels as $index => $data) {
            $level = new Level();
            $level->setName($data['name']);
            $level->setPrerequisite($data['prerequisite']);

            $manager->persist($level);

            // On garde une référence en mémoire pour lier les formations plus tard !
            $this->addReference('level_' . $index, $level);
        }

        $manager->flush();
    }
}