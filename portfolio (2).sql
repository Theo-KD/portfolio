-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 04 mai 2026 à 14:00
-- Version du serveur : 9.1.0
-- Version de PHP : 8.1.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `portfolio`
--

-- --------------------------------------------------------

--
-- Structure de la table `certifications`
--

DROP TABLE IF EXISTS `certifications`;
CREATE TABLE IF NOT EXISTS `certifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `contenu` text NOT NULL,
  `statut` enum('obtenue','en_cours','prevue') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `certifications`
--

INSERT INTO `certifications` (`id`, `titre`, `image`, `contenu`, `statut`, `created_at`) VALUES
(1, 'Python Essentials 1', 'assets/img/certifications/python1.png', 'Certification NetAcad Python Essentials 1.', 'obtenue', '2026-04-13 19:20:14'),
(2, 'Les bases du matériel informatique', 'assets/img/certifications/base_mat.png', 'Certification NetAcad : Les bases du matériel informatique.', 'obtenue', '2026-04-13 19:24:21'),
(3, 'Apprenez à programmer en C#', 'assets/img/certifications/app_csharp.png', 'Certification OpenClassrooms : Apprenez à programmer en C#.', 'obtenue', '2026-05-03 22:23:20'),
(4, 'Comprendre le Web', 'assets/img/certifications/cweb.png', 'Certification OpenClassrooms : Comprendre le Web.', 'obtenue', '2026-05-03 22:23:20'),
(5, 'Requêtez une base de données avec SQL', 'assets/img/certifications/requete_sql.png', 'Certification OpenClassrooms : Requêtez une base de données avec SQL.', 'obtenue', '2026-05-03 22:23:20'),
(6, 'Créez votre site web avec HTML5 et CSS3', 'assets/img/certifications/csite.png', 'Certification OpenClassrooms : Créez votre site web avec HTML5 et CSS3.', 'obtenue', '2026-05-03 22:23:20'),
(7, 'Découvrez l\'univers de la cybersécurité', 'assets/img/certifications/univers_cyber.png', 'Certification OpenClassrooms : Découvrez l\'univers de la cybersécurité.', 'obtenue', '2026-05-03 22:23:20'),
(8, 'Découvrez les bases de la sécurité numérique', 'assets/img/certifications/base_secu.png', 'Certification OpenClassrooms : Découvrez les bases de la sécurité numérique.', 'obtenue', '2026-05-03 22:23:20'),
(9, 'Apprenez les bases du langage Python', 'assets/img/certifications/basep.png', 'Certification OpenClassrooms : Apprenez les bases du langage Python.', 'en_cours', '2026-05-03 22:29:38'),
(10, 'Gestion des Cybermenaces', 'assets/img/certifications/gestion_cyber.png', 'Certification NetAcad : Gestion des Cybermenaces.', 'en_cours', '2026-05-03 22:36:01'),
(11, 'Utilisez les bases de données NoSQL', 'assets/img/certifications/nosql.png', 'Certification OpenClassrooms : Utilisez les bases de données NoSQL.', 'prevue', '2026-05-03 22:45:32'),
(12, 'Initiez-vous au Machine Learning', 'assets/img/certifications/machine.png', 'Certification OpenClassrooms : Initiez-vous au Machine Learning.', 'prevue', '2026-05-03 22:47:55');

-- --------------------------------------------------------

--
-- Structure de la table `projets`
--

DROP TABLE IF EXISTS `projets`;
CREATE TABLE IF NOT EXISTS `projets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `stack` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `lien` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `projets`
--

INSERT INTO `projets` (`id`, `titre`, `description`, `stack`, `image`, `lien`, `created_at`) VALUES
(1, 'projet infonet', 'L’application Infonet Services gère des interventions informatiques.\nLe besoin évolue : on souhaite stocker le détail complet d’une intervention.', 'C#', 'assets/img/projets/infonet.png', 'https://github.com/Theo-KD/Dampied_InfonetSolution', '2026-04-13 18:25:37'),
(2, 'ProfAbsent', 'ProfAbsent est une application mobile React Native dédiée à la gestion des demandes d\'absence dans un établissement scolaire', 'ReactNative', 'assets/img/projets/ProfAbsent.png', 'https://github.com/MrSKONK/ProfAbsent-ReactNative-App', '2026-04-28 16:57:05'),
(3, 'Projet Collège', 'Maquette du site du collège réalisée durant mon stage de BTS SIO. Interface moderne, responsive et adaptée aux besoins de l’établissement.', 'HTML/CSS/JS/PHP', 'assets/img/projets/college.png', 'https://github.com/Theo-KD/projet_college', '2026-04-28 18:31:57'),
(4, 'Projet Voyage', 'Application web permettant de gérer des voyages et destinations. Projet réalisé en PHP, HTML, CSS et JavaScript.', 'HTML/CSS/JS/PHP', 'assets/img/projets/voyage.png', 'https://github.com/Theo-KD/projet_voyage', '2026-05-04 00:05:57'),
(5, 'Voiti Nèf', 'Site web de vente de voitures réalisé en HTML, CSS et JavaScript. Présentation des modèles, filtres, pages produits et interface moderne.', 'HTML/CSS/JS', 'assets/img/projets/voitinef.png', 'https://github.com/Theo-KD/voiti.git', '2026-05-04 01:12:56'),
(6, 'TontonPrimeur', 'Application Java permettant à un primeur de gérer sa liste de collaborateurs ainsi que son inventaire de fruits et légumes. Le projet inclut un tableau de gestion, des opérations CRUD et une interface simple et efficace.', 'Java', 'assets/img/projets/tonton.png', 'https://github.com/Theo-KD/tonton_primeur', '2026-05-04 01:35:30');

-- --------------------------------------------------------

--
-- Structure de la table `veille`
--

DROP TABLE IF EXISTS `veille`;
CREATE TABLE IF NOT EXISTS `veille` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `contenu` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `veille`
--

INSERT INTO `veille` (`id`, `titre`, `image`, `contenu`, `created_at`) VALUES
(1, 'Veille active : Articles web spécialisés', 'assets/img/veille/web.png', 'Les articles web spécialisés constituent une source essentielle de veille active. Ils permettent d’obtenir des informations détaillées, fiables et approfondies sur les technologies, les outils et les tendances du secteur. Les blogs techniques, les documentations officielles, les sites d’actualité informatique et les plateformes éducatives offrent des analyses complètes et structurées. Cette méthode demande du temps, mais elle garantit une compréhension solide et précise des sujets étudiés.', '2026-04-13 19:29:23'),
(2, 'Veille active : YouTube', 'assets/img/veille/youtube.jpeg', 'YouTube est un outil puissant pour la veille active grâce à la diversité et la qualité des contenus proposés. Les chaînes spécialisées en cybersécurité, développement, réseaux ou IA publient régulièrement des tutoriels, des analyses, des démonstrations et des conférences. Cette approche permet d’apprendre rapidement, de visualiser des concepts complexes et de suivre les évolutions technologiques en temps réel. YouTube est particulièrement utile pour approfondir un sujet ou découvrir de nouvelles pratiques professionnelles.', '2026-04-13 19:30:12'),
(3, 'Veille passive : TikTok', 'assets/img/veille/tiktok.jpeg', 'TikTok est une plateforme efficace pour la veille passive grâce à son format court et dynamique. Les créateurs spécialisés y partagent des astuces, des actualités, des tendances et des mini‑analyses technologiques. L’information vient directement à l’utilisateur via l’algorithme, ce qui permet de rester informé sans effort particulier. Cette méthode est idéale pour repérer rapidement des nouveautés, découvrir des outils émergents ou suivre les tendances du moment.', '2026-04-13 19:30:50'),
(4, 'Veille passive : Instagram', 'assets/img/veille/Instagram.jpg', 'Instagram permet une veille passive basée sur des contenus visuels tels que des infographies, des résumés, des actualités et des mini‑tutoriels. Les comptes spécialisés publient régulièrement des informations synthétiques et faciles à comprendre. Cette méthode est pratique pour rester informé quotidiennement, capter des signaux faibles et suivre l’actualité technologique sans avoir à effectuer de recherches actives.', '2026-04-13 19:31:44'),
(5, 'Veille active : GitHub Trending', 'assets/img/veille/git.jpeg', 'GitHub Trending permet de suivre en temps réel les projets open-source les plus populaires, les nouvelles technologies émergentes et les tendances du développement.', '2026-04-28 21:27:23'),
(6, 'Veille passive : LinkedIn', 'assets/img/veille/linkedin.jpeg', 'LinkedIn diffuse des actualités technologiques, des retours d’expérience de professionnels et des tendances du marché via le fil d’actualité.', '2026-04-28 21:27:23');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
