<?php

namespace App\DataFixtures;

use App\Entity\News;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class NewsFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $news = [
            ['Ouverture de la session de printemps', 'Les inscriptions pour la session de printemps sont ouvertes ! Au programme : ndolé, poulet DG et koki, avec des chefs passionnés venus de Douala et de Bafoussam. Les places sont limitées, ne tardez pas.'],
            ['Nouveau module : les épices du Cameroun', 'Djansan, pèbè, mbongo, rondelles, poivre de Penja… Découvrez notre nouveau module consacré aux épices qui font l\'identité de la cuisine camerounaise, avec des conseils pour les trouver en Europe.'],
            ['Atelier en direct : le poisson braisé', 'Samedi prochain, notre chef vous propose un atelier en direct autour du poisson braisé façon Kribi. Préparez votre marinade, on s\'occupe du reste ! Le replay sera disponible pour tous les inscrits.'],
            ['Mbongo Chef fête ses 1000 élèves', 'Grâce à vous, plus de mille apprenants ont suivi au moins une formation sur Mbongo Chef. Merci pour vos retours, vos photos de plats et vos commentaires qui nous aident à améliorer chaque cours.'],
            ['Où acheter ses feuilles de ndolé en Belgique ?', 'Vous êtes nombreux à nous poser la question. Nous avons rassemblé une liste d\'épiceries africaines à Bruxelles, Liège et Namur où trouver des feuilles de ndolé fraîches ou séchées, ainsi que du plantain mûr.'],
            ['Le BHB, roi du petit-déjeuner', 'Beignets, haricots, bouillie : le BHB est une institution au Cameroun. Notre formation débutant vous apprend à réussir une pâte bien levée et des haricots fondants. Idéal pour commencer !'],
            ['Concours photo : votre plus beau koki', 'Envoyez-nous la photo de votre koki réalisé grâce à nos cours. Les trois plus belles réalisations gagneront une formation au choix. Le règlement complet est disponible sur demande via la page contact.'],
            ['Nouvelle catégorie à venir', 'Nous préparons une série de formations autour des jus et douceurs camerounais : foléré, jus de gingembre, puff-puff et plus encore. Restez connectés pour la date de sortie.'],
        ];

        $date = new \DateTimeImmutable('-60 days');
        foreach ($news as [$title, $content]) {
            $item = (new News())
                ->setName($title)
                ->setContent($content."\n\n".'Toute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !')
                ->setImage('news-'.(new \Symfony\Component\String\Slugger\AsciiSlugger())->slug($title)->lower().'.jpg')
                ->setCreatedAt($date);
            $manager->persist($item);
            $date = $date->modify('+7 days');
        }

        $manager->flush();
    }
}
