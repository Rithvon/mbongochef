-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 03 déc. 2026 à 06:19
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `mbongo_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_64C19C15E237E06` (`name`),
  UNIQUE KEY `UNIQ_64C19C1989D9B62` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `category`
--

INSERT INTO `category` (`id`, `name`, `slug`, `description`, `image`, `updated_at`) VALUES
(1, 'Plats en sauce', 'plats-en-sauce', 'Les grands classiques mijotés du Cameroun : Ndolé, Sauce Arachide, Sauce Jaune...', 'mijotes-6b102c18c5706121249332.jpg', '2026-12-02 14:32:56'),
(2, 'Grillades & Braisés', 'grillades-braises', 'Les secrets des braiseuses de Douala et Yaoundé : Poisson braisé, Soya, Poulet braisé.', 'grillade-6b102bd020078999628089.jpg', '2026-12-02 14:31:44'),
(3, 'Vapeur & Étuvés', 'vapeur-etuves', 'Les recettes traditionnelles enveloppées dans des feuilles de bananier : Koki, Kondrè, Bobolo.', 'evapes-6b102c721876f483256647.jpg', '2026-12-02 14:34:26'),
(4, 'Accompagnements & Douceurs', 'accompagnements-douceurs', 'Miondo, Waterfufu, Beignets Haricots Bouillie (BHB) et jus naturels (Foléré, Gingembre).', 'douceurs-6b1028d651035690788803.jpg', '2026-12-02 14:19:02');

-- --------------------------------------------------------

--
-- Structure de la table `comment`
--

DROP TABLE IF EXISTS `comment`;
CREATE TABLE IF NOT EXISTS `comment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` smallint NOT NULL,
  `created_at` datetime NOT NULL,
  `is_active` tinyint NOT NULL,
  `course_id` int NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_USER_COURSE` (`user_id`,`course_id`),
  KEY `IDX_9474526C591CC992` (`course_id`),
  KEY `IDX_9474526CA76ED395` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `comment`
--

INSERT INTO `comment` (`id`, `content`, `rating`, `created_at`, `is_active`, `course_id`, `user_id`) VALUES
(1, 'Correct, mais il faut déjà avoir quelques bases.', 3, '2026-10-10 18:09:59', 1, 1, 10),
(2, 'Un peu déçu, certaines étapes ne sont pas assez détaillées.', 2, '2026-11-17 15:32:49', 1, 1, 4),
(3, 'Le chef explique très bien chaque étape. Je recommande à 100 %.', 5, '2026-10-14 11:37:13', 1, 1, 12),
(4, 'Le chef explique très bien chaque étape. Je recommande à 100 %.', 5, '2026-09-24 18:34:35', 1, 1, 15),
(5, 'Très bon rapport qualité-prix.', 4, '2026-11-10 15:39:16', 1, 2, 10),
(6, 'Toute ma famille a adoré le résultat. Merci !', 5, '2026-10-25 23:13:18', 1, 2, 16),
(7, 'Un peu déçu, certaines étapes ne sont pas assez détaillées.', 2, '2026-10-25 13:32:11', 1, 3, 9),
(8, 'Très bon rapport qualité-prix.', 4, '2026-10-29 01:28:30', 1, 3, 17),
(9, 'Très bon rapport qualité-prix.', 4, '2026-10-16 19:50:44', 1, 4, 6),
(10, 'Un peu déçu, certaines étapes ne sont pas assez détaillées.', 2, '2026-10-25 01:11:00', 1, 4, 7),
(11, 'Très bonne formation, quelques passages un peu rapides.', 4, '2026-11-07 00:22:59', 1, 5, 9),
(12, 'Correct, mais il faut déjà avoir quelques bases.', 3, '2026-10-01 19:47:11', 1, 5, 11);

-- --------------------------------------------------------

--
-- Structure de la table `course`
--

DROP TABLE IF EXISTS `course`;
CREATE TABLE IF NOT EXISTS `course` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `small_description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `slug` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(6,2) NOT NULL,
  `is_published` tinyint NOT NULL,
  `category_id` int NOT NULL,
  `level_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_169E6FB95E237E06` (`name`),
  UNIQUE KEY `UNIQ_169E6FB9989D9B62` (`slug`),
  KEY `IDX_169E6FB912469DE2` (`category_id`),
  KEY `IDX_169E6FB95FB14BA7` (`level_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `course`
--

INSERT INTO `course` (`id`, `name`, `small_description`, `full_description`, `duration`, `created_at`, `updated_at`, `slug`, `image`, `program`, `price`, `is_published`, `category_id`, `level_id`) VALUES
(1, 'Maîtriser le Ndolé Royal aux crevettes et viande', 'Le plat national du Cameroun : des feuilles de ndolé lavées sans amertume, une crème d\'arachides, des crevettes et de la viande. Un grand classique de Douala, expliqué pas à pas.', 'Plat emblématique de la cuisine camerounaise, le ndolé associe des feuilles amères soigneusement lavées à une crème d\'arachides fraîches, de la viande et des crevettes. Dans cette formation, vous apprendrez à laver et à presser les feuilles pour en retirer l\'amertume, à cuire et à mixer les arachides, et à frire l\'oignon et les crevettes pour la touche finale. On vous montrera aussi les accompagnements traditionnels : plantains, miondo ou bâtons de manioc.', '2h 30', '2026-09-26 13:10:16', '2026-12-02 14:38:17', 'maitriser-le-ndole-royal-aux-crevettes-et-viande', 'le-ndole-plat-mythique-camerounais-6b10256080e7b175354552.jpg', NULL, 49.90, 1, 1, 2),
(2, 'Le secret du véritable Poulet DG', 'Le plat festif des grandes occasions : du poulet doré, des plantains mûrs frits et des légumes, réunis dans une sauce parfumée. La recette des « Directeurs Généraux », expliquée pas à pas.', 'Né au Cameroun et surnommé le plat des « Directeurs Généraux », le poulet DG est le plat des fêtes par excellence. Dans cette formation, vous apprendrez à mariner le poulet et à le dorer, à frire les plantains mûrs pour qu\'ils restent fondants, et à préparer la sauce aux carottes, haricots verts, poivrons, tomates et épices. Vous découvrirez enfin comment assembler le tout pour obtenir un plat généreux, coloré et digne des plus grands invités.', '1h 45', '2026-10-17 02:41:46', '2026-12-02 14:37:48', 'le-secret-du-veritable-poulet-dg', 'poulet-dg-servi-a-paris-2-6b1024c756e0f958712168.jpg', NULL, 39.00, 1, 1, 1),
(3, 'Poisson braisé de Kribi & ses épices secrètes', 'Le poisson braisé comme dans les rues de Douala : mariné aux épices, grillé à la braise et servi avec du plantain ou du bâton de manioc. Une recette authentique, expliquée pas à pas.', 'Star des soirées camerounaises, le poisson braisé se prépare avec un bar ou un maquereau entier, incisé puis généreusement mariné avec un mélange d\'ail, de gingembre, de céleri, de poireau, de persil, de piment et d\'épices locales. Dans cette formation, vous apprendrez à préparer cette marinade, à maîtriser la cuisson sur la braise pour obtenir une peau croustillante et une chair tendre, et à réaliser la sauce pimentée qui l\'accompagne. Vous découvrirez aussi les accompagnements traditionnels : plantains frits, miondo ou bâton de manioc.', '2h 00', '2026-08-28 18:37:15', '2026-12-02 14:38:53', 'poisson-braise-de-kribi-ses-epices-secretes', 'le-poisson-braise-1-6b102771bc083031094022.jpg', NULL, 45.00, 1, 2, 2),
(4, 'Le Koki traditionnel dans ses feuilles de bananier', 'Le koki, gâteau de haricots pilés à l\'huile rouge, cuit à la vapeur dans des feuilles de bananier. Une recette traditionnelle expliquée pas à pas.', 'Spécialité incontournable du Cameroun, le koki est préparé avec des haricots cornille trempés, épluchés et finement pilés, puis assaisonnés au piment et mélangés à l\'huile de palme. La pâte est ensuite enveloppée dans des feuilles de bananier et cuite lentement à la vapeur. Dans cette formation, vous apprendrez à éplucher et piler les haricots, à doser l\'huile rouge pour obtenir une belle couleur, à plier les feuilles sans fuite et à réussir la cuisson. Vous verrez aussi comment le servir avec du plantain ou du macabo, comme à la maison.', '3h 00', '2026-11-11 00:00:21', '2026-12-02 14:37:20', 'le-koki-traditionnel-dans-ses-feuilles-de-bananier', 'le-koki-01-6b10248c859e6147502666.jpg', NULL, 55.00, 1, 3, 3),
(5, 'Beignets Haricots Bouillie (BHB) croustillants', 'Le petit-déjeuner star du Cameroun : des beignets moelleux, des haricots bien relevés et une bouillie de maïs. Le trio BHB, expliqué pas à pas.', 'Incontournable des rues de Douala et de Yaoundé, le BHB, beignets, haricots, bouillie, est le petit-déjeuner préféré des Camerounais. Dans cette formation, vous apprendrez à préparer une pâte à beignets bien levée et à frire des beignets dorés et légers. Vous cuisinerez aussi des haricots mijotés à l\'huile rouge et aux épices, et une bouillie de maïs onctueuse, pour retrouver chez vous la saveur des matins camerounais.', '1h 30', '2026-08-25 14:44:02', '2026-12-02 14:39:28', 'beignets-haricots-bouillie-bhb-croustillants', 'bhb-6b10285601b13525661269.jpg', NULL, 29.00, 1, 4, 1),
(6, 'Eru & Waterfufu du Sud-Ouest', 'Découvrez l\'eru, plat emblématique du Sud-Ouest, préparé avec ses feuilles, la viande, le poisson fumé et l\'huile rouge, et servi avec un waterfufu bien ferme. Une recette authentique, expliquée pas à pas.', 'Plat emblématique du Sud-Ouest du Cameroun, l\'eru se prépare avec des feuilles d\'eru finement émincées et des feuilles de waterleaf, mijotées avec de la viande, de la peau de bœuf, du poisson fumé, des crevettes séchées et de l\'huile de palme. Dans cette formation, vous apprendrez à choisir et à préparer les feuilles, à doser l\'huile rouge et les épices, et à obtenir la texture fondante qui fait toute la réputation de ce plat. Vous découvrirez aussi comment préparer le waterfufu, une pâte de manioc fermenté qui l\'accompagne traditionnellement. À la fin de l\'atelier, vous saurez cuisiner un eru généreux et authentique, comme à Buea ou à Limbé.', '2h 15', '2026-10-11 10:59:06', '2026-12-02 14:36:51', 'eru-waterfufu-du-sud-ouest', 'water-fufu-and-eru-6b1024f4d4bb2005571317.jpg', NULL, 42.00, 1, 1, 3),
(8, 'Le Mbongo Tchobi, la sauce noire des Bassa', 'La fameuse sauce noire du Cameroun : du poisson mijoté dans une sauce aux épices mbongo grillées. La recette qui a donné son nom à MbongoChef, expliquée pas à pas.', 'Spécialité des peuples Bassa, le mbongo tchobi doit sa couleur noire unique aux épices mbongo grillées puis écrasées. Dans cette formation, vous apprendrez à griller et à piler ces épices, à préparer une sauce épaisse et parfumée, et à y cuire le poisson ou la viande sans les briser. Le plat se sert traditionnellement avec du plantain ou du bâton de manioc.', '2h30', '2026-12-02 14:43:08', '2026-12-02 14:43:09', 'le-mbongo-tchobi-la-sauce-noire-des-bassa', 'le-mbongo-de-machoiron-un-plat-camerounais-6b102e7d2cf90045125394.jpg', NULL, 49.99, 1, 1, 3);

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
CREATE TABLE IF NOT EXISTS `doctrine_migration_versions` (
  `version` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20261121102326', '2026-11-21 10:23:26', 344);

-- --------------------------------------------------------

--
-- Structure de la table `level`
--

DROP TABLE IF EXISTS `level`;
CREATE TABLE IF NOT EXISTS `level` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prerequisite` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_9AEACC135E237E06` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `level`
--

INSERT INTO `level` (`id`, `name`, `prerequisite`) VALUES
(1, 'Débutant', 'Aucune expérience requise, juste l’envie d’apprendre !'),
(2, 'Intermédiaire', 'Connaître les bases de la découpe et de la cuisson mijotée.'),
(3, 'Chef Confirmé', 'Maîtrise des épices traditionnelles et des cuissons longues.');

-- --------------------------------------------------------

--
-- Structure de la table `messenger_messages`
--

DROP TABLE IF EXISTS `messenger_messages`;
CREATE TABLE IF NOT EXISTS `messenger_messages` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `headers` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `news`
--

DROP TABLE IF EXISTS `news`;
CREATE TABLE IF NOT EXISTS `news` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_1DD399505E237E06` (`name`),
  UNIQUE KEY `UNIQ_1DD39950989D9B62` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `news`
--

INSERT INTO `news` (`id`, `name`, `created_at`, `content`, `slug`, `image`, `updated_at`) VALUES
(1, 'Ouverture de la session de printemps', '2026-09-22 10:23:34', 'Les inscriptions pour la session de printemps sont ouvertes ! Au programme : ndolé, poulet DG et koki, avec des chefs passionnés venus de Douala et de Bafoussam. Les places sont limitées, ne tardez pas.\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'ouverture-de-la-session-de-printemps', 'news-ouverture-de-la-session-de-printemps.jpg', NULL),
(2, 'Nouveau module : les épices du Cameroun', '2026-09-29 10:23:34', 'Djansan, pèbè, mbongo, rondelles, poivre de Penja… Découvrez notre nouveau module consacré aux épices qui font l\'identité de la cuisine camerounaise, avec des conseils pour les trouver en Europe.\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'nouveau-module-les-epices-du-cameroun', 'news-nouveau-module-les-epices-du-cameroun.jpg', NULL),
(3, 'Atelier en direct : le poisson braisé', '2026-10-06 10:23:34', 'Samedi prochain, notre chef vous propose un atelier en direct autour du poisson braisé façon Kribi. Préparez votre marinade, on s\'occupe du reste ! Le replay sera disponible pour tous les inscrits.\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'atelier-en-direct-le-poisson-braise', 'news-atelier-en-direct-le-poisson-braise.jpg', NULL),
(4, 'Mbongo Chef fête ses 1000 élèves', '2026-10-13 10:23:34', 'Grâce à vous, plus de mille apprenants ont suivi au moins une formation sur Mbongo Chef. Merci pour vos retours, vos photos de plats et vos commentaires qui nous aident à améliorer chaque cours.\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'mbongo-chef-fete-ses-1000-eleves', 'news-mbongo-chef-fete-ses-1000-eleves.jpg', NULL),
(5, 'Où acheter ses feuilles de ndolé en Belgique ?', '2026-10-20 10:23:34', 'Vous êtes nombreux à nous poser la question. Nous avons rassemblé une liste d\'épiceries africaines à Bruxelles, Liège et Namur où trouver des feuilles de ndolé fraîches ou séchées, ainsi que du plantain mûr.\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'ou-acheter-ses-feuilles-de-ndole-en-belgique', 'news-ou-acheter-ses-feuilles-de-ndole-en-belgique.jpg', NULL),
(6, 'Le BHB, roi du petit-déjeuner', '2026-10-27 10:23:34', 'Beignets, haricots, bouillie : le BHB est une institution au Cameroun. Notre formation débutant vous apprend à réussir une pâte bien levée et des haricots fondants. Idéal pour commencer !\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'le-bhb-roi-du-petit-dejeuner', 'news-le-bhb-roi-du-petit-dejeuner.jpg', NULL),
(7, 'Concours photo : votre plus beau koki', '2026-11-03 10:23:34', 'Envoyez-nous la photo de votre koki réalisé grâce à nos cours. Les trois plus belles réalisations gagneront une formation au choix. Le règlement complet est disponible sur demande via la page contact.\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'concours-photo-votre-plus-beau-koki', 'news-concours-photo-votre-plus-beau-koki.jpg', NULL),
(8, 'Nouvelle catégorie à venir', '2026-11-10 10:23:34', 'Nous préparons une série de formations autour des jus et douceurs camerounais : foléré, jus de gingembre, puff-puff et plus encore. Restez connectés pour la date de sortie.\n\nToute l\'équipe de Mbongo Chef vous souhaite une bonne cuisine !', 'nouvelle-categorie-a-venir', 'news-nouvelle-categorie-a-venir.jpg', NULL),
(9, 'Nouvelle formation : le Ndolé', '2026-12-02 13:50:41', 'Découvrez notre nouvelle formation sur le plat national camerounais !', 'nouvelle-formation-le-ndole', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roles` json NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `last_log_at` datetime DEFAULT NULL,
  `is_disabled` tinyint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_IDENTIFIER_EMAIL` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `email`, `roles`, `password`, `first_name`, `last_name`, `image`, `created_at`, `updated_at`, `last_log_at`, `is_disabled`) VALUES
(1, 'admin@mbongochef.cm', '[\"ROLE_ADMIN\"]', '$2y$13$.aV5BVxlupJv5IZ/kO28ZOlEibpV8PAqYDjFyfRZ6mGqbQ86kYUPS', 'Cheff', 'Mbongo', NULL, '2026-11-21 10:23:27', '2026-12-02 13:35:52', '2026-12-02 12:01:35', 0),
(2, 'formation@mbongochef.cm', '[\"ROLE_ADMIN\"]', '$2y$13$LQALxT8zzCMCz2tC37UCk.eRQFI/3xrg5PVGIoHLmrTToYQzsejK.', 'Grâce', 'Ekambi', NULL, '2026-11-21 10:23:27', NULL, NULL, 0),
(3, 'membre@mbongochef.cm', '[]', '$2y$13$F0HmrwP9OQGFdcgFkqB0xeOkkUtGXjXLVhQIRqooUDoC8thUmXrlK', 'Amina', 'Ngo', NULL, '2026-11-21 10:23:28', NULL, NULL, 0),
(4, 'gilbert61@example.org', '[]', '$2y$13$aolHcR/vQGg8eW3Y0z39FudyrqSigBfqI7h4rhuduUIBBUWnpied6', 'Thierry', 'Laporte', NULL, '2026-07-20 10:10:28', NULL, NULL, 0),
(5, 'traore.emilie@example.net', '[]', '$2y$13$lmKWyaUkLig44iqThzllIeNQvBMSiAZxQaCJ/MpqIo095req75X5m', 'Adèle', 'Camus', NULL, '2026-09-27 05:58:25', NULL, NULL, 0),
(6, 'christine10@example.com', '[]', '$2y$13$WYWtvmQ/DAH/WFZ4CEoN1.urLmd48Ox.jGsj9AcB7OttQ2.HSTM3e', 'Brigitte', 'Jean', NULL, '2026-07-11 01:30:46', NULL, NULL, 0),
(7, 'gaudin.auguste@example.org', '[]', '$2y$13$jog2954qLxWJ5OrSx8b0deAV7eD4X44sQXH6rbIv9uvpLWUipL.1q', 'Élise', 'De Sousa', NULL, '2026-09-10 18:18:44', NULL, NULL, 0),
(8, 'thomas.denis@example.org', '[]', '$2y$13$bG.Z4AJmE4HQcARdRVWXmepb8IM9oR8aER5RqSzuAa4nMJxKsuSsS', 'Guy', 'Rodrigues', NULL, '2026-10-18 16:38:43', NULL, NULL, 0),
(9, 'becker.antoinette@example.com', '[]', '$2y$13$iDZsYyTYBc./PEWC/TNPr.m48xQCECcwLLBLsGgzYquPzxOHVFVT.', 'Roland', 'Hebert', NULL, '2026-09-23 02:39:12', NULL, NULL, 0),
(10, 'lbouchet@example.org', '[]', '$2y$13$OFEF5eW7Ut9ovthcJy46NeAeRHYVNH5pC0c6yru4J.R7FhupHoBji', 'Richard', 'Faure', NULL, '2026-10-19 07:23:05', NULL, NULL, 0),
(11, 'theophile34@example.net', '[]', '$2y$13$.n4/JVlzMRlHzQTyJcKHKOnN9PCF8U7bJMg2HXrXKuwbwPGyefFtG', 'Jacqueline', 'Briand', NULL, '2026-07-31 15:18:27', NULL, NULL, 0),
(12, 'manon36@example.org', '[]', '$2y$13$/qVRthoKcfsWKzZuGkdQxeY.UbSheCFvFU5ZiSxRdHQP0aqk4kbU2', 'Adèle', 'Carre', NULL, '2026-08-17 15:23:37', NULL, NULL, 0),
(13, 'zcamus@example.org', '[]', '$2y$13$BkY4CQt.ySfBm6UXC9Gzqub3elJo9Rmk4A0NQssg.TRBpQUltRgfy', 'Thérèse', 'Letellier', NULL, '2026-07-07 19:00:38', NULL, NULL, 0),
(14, 'marin.caroline@example.com', '[]', '$2y$13$8SYNDe05oF6cSTac1jXUK.ZZie6My9cV1mz7PYAXPS0PIoo80dtZi', 'Élise', 'Chauvin', NULL, '2026-10-04 10:40:24', NULL, NULL, 0),
(15, 'emile.cousin@example.net', '[]', '$2y$13$VCZU7s6/6PBIqoeFstAGteYulwtpKQG1HlV9UH2S.uO7/4AbdZj3K', 'Roland', 'Laporte', NULL, '2026-11-19 23:45:46', NULL, NULL, 0),
(16, 'roger33@example.com', '[]', '$2y$13$8ezZ3b4r1FLpyikJEQk8aeIaRIL6GiQjcx9CVTv2XXraY4VOoIsZy', 'Roland', 'Collet', NULL, '2026-09-29 07:06:50', NULL, NULL, 0),
(17, 'alphonse.collet@example.org', '[]', '$2y$13$MJIRk6woEppkVbVMB8QSKOfZvL85xZKc9/aOvgkpm88sZhCPydwIW', 'Xavier', 'Jacques', NULL, '2026-07-19 03:22:58', NULL, NULL, 0),
(18, 'philippine28@example.org', '[]', '$2y$13$dCi0iDsIlQ4oG.DdxbUzoOF0qY0ybNbQFDriBq.Hg4SAraUByeO.2', 'Martine', 'Pasquier', NULL, '2026-10-07 20:57:24', NULL, NULL, 0),
(19, 'nkemdjojordan@gmail.com', '[]', '$2y$13$VHgnf1CO.ObJSrFo9CiduuTQ.t5612BCO3GwUj2TpaEZFsieY3WY6', 'jordan', 'nkemdjo', NULL, '2026-11-21 10:27:49', NULL, '2026-11-21 10:27:50', 0);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `FK_9474526C591CC992` FOREIGN KEY (`course_id`) REFERENCES `course` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_9474526CA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `FK_169E6FB912469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`),
  ADD CONSTRAINT `FK_169E6FB95FB14BA7` FOREIGN KEY (`level_id`) REFERENCES `level` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
