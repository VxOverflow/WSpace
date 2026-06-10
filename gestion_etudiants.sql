-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 10 juin 2026 à 23:40
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_etudiants`
--

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `date_creation`) VALUES
(1, 'BANDA', 'Vianney', 'vianneyb.596@gmail.com', '$2y$10$7/H4ugUJbuUkiRmTzQ/C7.MQhCmwEuNmkiDQ2A/J5GprS/7ZwdGBm', '2026-06-10 14:48:37'),
(4, 'BANDO', 'Vianney Sènami', 'vianneyb.598@gmail.com', '$2y$10$TjmrDgjk1HP9RAQFN5sxZ.xfS/cb/nsluUg0zRDPYYzEsNGY8MWbi', '2026-06-10 15:13:07'),
(5, 'VIVI', 'boos', 'a@mail.com', '$2y$10$OO7eIAiDz2sd/0aDuMENcOWOzEqUsS34nqJ5AFPN5rufrL5WiJAi.', '2026-06-10 17:13:01');

-- --------------------------------------------------------

--
-- Structure de la table `publications`
--

CREATE TABLE `publications` (
  `id` int(11) NOT NULL,
  `etudiant_id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` text NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `publications`
--

INSERT INTO `publications` (`id`, `etudiant_id`, `titre`, `contenu`, `date_creation`) VALUES
(1, 1, 'Introduction à PHP', 'PHP est un langage de programmation côté serveur très utilisé pour créer des applications web dynamiques.', '2026-06-10 17:53:29'),
(2, 1, 'Découverte de MySQL', 'MySQL est un système de gestion de bases de données relationnelles largement utilisé avec PHP.', '2026-06-10 17:53:29'),
(3, 1, 'Pourquoi utiliser PDO ?', 'PDO permet de se connecter à plusieurs types de bases de données et améliore la sécurité grâce aux requêtes préparées.', '2026-06-10 17:53:29'),
(4, 1, 'Gestion des sessions', 'Les sessions permettent de conserver les informations d’un utilisateur entre plusieurs pages.', '2026-06-10 17:53:29'),
(5, 1, 'Sécurité des mots de passe', 'Les fonctions password_hash et password_verify permettent de sécuriser l’authentification des utilisateurs.', '2026-06-10 17:53:29'),
(6, 1, 'Les requêtes préparées', 'Les requêtes préparées protègent l’application contre les injections SQL.', '2026-06-10 17:53:29'),
(7, 1, 'Premiers pas avec HTML', 'HTML permet de structurer le contenu des pages web grâce à des balises.', '2026-06-10 17:53:29'),
(8, 1, 'Découverte de CSS', 'CSS est utilisé pour mettre en forme et améliorer l’apparence des pages web.', '2026-06-10 17:53:29'),
(9, 1, 'JavaScript côté client', 'JavaScript permet d’ajouter de l’interactivité aux pages web directement dans le navigateur.', '2026-06-10 17:53:29'),
(10, 1, 'Projet Espace Étudiant', 'Ce projet consiste à développer une plateforme sécurisée de gestion des étudiants avec PHP et MySQL.', '2026-06-10 17:53:29'),
(12, 5, 'sdfghjk', 'AZERTYUIOPQSDFGHJKLMWXCVBN?NBVCXWSDFGHJKLPOIUYTREZQSDFGHJKLNBVCXQSDFGHJKLPOIUYTREZAQSDFGHJKLMNBVCX', '2026-06-10 18:56:35'),
(13, 1, '\'errtt', 'erty', '2026-06-10 21:28:31');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `publications`
--
ALTER TABLE `publications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `etudiant_id` (`etudiant_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `publications`
--
ALTER TABLE `publications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `publications`
--
ALTER TABLE `publications`
  ADD CONSTRAINT `publications_ibfk_1` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
