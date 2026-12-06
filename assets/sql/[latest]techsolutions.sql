-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 06 déc. 2026 à 11:57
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
-- Base de données : `techsolutions`
--

-- --------------------------------------------------------

--
-- Structure de la table `catalogue`
--

CREATE TABLE `catalogue` (
  `idproduit` varchar(12) DEFAULT NULL,
  `Référence` int(2) DEFAULT NULL,
  `Produit` varchar(69) DEFAULT NULL,
  `categorie` varchar(22) DEFAULT NULL,
  `PrixHT` varchar(10) DEFAULT NULL,
  `lien` varchar(117) DEFAULT NULL,
  `Certification` varchar(17) DEFAULT NULL,
  `Département` varchar(85) DEFAULT NULL,
  `Modulable` varchar(3) DEFAULT NULL,
  `Format` varchar(9) DEFAULT NULL,
  `Dimensions` varchar(31) DEFAULT NULL,
  `PU HT` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `catalogue`
--

INSERT INTO `catalogue` (`idproduit`, `Référence`, `Produit`, `categorie`, `PrixHT`, `lien`, `Certification`, `Département`, `Modulable`, `Format`, `Dimensions`, `PU HT`) VALUES
('R77700', 1, 'AMD Ryzen 7 7700 Wraith Prism (3.8 GHz / 5.3 GHz)', 'Processeur', '308,29 ', 'https://www.ldlc.pro/fiche/PB00536101.html', '', 'Gestion des infrastructures systèmes et réseaux', '', '', '', '308,29 '),
('B650AX', 2, ' Gigabyte B650 EAGLE AX ', 'Carte Mère', '137,46 ', 'https://www.ldlc.pro/fiche/PB00588326.html', '', 'Gestion des infrastructures systèmes et réseaux', '', 'ATX', '', '137,46 '),
('RM16D4', 3, 'Textorm 16 Go (2x 8 Go) DDR4 3200 MHz CL16 ', 'Mémoire Vive', '166,62 ', 'https://www.ldlc.pro/fiche/PB00392932.html', '', 'Marketing et Ventes / Support Client', '', '', '', '166,62 '),
('RM32D4', 4, 'Textorm 32 Go (2x 16 Go) DDR4 3200 MHz CL16 ', 'Mémoire Vive', '266,62 ', 'https://www.ldlc.pro/fiche/PB00392938.html', '', 'Développement logiciel', '', '', '', '266,62 '),
('RM64D4', 5, 'Textorm 64 Go (4x 16 Go) DDR4 3200 MHz CL16', 'Mémoire Vive', '549,96 ', 'https://www.ldlc.pro/fiche/PB00392936.html', '', 'Gestion des infrastructures systèmes et réseaux', '', '', '', '549,96 '),
('RM32D5', 6, 'TEXTORM DDR5 32 GB TXU32G2M60C36', 'Mémoire Vive', '372,04 ', 'https://www.ldlc.pro/fiche/PB00761106.html', '', 'Gestion des infrastructures systèmes et réseaux', '', '', '', '372,04 '),
('CM02', 7, 'Gigabyte A520M DS3H V2 ', 'Carte Mère', '64,96 ', 'https://www.ldlc.pro/fiche/PB00572804.html', '', 'Marketing et Ventes / Support Client / Gestion des infrastructures systèmes et réseau', '', 'Micro-ATX', '', '64,96 '),
('CPU02', 8, 'AMD Ryzen 7 5700X (3.4 GHz / 4.6 GHz) ', 'Processeur', '216,63 ', 'https://www.ldlc.pro/fiche/PB00493651.html', '', 'Marketing et Ventes / Support Client', '', '', '', '216,63 '),
('CPU03', 9, 'AMD Ryzen 7 5800X (3.8 GHz / 4.7 GHz) ', 'Processeur', '299,96 ', 'https://www.ldlc.pro/fiche/PB00387534.html', '', 'Gestion des infrastructures systèmes et réseaux', '', '', '', '299,96 '),
('ALMNM350', 10, 'Textorm TX450+ - 350W', 'Alimentation', '37,46 ', 'https://www.ldlc.pro/fiche/PB00223890.html', 'Cybenetics Bronze', 'Marketing et Ventes / Support Client', 'Non', '', '', '37,46 '),
('ALMNM450', 11, 'Textorm TX450+ - 450W', 'Alimentation', '41,63 ', 'https://www.ldlc.pro/fiche/PB00756864.html', 'Cybenetics Bronze', '', 'Non', '', '', '41,63 '),
('ALMNM500', 12, 'Textorm TX450+ - 500W', 'Alimentation', '45,79 ', 'https://www.ldlc.pro/fiche/PB00226783.html', 'Cybenetics Bronze', '', 'Non', '', '', '45,79 '),
('ALMNM550', 13, 'Textorm TX450+ - 550W', 'Alimentation', '49,96 ', 'https://www.ldlc.pro/fiche/PB00756865.html', 'Cybenetics Bronze', 'Développement logiciel', 'Non', '', '', '49,96 '),
('ALMM750', 14, 'Fox Spirit XT 750 80PLUS Platinum', 'Alimentation', '91,63 ', 'https://www.ldlc.pro/fiche/PB00655470.html', '80Plus Platinium', 'Gestion des infrastructures systèmes et réseaux', 'Oui', '', '', '91,63 '),
('ALMM850', 15, 'Fox Spirit XT 850 80PLUS Platinum', 'Alimentation', '99,96 ', 'https://www.ldlc.pro/fiche/PB00655474.html', '80Plus Platinium', 'Gestion des infrastructures systèmes et réseaux', 'Oui', '', '', '99,96 '),
('BTB10ATX', 16, 'Textorm TB10 ATX', 'Boitier', '49,96 ', 'https://www.ldlc.pro/fiche/PB00698098.html', '', 'Développement logiciel', '', 'ATX', 'Largeur=265mm / Hauteur=353mm', '49,96 '),
('BTB2mATX', 17, 'Textorm TB2', 'Boitier', '95,79 ', 'https://www.ldlc.pro/fiche/PB00696086.html', '', 'Marketing et Ventes / Support Client', '', 'Micro-ATX', 'Largeur=92mm / Hauteur=341mm', '95,79 '),
('ACATX', 18, 'Aerocool D501A V2 Noir ', 'Boitier', '64,13 ', 'https://www.ldlc.pro/fiche/PB00677583.html', '', 'Gestion des infrastructures systèmes et réseaux / Développement logiciel', '', 'ATX', 'Largeur=213mm / Hauteur=476,5mm', '64,13 '),
('SSDNV3500', 19, 'Kingston SSD NV3 500 Go ', 'Disques SSD', '108,29 ', 'https://www.ldlc.pro/fiche/PB00630080.html', '', 'Marketing et Ventes / Support Client', '', '', '', '108,29 '),
('SSDNV31000', 20, 'Kingston SSD NV3 1 To ', 'Disques SSD', '158,29 ', 'https://www.ldlc.pro/fiche/PB00630081.html', '', '', '', '', '', '158,29 '),
('SSDNV32000', 21, 'Kingston SSD NV3 2 To ', 'Disques SSD', '374,96 ', 'https://www.ldlc.pro/fiche/PB00649513.html', '', '', '', '', '', '374,96 '),
('SSDNV34000', 22, 'Kingston SSD NV3 4 To ', 'Disques SSD', '524,96 ', 'https://www.ldlc.pro/fiche/PB00649513.html', '', 'Gestion des infrastructures systèmes et réseaux / Développement logiciel', '', '', '', '524,96 '),
('HDDIW4TO', 23, 'Seagate IronWolf 4 To (ST4000VN006) ', 'Disques HDD', '208,29 ', 'https://www.ldlc.pro/fiche/PB00494230.html', '', 'Gestion des infrastructures systèmes et réseaux', '', '', '', '208,29 '),
('RTX5060MSI8G', 24, 'MSI GeForce RTX 5060 8G VENTUS 2X OC White ', 'Carte Graphique', '533,29 ', 'https://www.ldlc.pro/fiche/PB00683081.html', '', 'Design UX/UI', '', '', 'Longueur=197mm / 120mm', '533,29 '),
('MacM4Pro', 25, 'Apple Mac Mini M4 Pro 48 Go/4 To (MCX44FN/A-48GB-4TB-CPU14/GPU20) ', 'MacPro', '3 965,83 ', 'https://www.ldlc.pro/fiche/PB00654468.html', '', 'Design UX/UI / RH ', '', '', '', '3 965,83 '),
('S24F', 26, 'Samsung 24\" LED - S24F330EAU ', 'Ecran PC', '74,96 ', 'https://www.ldlc.pro/fiche/PB00717223.html', '', 'Commun', '', '', '', '74,96 '),
('MacM5Air', 27, 'Apple MacBook Air M5 13 pouces (2026) Argent 16 Go/512 Go (MDH74FN/A)', 'PC portable', '1 165,83 ', 'https://www.ldlc.pro/fiche/PB00729151.html', '', 'Direction', '', '', '', '1 165,83 '),
('BQDMSL', 28, 'be quiet! Dark Mount Silent Linear', 'Clavier', '222,18 ', 'https://www.ldlc.pro/fiche/PB00725739.html', '', 'Gestion des infrastructures systèmes et réseaux', '', '', '', '222,18 '),
('AVK1y1', 29, '1 an / 1 appareil Kaspersky Standard - PC / MAC / ANDROID / IOS', 'Logiciels', '13,59 ', 'https://mrkeyshop.com/fr/kaspersky/44-kaspersky-standard', '', 'Commun', '', '', '', '13,59 '),
('AVK2y1', 30, '2 an / 1 appareil Kaspersky Standard - PC / MAC / ANDROID / IOS', 'Logiciels', '27,19 ', 'https://mrkeyshop.com/fr/kaspersky/44-353-kaspersky-standard#/53-version-1_appareil_2_ans/95-region-europe_uniquement', '', 'Commun', '', '', '', '27,19 '),
('WIN11P', 31, 'Microsoft Windows 11 Pro Professional  Clé originale à vie 64 bits', 'Licence', '47,19 ', 'https://mrkeyshop.com/fr/systeme-exploitation-windows-11/69-microsoft-windows-11-pro-professionnel', '', 'Commun', '', '', '', '47,19 '),
('Win11H', 32, 'Microsoft Windows 11 Famille', 'Licence', '39,99 ', 'https://mrkeyshop.com/fr/systeme-exploitation-windows-11/76-microsoft-windows-11-famille-', '', '', '', '', '', '39,99 '),
('Win11E', 33, 'Windows 11 Enterprise 64 bit - Licence Microsoft', 'Licence', '153,59 ', 'https://mrkeyshop.com/fr/systeme-exploitation-windows-11/77-windows-11-enterprise', '', 'Commun', '', '', '', '153,59 '),
('PT', 34, 'Arctic MX-4 2019 (45 grammes)', 'Consomables', '20,79 ', 'https://www.ldlc.pro/fiche/PB00263076.html', '', 'Commun', '', '', '', '20,79 '),
('BQDRP6', 35, 'be quiet! Dark Rock Pro 6 ', 'Ventirad', '91,63 ', 'https://www.ldlc.pro/fiche/PB00741928.html', '', 'Commun', '', '', '', '91,63 '),
('AA23', 36, 'Arctic Alpine 23 ', 'Ventirad', '7,42 ', 'https://www.ldlc.pro/fiche/PB00440544.html', '', 'Commun', '', '', '', '7,42 '),
('O24PP', 37, 'Office 2024 Professional Plus LTSC - Licence à vie pour Windows', 'Licence', '103,99 ', 'https://mrkeyshop.com/fr/microsoft-office-2024/324-microsoft-office-2024-professional-plus', '', 'Commun', '', '', '', '103,99 '),
('ASSDRW', 38, 'ASUS SDRW-08D2S-U Lite - Coloris Noir', 'Périphériques externes', '39,13 ', 'https://www.ldlc.pro/fiche/PB00123265.html', '', 'Serveur et réseaux', '', '', '', '39,13 '),
('Swtch', 39, 'Cisco Catalyst 1200 C1200-48T-4G ', 'Réseau', '541,63 ', 'https://www.ldlc.pro/fiche/PB00602406.html', '', 'Serveur et réseaux', '', '', '', '541,63 '),
('NAS', 40, 'Synology DiskStation DS225+ ', 'Serveur NAS', '408,29 ', 'https://www.ldlc.pro/fiche/PB00696790.html', '', 'Serveur et réseaux', '', '', '', '408,29 '),
('ServerPro', 41, 'LDLC PC SERVEPRO 2U PRO Ultra 5 ', 'Serveur', '1 208,29 ', 'https://www.ldlc.pro/fiche/PB00630716.html', '', 'Serveur et réseaux', '', '', '', '1 208,29 '),
('HDMI', 42, 'Goobay High Speed HDMI 2.0 Cable with Ethernet (1 m) ', 'Connectiques', '3,25 ', 'https://www.ldlc.pro/fiche/PB00549744.html', '', '', '', '', '', '3,25 '),
('HUB', 43, 'Altyk Station d\'accueil 12-en-1 ', 'Périphériques externes', '83,29 ', 'https://www.ldlc.pro/fiche/PB00577291.html', '', '', '', '', '', '83,29 '),
('DC2000', 44, 'Cherry DC 2000 ', 'Clavier', '29,13 ', '', '', '', '', '', '', '29,13 '),
('test', 0, 'test', 'testts', 'tetest', 'tete', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) NOT NULL,
  `date_denvoi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `identifiant` varchar(30) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `service` varchar(50) NOT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `identifiant`, `mot_de_passe`, `prenom`, `nom`, `service`, `role`) VALUES
(1, 'mdurand', '$2y$10$8efjRCz/DQeIi.6TCqPPiO8crX84acHbKe5wGV3T7BUlzpMe9hxWW', 'Martin', 'Durand', 'Informatique', 'admin'),
(2, 'jmoreau', '$2y$10$1IFUf30NlciWsBb8xFLg9.kTYUnMTqP0FaDi.KjUy7Y25CPXf8TuC', 'Julie', 'Moreau', 'Accueil', 'salarie'),
(3, 'kbenali', '$2y$10$UO.SaAKfiqvt2W8mp1D/p.27S8WG8z3JwLhxp4nF5GenoAkGJdAgy', 'Karim', 'Benali', 'Comptabilité', 'salarie'),
(4, 'lpetit', '$2y$10$NJIWyOzQtnhvcv2mGg5QSu8tHELE9eLAu3stQZsDG7snVsZa3H8ta', 'Lucas', 'Petit', 'Technique', 'salarie'),
(5, 'sgarcia', '$2y$10$wzb3foPXxWIwXVfeKFfoFe36ZfvudcSMGGCvWeXyNEF/p6zp7CVt2', 'Sofia', 'Garcia', 'Technique', 'salarie'),
(6, 'tleroy', '$2y$10$DrqrZQW59A.pw1MjyXbUyOKy4Zrlu9ANcn0H8uIB52QHoVlaLxBI6', 'Thomas', 'Leroy', 'Technique', 'salarie'),
(7, 'cfontaine', '$2y$10$70dy1amCh9Jiv9Vn7KkNbeDHqZvojxg.U1OYq2HqUPZUrHfuVcYYW', 'Camille', 'Fontaine', 'Commercial', 'salarie'),
(8, 'nrousseau', '$2y$10$YhRrClnD4ZYuOtgkEwLCreoE/oGIbe6AFr58Q21flkw7Up8Nm2jBa', 'Nadia', 'Rousseau', 'Commercial', 'salarie');

-- --------------------------------------------------------

--
-- Structure de la table `veille`
--

CREATE TABLE `veille` (
  `id` int(11) NOT NULL,
  `reference` char(9) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `redacteur` varchar(100) NOT NULL,
  `contenu` text NOT NULL,
  `date_publication` date NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veille`
--

INSERT INTO `veille` (`id`, `reference`, `nom`, `redacteur`, `contenu`, `date_publication`, `image`) VALUES
(8, 'c2s981wjf', 'GTA VI sur PC : le récit heure par heure d\'une course au portage complètement folle', 'Evan B.', 'Cinq jours après la sortie console, la fuite d\'une build Xbox de 209 Go et de son exécutable a déclenché une course improvisée au portage PC. Entre premières images in-game, disparition brutale de Project Leonida et pièges à malwares, voici la chronologie complète des événements.\r\n\r\nCinq jours à peine après la sortie de GTA VI sur PS5 et Xbox Series X/S le 19 novembre, la scène PC - laissée de côté au lancement - s\'est embrasée d\'un coup. Tout est parti d\'une archive Xbox de 209 Go mise en ligne par un certain Cyberleek, suivie lundi après-midi par la publication de son exécutable. En quelques heures, plusieurs équipes de développeurs se sont lancées dans une course improvisée pour faire démarrer le jeu sur Windows et Linux.\r\n\r\nCertains pirates ont permis en seulement quelques, d\'ouvrir un mode online. Pour conclure, ne téléchargez aucun de ces fichiers.', '2026-12-06', '');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifiant` (`identifiant`);

--
-- Index pour la table `veille`
--
ALTER TABLE `veille`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_veille_reference` (`reference`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `veille`
--
ALTER TABLE `veille`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
