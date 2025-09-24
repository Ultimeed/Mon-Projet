-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 24 sep. 2025 à 04:42
-- Version du serveur : 5.7.36
-- Version de PHP : 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `teleconsultation`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

DROP TABLE IF EXISTS `administrateur`;
CREATE TABLE IF NOT EXISTS `administrateur` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `specialite` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `statut_admin` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `un1` (`login`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `administrateur`
--

INSERT INTO `administrateur` (`id_admin`, `login`, `password`, `nom`, `specialite`, `role`, `statut_admin`) VALUES
(1, 'eddy@gmail.com', '12345', 'EDDY', '1', 'medecin', 0),
(2, 'pagna@gmail.com', '54321', 'PAGNA', '4', 'admin', 0),
(3, 'victorien@gmail.com', '01234', 'Victorien', '8', 'medecin', 0),
(4, 'nana@gmail.com', 'nana123', 'NANA', '3', 'admin', 0);

-- --------------------------------------------------------

--
-- Structure de la table `consultation`
--

DROP TABLE IF EXISTS `consultation`;
CREATE TABLE IF NOT EXISTS `consultation` (
  `id_cons` int(11) NOT NULL AUTO_INCREMENT,
  `patient` int(11) NOT NULL,
  `medecin` int(11) NOT NULL,
  `date_cons` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_cons`),
  KEY `fk1` (`patient`),
  KEY `fk2` (`medecin`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `disponibilites`
--

DROP TABLE IF EXISTS `disponibilites`;
CREATE TABLE IF NOT EXISTS `disponibilites` (
  `id_dispo` int(11) NOT NULL AUTO_INCREMENT,
  `date_dispo` date NOT NULL,
  `heure_dispo` time NOT NULL,
  `status_dispo` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_dispo`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `medecin`
--

DROP TABLE IF EXISTS `medecin`;
CREATE TABLE IF NOT EXISTS `medecin` (
  `id_med` int(11) NOT NULL AUTO_INCREMENT,
  `nom_med` varchar(100) NOT NULL,
  `specialite` int(11) NOT NULL,
  `status_med` tinyint(1) NOT NULL DEFAULT '0',
  `email_med` varchar(100) NOT NULL,
  `pass_med` varchar(50) NOT NULL,
  PRIMARY KEY (`id_med`),
  UNIQUE KEY `fk2` (`email_med`),
  KEY `fk1` (`specialite`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `medecin`
--

INSERT INTO `medecin` (`id_med`, `nom_med`, `specialite`, `status_med`, `email_med`, `pass_med`) VALUES
(1, 'Cardiologie', 4, 1, 'ei@ein.c', 'qwert'),
(2, 'RAOUL', 7, 0, 'ei@ein.com', 'qwer');

-- --------------------------------------------------------

--
-- Structure de la table `ordonance`
--

DROP TABLE IF EXISTS `ordonance`;
CREATE TABLE IF NOT EXISTS `ordonance` (
  `id_ordonance` int(11) NOT NULL AUTO_INCREMENT,
  `patient` int(11) NOT NULL,
  `medecin` int(11) NOT NULL,
  `date` date NOT NULL,
  `instructions` text NOT NULL,
  `medicament` text NOT NULL,
  `status_ordonance` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_ordonance`),
  KEY `fk1` (`patient`),
  KEY `fk2` (`medecin`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
CREATE TABLE IF NOT EXISTS `paiement` (
  `id_paiement` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `heure` time NOT NULL,
  `patient` int(11) NOT NULL,
  PRIMARY KEY (`id_paiement`),
  KEY `fk` (`patient`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `patient`
--

DROP TABLE IF EXISTS `patient`;
CREATE TABLE IF NOT EXISTS `patient` (
  `id_patient` int(11) NOT NULL AUTO_INCREMENT,
  `nom_patient` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `sexe` varchar(10) NOT NULL,
  `email_patient` varchar(100) NOT NULL,
  `pass_patient` varchar(50) NOT NULL,
  `statut_patient` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_patient`),
  UNIQUE KEY `email_patient` (`email_patient`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `patient`
--

INSERT INTO `patient` (`id_patient`, `nom_patient`, `age`, `sexe`, `email_patient`, `pass_patient`, `statut_patient`) VALUES
(13, 'RORO', 20, 'f', 'roro@gmail.com', 'roro123', 0),
(11, 'TOTO', 87, 'h', 'toto@gmail.com', 'toto123', 0),
(12, 'GABRIELLE', 26, 'f', 'gabriel@gmail.com', 'qwe123', 0),
(9, 'NINLA DIMITRI', 22, 'f', 'ninladimitri@gmail.com', 'aa', 0),
(6, 'PAGNA EDDY', 21, 'h', 'pagnaedd59@gmail.con', '1234q', 0),
(7, 'PAGNA EDDY', 21, 'h', 'pagnaeddy@gmail.con', '12345q', 0),
(8, 'PAGNA EDDY VICTORIEN', 21, 'h', 'pagnaeddy69@gmail.con', '1234567', 0),
(10, 'MEMS', 54, 'f', 'mems@gmail.com', 'asdf', 0);

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

DROP TABLE IF EXISTS `rendez_vous`;
CREATE TABLE IF NOT EXISTS `rendez_vous` (
  `id_rdv` int(11) NOT NULL AUTO_INCREMENT,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `patient` int(11) NOT NULL,
  `medecin` int(11) NOT NULL,
  `etat_rdv` varchar(50) NOT NULL DEFAULT 'En attente',
  `statut_rdv` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_rdv`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id_rdv`, `date_rdv`, `heure_rdv`, `patient`, `medecin`, `etat_rdv`, `statut_rdv`) VALUES
(1, '2025-09-22', '23:09:00', 10, 1, 'En attente', 0),
(2, '2025-09-23', '12:19:00', 10, 2, 'En attente', 0),
(3, '2025-09-25', '15:30:00', 2, 1, 'En attente', 0),
(4, '2025-09-24', '12:26:00', 2, 3, 'En attente', 0),
(5, '2025-10-01', '12:28:00', 2, 2, 'En attente', 0),
(6, '2025-09-25', '04:07:00', 13, 3, 'En attente', 0),
(7, '2025-10-03', '16:30:00', 13, 4, 'En attente', 0);

-- --------------------------------------------------------

--
-- Structure de la table `specialite`
--

DROP TABLE IF EXISTS `specialite`;
CREATE TABLE IF NOT EXISTS `specialite` (
  `id_spec` int(11) NOT NULL AUTO_INCREMENT,
  `nom_spec` varchar(100) NOT NULL,
  `status_spec` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_spec`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `specialite`
--

INSERT INTO `specialite` (`id_spec`, `nom_spec`, `status_spec`) VALUES
(1, 'Cardiologie', 0),
(3, 'Urgences', 0),
(4, 'Generale', 0),
(8, 'Pediatrie', 0),
(14, 'Medecine', 0);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL,
  `patient` int(11) NOT NULL,
  `medecin` int(11) NOT NULL,
  `admin` int(11) NOT NULL,
  KEY `fk1` (`patient`),
  KEY `fk2` (`medecin`),
  KEY `fk3` (`admin`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nom_user` varchar(100) NOT NULL,
  `email_user` varchar(100) NOT NULL,
  `pass_user` varchar(50) NOT NULL,
  `status_user` tinyint(1) NOT NULL DEFAULT '0',
  `role_user` varchar(50) NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
