-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 03:59 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sportify`
--

-- --------------------------------------------------------

--
-- Table structure for table `activite`
--

CREATE TABLE `activite` (
  `id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `image` varchar(50) NOT NULL,
  `descp` varchar(300) NOT NULL,
  `nb_inscp` int(11) NOT NULL,
  `max_inscriptions` int(11) NOT NULL DEFAULT 0,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activite`
--

INSERT INTO `activite` (`id`, `title`, `image`, `descp`, `nb_inscp`, `max_inscriptions`, `date`) VALUES
(1, 'Yoga', '../assets/yoga.jpg', 'cours collectif de 1h (max 5 participants), de trois niveaux (débutant, intermédiaire, avancé), \r\nencadrés par Michelle Legrand. ', 0, 5, '2025-04-23'),
(2, 'Pilates', '../assets/pilates.jpg', 'Cours collectif de 1h (max 3 participants), de trois niveaux (débutant, intermédiaire et avancé), encadrés par Marion May.', 0, 3, '2025-04-24'),
(3, 'Renforcement musculaire', '../assets/renforcement-musculaire.jpg', 'Cours collectifs de 45 min (max 5 participants), encadrés par Camille Lemont.\r\n\r\n', 0, 5, '2025-04-25'),
(4, 'Cycling', '../assets/cycling.jpg', 'Cours collectif de 45 min (max 3 participants), avec vélo d\'appartement, encadré par Amy Taylor.', 0, 3, '2025-04-22'),
(5, 'Fitness', '../assets/fitness.png', 'Cours collectif de 45 min (max 5 participants), encadrée par Laura Jones.', 0, 5, '2025-04-24'),
(6, 'Programme personnalisé', '../assets/personal-trainer.jpg', 'Coaching individuel avec suivi hebdomadaire assuré par Laura Marins.', 0, 100, '2025-04-26');

-- --------------------------------------------------------

--
-- Table structure for table `avis`
--

CREATE TABLE `avis` (
  `avis_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nb_stars` int(11) NOT NULL,
  `message` varchar(250) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `avis`
--

INSERT INTO `avis` (`avis_id`, `user_id`, `nom`, `prenom`, `nb_stars`, `message`, `date`) VALUES
(1, 1, 'khlifi', 'hassen', 4, 'equipe professionnels , vraiment c\'etait une tres belle experience avec vous. ', '2025-04-06'),
(2, 2, 'jhon', 'doe', 5, 'trés bonne experience , je recommende!', '2025-04-05'),
(3, 3, 'Lee', 'Hoen', 4, 'j\'ai bien aimé le temps passé avec vous , je vous remercie pour toutes vous effors .', '2025-04-05');

-- --------------------------------------------------------

--
-- Table structure for table `demande_devis`
--

CREATE TABLE `demande_devis` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `discpline` varchar(50) NOT NULL,
  `cours` varchar(50) NOT NULL,
  `objectif` varchar(50) NOT NULL,
  `niveau` varchar(50) NOT NULL,
  `message` varchar(300) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `demande_devis`
--

INSERT INTO `demande_devis` (`id`, `email`, `discpline`, `cours`, `objectif`, `niveau`, `message`, `date`) VALUES
(1, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(2, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(3, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(4, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(5, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(6, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(7, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(8, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(9, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(10, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(11, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(12, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(13, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(14, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(15, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(16, 'hassenkh2002@gmail.com', 'collectif', 'Yoga', 'Prise', 'debutant', 'hassen khlifi ', '2025-04-05'),
(17, 'contact@hassenkhlifi.com', 'collectif', 'Renforcement', 'Prise', 'avance', 'hello world its me ', '2025-04-05'),
(18, 'hassenkh2002@gmail.com', 'collectif', 'Fitness', 'Amélioration', 'intermediaire', 'je veux avoir un devis personnalisé ', '2025-04-05'),
(19, 'hassenkh2002@gmail.com', 'collectif', 'Fitness', 'Amélioration', 'intermediaire', 'je veux avoir un devis personnalisé ', '2025-04-05'),
(20, 'hassenkh2002@gmail.com', 'collectif', 'Fitness', 'Amélioration', 'intermediaire', 'je veux avoir un devis personnalisé ', '2025-04-05'),
(21, 'hassenkh2002@gmail.com', 'collectif', 'Fitness', 'Amélioration', 'intermediaire', 'je veux avoir un devis personnalisé ', '2025-04-05');

-- --------------------------------------------------------

--
-- Table structure for table `inscriptions`
--

CREATE TABLE `inscriptions` (
  `id_user` int(11) NOT NULL,
  `id_activite` int(11) NOT NULL,
  `date_inscription` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inscriptions`
--

INSERT INTO `inscriptions` (`id_user`, `id_activite`, `date_inscription`) VALUES
(3, 0, '2025-04-04'),
(3, 1, '2025-04-04'),
(3, 2, '2025-04-04'),
(3, 3, '2025-04-04'),
(3, 4, '2025-04-04'),
(3, 5, '2025-04-04'),
(3, 6, '2025-04-04');

-- --------------------------------------------------------

--
-- Table structure for table `usres`
--

CREATE TABLE `usres` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `tel` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `date_naissance` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usres`
--

INSERT INTO `usres` (`id`, `nom`, `prenom`, `tel`, `email`, `date_naissance`, `gender`, `password`) VALUES
(1, 'KHLIFI', 'HASSEN', '0450508159', 'hassenkh2002@gmail.com', '2025-04-02', 'male', 'test'),
(2, 'mohamed', 'khalfallah', '0121253233', 'hassenkhlifi2002@gmail.com', '2002-01-20', 'male', 'test');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activite`
--
ALTER TABLE `activite`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`avis_id`);

--
-- Indexes for table `demande_devis`
--
ALTER TABLE `demande_devis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD PRIMARY KEY (`id_user`,`id_activite`);

--
-- Indexes for table `usres`
--
ALTER TABLE `usres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activite`
--
ALTER TABLE `activite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `avis`
--
ALTER TABLE `avis`
  MODIFY `avis_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `demande_devis`
--
ALTER TABLE `demande_devis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `usres`
--
ALTER TABLE `usres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
