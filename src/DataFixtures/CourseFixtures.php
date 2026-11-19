<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\String\Slugger\SluggerInterface;

class CourseFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private SluggerInterface $slugger)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Liste de vraies formations de cuisine camerounaise pour Mbongo Chef
        $courses = [
            [
                'name' => 'Maîtriser le Ndolé Royal aux crevettes et viande',
                'smallDescription' => 'Apprenez à laver le ndolé sans amertume et à réussir la friture parfumée.',
                'duration' => '2h 30',
                'price' => '49.90',
                'image' => 'ndole.jpg',
                'category' => 'category_0', // Plats en sauce
                'level' => 'level_1',       // Intermédiaire
                'isPublished' => true,
            ],
            [
                'name' => 'Le secret du véritable Poulet DG',
                'smallDescription' => 'La recette festive emblématique de Douala et Yaoundé avec plantains mûrs dorés.',
                'duration' => '1h 45',
                'price' => '39.00',
                'image' => 'poulet-dg.jpg',
                'category' => 'category_0', // Plats en sauce
                'level' => 'level_0',       // Débutant
                'isPublished' => true,
            ],
            [
                'name' => 'Poisson braisé de Kribi & ses épices secrètes',
                'smallDescription' => 'Préparez la marinade au djansan, pébè et rondelles comme sur la plage de Kribi.',
                'duration' => '2h 00',
                'price' => '45.00',
                'image' => 'poisson-braise.jpg',
                'category' => 'category_1', // Grillades & Braisés
                'level' => 'level_1',       // Intermédiaire
                'isPublished' => true,
            ],
            [
                'name' => 'Le Koki traditionnel dans ses feuilles de bananier',
                'smallDescription' => 'Techniques de pilage des haricots koki, dosage de l’huile rouge et pliage.',
                'duration' => '3h 00',
                'price' => '55.00',
                'image' => 'koki.jpg',
                'category' => 'category_2', // Vapeur & Étuvés
                'level' => 'level_2',       // Chef Confirmé
                'isPublished' => true,
            ],
            [
                'name' => 'Beignets Haricots Bouillie (BHB) croustillants',
                'smallDescription' => 'Le petit-déjeuner roi du Cameroun : pâte levée légère et haricots rouges mijotés.',
                'duration' => '1h 30',
                'price' => '29.00',
                'image' => 'bhb.jpg',
                'category' => 'category_3', // Accompagnements & Douceurs
                'level' => 'level_0',       // Débutant
                'isPublished' => true,
            ],
            [
                'name' => 'Eru & Waterfufu du Sud-Ouest (Brouillon)',
                'smallDescription' => 'Atelier en préparation sur la cuisson traditionnelle de l’eru et du manioc fermenté.',
                'duration' => '2h 15',
                'price' => '42.00',
                'image' => 'eru.jpg',
                'category' => 'category_0',
                'level' => 'level_2',
                'isPublished' => false, // Permettra de tester le filtre des cours non publiés !
            ],
        ];

        foreach ($courses as $index => $data) {
            $course = new Course();
            $course->setName($data['name']);
            $course->setSmallDescription($data['smallDescription']);
            $course->setFullDescription($faker->paragraphs(4, true));
            $course->setDuration($data['duration']);
            $course->setPrice($data['price']);
            $course->setImage($data['image']);
            $course->setIsPublished($data['isPublished']);
            
            // Génération automatique d'un slug propre à partir du titre
            $slug = $this->slugger->slug($data['name'])->lower();
            $course->setSlug($slug);

            $course->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-3 months', 'now')));

            // Liaison avec Category et Level via les références créées précédemment
            $course->setCategory($this->getReference($data['category'], Category::class));
            $course->setLevel($this->getReference($data['level'], Level::class));

            $manager->persist($course);

            // On garde la référence pour y accrocher des commentaires ensuite !
            $this->addReference('course_' . $index, $course);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
            LevelFixtures::class,
        ];
    }
}