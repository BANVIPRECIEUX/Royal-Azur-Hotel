-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 26 déc. 2026 à 17:12
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Import : sélectionnez une base vide nommée hotel_royal_azur dans phpMyAdmin.
--

-- --------------------------------------------------------

--
-- Structure de la table `chambres`
--

CREATE TABLE `chambres` (
  `id` int(10) UNSIGNED NOT NULL,
  `numero` varchar(10) NOT NULL,
  `type_chambre_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `chambres`
--

INSERT INTO `chambres` (`id`, `numero`, `type_chambre_id`) VALUES
(1, '101', 1),
(2, '102', 2),
(3, '104', 2),
(4, '201', 3),
(5, '105', 1),
(6, '106', 1),
(7, '107', 1),
(8, '108', 1),
(9, '109', 2),
(10, '110', 2),
(11, '111', 2),
(12, '202', 3),
(13, '203', 3),
(14, '204', 3),
(15, '205', 3);

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(10) UNSIGNED NOT NULL,
  `chambre_id` int(10) UNSIGNED NOT NULL,
  `utilisateur_id` int(10) UNSIGNED DEFAULT NULL,
  `nom_client` varchar(100) NOT NULL,
  `email_client` varchar(254) NOT NULL,
  `date_arrivee` date NOT NULL,
  `date_depart` date NOT NULL,
  `nb_personnes` tinyint(3) UNSIGNED NOT NULL,
  `tarif_nuit_applique` decimal(8,2) DEFAULT NULL,
  `demande_speciale` text DEFAULT NULL,
  `statut` enum('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `chambre_id`, `utilisateur_id`, `nom_client`, `email_client`, `date_arrivee`, `date_depart`, `nb_personnes`, `demande_speciale`, `statut`) VALUES
(1, 1, NULL, 'Précieux M.', 'precieux.m@example.com', '2027-02-01', '2027-02-03', 1, NULL, 'confirmee'),
(2, 2, NULL, 'Arlette M.', 'arlette.m@example.com', '2027-02-01', '2027-02-04', 2, NULL, 'confirmee'),
(3, 3, NULL, 'Junior N.', 'junior.n@example.com', '2027-02-02', '2027-02-05', 2, NULL, 'en_attente'),
(4, 4, NULL, 'Ahmad O.', 'ahmad.o@example.com', '2027-02-02', '2027-02-06', 4, NULL, 'confirmee'),
(5, 1, NULL, 'Ilyas O.', 'ilyas.o@example.com', '2027-02-04', '2027-02-06', 2, NULL, 'en_attente'),
(6, 2, NULL, 'Joyce M.', 'joyce.m@example.com', '2027-02-05', '2027-02-08', 1, NULL, 'annulee'),
(7, 3, NULL, 'Malak R.', 'malak.r@example.com', '2027-02-06', '2027-02-09', 2, NULL, 'confirmee'),
(8, 4, NULL, 'Moad T.', 'moad.t@example.com', '2027-02-07', '2027-02-10', 3, NULL, 'confirmee'),
(9, 1, NULL, 'Rawane K.', 'rawane.k@example.com', '2027-02-08', '2027-02-10', 1, NULL, 'annulee'),
(10, 2, NULL, 'Reda C.', 'reda.c@example.com', '2027-02-09', '2027-02-12', 2, NULL, 'confirmee');

-- --------------------------------------------------------

--
-- Structure de la table `types_chambres`
--

CREATE TABLE `types_chambres` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(50) NOT NULL,
  `capacite` tinyint(3) UNSIGNED NOT NULL,
  `tarif_nuit` decimal(8,2) NOT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `types_chambres`
--

INSERT INTO `types_chambres` (`id`, `nom`, `capacite`, `tarif_nuit`, `description`, `photo`) VALUES
(1, 'Standard', 2, 60.00, 'Chambre de 22 m²', 'images/chambre-standard.jpg'),
(2, 'Confort', 2, 80.00, 'Chambre de 28 m²', 'images/chambre-confort.jpg'),
(3, 'Suite Royale', 4, 120.00, 'Suite de 45 m²', 'images/chambre-suite.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(254) NOT NULL,
  `mot_de_passe_hash` varchar(255) NOT NULL,
  `role` enum('client','admin') NOT NULL DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mot_de_passe_hash`, `role`) VALUES
(1, 'Admin Test', 'admin@royalazurhotel.ma', '$2y$12$J3QSby2S077tQCJ4PSmKgurFRyNgC9.avpHF7dl.0TsMwxulPAgqO', 'admin'),
(2, 'Camille Démo', 'client@example.com', '$2y$12$m/zOk6wGKke.cAiChRnPQO8jHHhWsk7N.jyyrJ2QkvI9Sn4XVFG86', 'client');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `chambres`
--
ALTER TABLE `chambres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`),
  ADD KEY `type_chambre_id` (`type_chambre_id`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chambre_dates` (`chambre_id`, `date_arrivee`, `date_depart`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `types_chambres`
--
ALTER TABLE `types_chambres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `chambres`
--
ALTER TABLE `chambres`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `types_chambres`
--
ALTER TABLE `types_chambres`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `chambres`
--
ALTER TABLE `chambres`
  ADD CONSTRAINT `chambres_ibfk_1` FOREIGN KEY (`type_chambre_id`) REFERENCES `types_chambres` (`id`);

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`chambre_id`) REFERENCES `chambres` (`id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`);
CREATE TABLE messages_contact (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL,
  sujet VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  date_envoi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Tarifs des séjours d’exemple, en DH.
UPDATE reservations r
JOIN chambres c ON c.id = r.chambre_id
JOIN types_chambres t ON t.id = c.type_chambre_id
SET r.tarif_nuit_applique = t.tarif_nuit
WHERE r.tarif_nuit_applique IS NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
