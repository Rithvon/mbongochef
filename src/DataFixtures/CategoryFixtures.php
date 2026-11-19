<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            [
                'name' => 'Plats en sauce',
                'description' => 'Les grands classiques mijotés du Cameroun : Ndolé, Sauce Arachide, Sauce Jaune...',
            ],
            [
                'name' => 'Grillades & Braisés',
                'description' => 'Les secrets des braiseuses de Douala et Yaoundé : Poisson braisé, Soya, Poulet braisé.',
            ],
            [
                'name' => 'Vapeur & Étuvés',
                'description' => 'Les recettes traditionnelles enveloppées dans des feuilles de bananier : Koki, Kondrè, Bobolo.',
            ],
            [
                'name' => 'Accompagnements & Douceurs',
                'description' => 'Miondo, Waterfufu, Beignets Haricots Bouillie (BHB) et jus naturels (Foléré, Gingembre).',
            ],
        ];

        foreach ($categories as $index => $data) {
            $category = new Category();
            $category->setName($data['name']);
            $category->setDescription($data['description']);

            $manager->persist($category);

            // Référence en mémoire pour CourseFixtures
            $this->addReference('category_' . $index, $category);
        }

        $manager->flush();
    }
}