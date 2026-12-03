-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : mar. 13 oct. 2026 à 11:38
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `inventaire`
--

-- --------------------------------------------------------

--
-- Structure de la table `accessoires_machines`
--

CREATE TABLE `accessoires_machines` (
  `id` int(11) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `catégorie` varchar(64) NOT NULL DEFAULT 'Accessoires machines',
  `sous-catégorie` varchar(64) NOT NULL,
  `type` varchar(64) NOT NULL,
  `spécification` varchar(64) NOT NULL,
  `dimensions` varchar(64) NOT NULL,
  `localisation` varchar(64) NOT NULL,
  `quantité` int(11) NOT NULL,
  `état` varchar(64) NOT NULL,
  `commentaire` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `accessoires_machines`
--

INSERT INTO `accessoires_machines` (`id`, `nom`, `catégorie`, `sous-catégorie`, `type`, `spécification`, `dimensions`, `localisation`, `quantité`, `état`, `commentaire`) VALUES
(1, 'test1', 'Accessoires machines', 'Objet1', '', 'aaa', '0', 'bbb', -1, 'ok', 'Objet de test'),
(2, 'test2', 'Accessoires machines', 'Objet1', '', 'abc', '0', 'fff', -1, 'etat', 'Objet de test');

-- --------------------------------------------------------

--
-- Structure de la table `consommables_et_epi`
--

CREATE TABLE `consommables_et_epi` (
  `id` int(11) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `catégorie` varchar(64) NOT NULL DEFAULT 'Consommables & EPI',
  `sous-catégorie` varchar(64) NOT NULL,
  `type` varchar(64) NOT NULL,
  `spécification` varchar(64) NOT NULL,
  `dimensions` varchar(64) NOT NULL,
  `localisation` varchar(64) NOT NULL,
  `quantité` int(11) NOT NULL,
  `état` varchar(64) NOT NULL,
  `commentaire` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `consommables_et_epi`
--

INSERT INTO `consommables_et_epi` (`id`, `nom`, `catégorie`, `sous-catégorie`, `type`, `spécification`, `dimensions`, `localisation`, `quantité`, `état`, `commentaire`) VALUES
(1, 'test3', 'Consommables & EPI', 'epi', '', 'spec', '', 'loc 1', -2, 'ok', 'Objet de test'),
(2, 'test11', 'Consommables & EPI', 'epi', '', 'manuel', '', 'loc', -1, 'non renseigné', 'Objet de test'),
(3, 'test11', 'Consommables & EPI', 'epi', '', 'manuel', '', 'loc', -1, 'non renseigné', 'Objet de test'),
(5, 'test12', 'Consommables & EPI', 'sscat', '', 'manuel', '', 'ici', -2, 'usé', 'Objet de test');

-- --------------------------------------------------------

--
-- Structure de la table `matieres_premieres`
--

CREATE TABLE `matieres_premieres` (
  `id` int(11) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `catégorie` varchar(64) NOT NULL DEFAULT 'Matière Premières',
  `sous-catégorie` varchar(64) NOT NULL,
  `type` varchar(64) NOT NULL,
  `spécification` varchar(64) NOT NULL,
  `dimensions` varchar(64) NOT NULL,
  `localisation` varchar(64) NOT NULL,
  `quantité` int(11) NOT NULL,
  `état` varchar(64) NOT NULL,
  `commentaire` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `matieres_premieres`
--

INSERT INTO `matieres_premieres` (`id`, `nom`, `catégorie`, `sous-catégorie`, `type`, `spécification`, `dimensions`, `localisation`, `quantité`, `état`, `commentaire`) VALUES
(1, 'test4', 'Matière Premières', 'aaa', '', 'spec', '', 'ici', -1, 'usé', 'Objet de test'),
(2, 'test5', 'Matière Premières', 'sscat', '', 'plus', '', 'bbb', -2, 'non renseigné', 'Objet de test');

-- --------------------------------------------------------

--
-- Structure de la table `metrologie`
--

CREATE TABLE `metrologie` (
  `id` int(11) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `catégorie` varchar(64) NOT NULL DEFAULT 'Métrologie',
  `sous-catégorie` varchar(64) NOT NULL,
  `type` varchar(64) NOT NULL,
  `spécification` varchar(64) NOT NULL,
  `dimensions` varchar(64) NOT NULL,
  `localisation` varchar(64) NOT NULL,
  `quantité` int(11) NOT NULL,
  `état` varchar(64) NOT NULL,
  `commentaire` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `metrologie`
--

INSERT INTO `metrologie` (`id`, `nom`, `catégorie`, `sous-catégorie`, `type`, `spécification`, `dimensions`, `localisation`, `quantité`, `état`, `commentaire`) VALUES
(1, 'test6', 'Métrologie', 'epi', '', 'non', '', 'ici', -1, 'ok', 'Objet de test');

-- --------------------------------------------------------

--
-- Structure de la table `outillage_a_main`
--

CREATE TABLE `outillage_a_main` (
  `id` int(11) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `catégorie` varchar(64) NOT NULL DEFAULT 'Outillage à main',
  `sous-catégorie` varchar(64) NOT NULL,
  `type` varchar(64) NOT NULL,
  `spécification` varchar(64) NOT NULL,
  `dimensions` varchar(64) NOT NULL,
  `localisation` varchar(64) NOT NULL,
  `quantité` int(11) NOT NULL,
  `état` varchar(64) NOT NULL,
  `commentaire` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `outillage_a_main`
--

INSERT INTO `outillage_a_main` (`id`, `nom`, `catégorie`, `sous-catégorie`, `type`, `spécification`, `dimensions`, `localisation`, `quantité`, `état`, `commentaire`) VALUES
(1, 'test7', 'Outillage à main', 'sscat', '', 'abc', '', 'def', -2, 'usé', 'Objet de test');

-- --------------------------------------------------------

--
-- Structure de la table `outillage_coupant`
--

CREATE TABLE `outillage_coupant` (
  `id` int(11) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `catégorie` varchar(64) NOT NULL DEFAULT 'Outillage Coupant',
  `sous-catégorie` varchar(64) NOT NULL,
  `type` varchar(64) NOT NULL,
  `spécification` varchar(64) NOT NULL,
  `dimensions` varchar(64) NOT NULL,
  `localisation` varchar(64) NOT NULL,
  `quantité` int(11) NOT NULL,
  `état` varchar(64) NOT NULL,
  `commentaire` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `outillage_coupant`
--

INSERT INTO `outillage_coupant` (`id`, `nom`, `catégorie`, `sous-catégorie`, `type`, `spécification`, `dimensions`, `localisation`, `quantité`, `état`, `commentaire`) VALUES
(1, 'test8', 'Outillage Coupant', 'Objet1', '', 'spec', '', 'fff', -2, 'ok', 'Objet de test');

-- --------------------------------------------------------

--
-- Structure de la table `visserie_quincaillerie`
--

CREATE TABLE `visserie_quincaillerie` (
  `id` int(11) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `catégorie` varchar(64) NOT NULL DEFAULT 'Visserie & Quincaillerie',
  `sous-catégorie` varchar(64) NOT NULL,
  `type` varchar(64) NOT NULL,
  `spécification` varchar(64) NOT NULL,
  `dimensions` varchar(64) NOT NULL,
  `localisation` varchar(64) NOT NULL,
  `quantité` int(11) NOT NULL,
  `état` varchar(64) NOT NULL,
  `commentaire` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `visserie_quincaillerie`
--

INSERT INTO `visserie_quincaillerie` (`id`, `nom`, `catégorie`, `sous-catégorie`, `type`, `spécification`, `dimensions`, `localisation`, `quantité`, `état`, `commentaire`) VALUES
(1, 'test9', 'Visserie & Quincaillerie', 'sscat', '', 'manuel', '', 'bbb', -1, 'ok', 'Objet de test'),
(2, 'test9', 'Visserie & Quincaillerie', 'sscat', '', 'manuel', '', 'bbb', -1, 'ok', 'Objet de test'),
(3, 'test10', 'Visserie & Quincaillerie', 'vis', '', 'manuel', '', 'ici', -2, 'usé', 'Objet de test');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `accessoires_machines`
--
ALTER TABLE `accessoires_machines`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `consommables_et_epi`
--
ALTER TABLE `consommables_et_epi`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `matieres_premieres`
--
ALTER TABLE `matieres_premieres`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `metrologie`
--
ALTER TABLE `metrologie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `outillage_a_main`
--
ALTER TABLE `outillage_a_main`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `outillage_coupant`
--
ALTER TABLE `outillage_coupant`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `visserie_quincaillerie`
--
ALTER TABLE `visserie_quincaillerie`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `accessoires_machines`
--
ALTER TABLE `accessoires_machines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `consommables_et_epi`
--
ALTER TABLE `consommables_et_epi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `matieres_premieres`
--
ALTER TABLE `matieres_premieres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `metrologie`
--
ALTER TABLE `metrologie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `outillage_a_main`
--
ALTER TABLE `outillage_a_main`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `outillage_coupant`
--
ALTER TABLE `outillage_coupant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `visserie_quincaillerie`
--
ALTER TABLE `visserie_quincaillerie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
