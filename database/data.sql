-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Erstellungszeit: 18. Dez 2026 um 09:39
-- Server-Version: 10.6.23-MariaDB-0ubuntu0.22.04.1
-- PHP-Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `Runnin_M290_1`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `exemplar`
--

CREATE TABLE `exemplar` (
  `exemplar_id` int(11) NOT NULL,
  `verwendungsart` enum('verkauf','verleih') NOT NULL,
  `zustand` enum('neu','sehr gut','gut','gebraucht') NOT NULL,
  `verkaufspreis` decimal(6,2) DEFAULT NULL,
  `status` enum('verfuegbar','reserviert','ausgeliehen','verkauft') NOT NULL DEFAULT 'verfuegbar',
  `schallplatte_id` int(11) NOT NULL,
  `standort_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `exemplar`
--

INSERT INTO `exemplar` (`exemplar_id`, `verwendungsart`, `zustand`, `verkaufspreis`, `status`, `schallplatte_id`, `standort_id`) VALUES
(1, 'verkauf', 'neu', 34.90, 'verfuegbar', 2, 1),
(2, 'verkauf', 'neu', 34.90, 'verfuegbar', 3, 1),
(3, 'verkauf', 'neu', 34.90, 'verfuegbar', 4, 1),
(4, 'verkauf', 'neu', 34.90, 'verfuegbar', 5, 1),
(5, 'verkauf', 'neu', 34.90, 'verfuegbar', 6, 1),
(6, 'verkauf', 'neu', 34.90, 'verfuegbar', 7, 1),
(7, 'verkauf', 'neu', 34.90, 'verfuegbar', 8, 1),
(8, 'verkauf', 'neu', 34.90, 'verfuegbar', 9, 1),
(9, 'verkauf', 'neu', 34.90, 'verfuegbar', 10, 1),
(10, 'verkauf', 'neu', 34.90, 'verfuegbar', 11, 1),
(11, 'verkauf', 'neu', 34.90, 'verfuegbar', 12, 1),
(12, 'verkauf', 'neu', 34.90, 'verfuegbar', 13, 1),
(13, 'verkauf', 'neu', 34.90, 'verfuegbar', 14, 1),
(14, 'verkauf', 'neu', 34.90, 'verfuegbar', 15, 1),
(15, 'verkauf', 'neu', 34.90, 'verfuegbar', 16, 1),
(16, 'verkauf', 'neu', 34.90, 'verfuegbar', 17, 1),
(17, 'verkauf', 'neu', 34.90, 'verfuegbar', 18, 1),
(18, 'verkauf', 'neu', 34.90, 'verfuegbar', 19, 1),
(19, 'verkauf', 'neu', 34.90, 'verfuegbar', 20, 1),
(20, 'verkauf', 'neu', 34.90, 'verfuegbar', 21, 1),
(21, 'verkauf', 'neu', 34.90, 'verfuegbar', 22, 1),
(22, 'verkauf', 'neu', 34.90, 'verfuegbar', 23, 1),
(23, 'verkauf', 'neu', 34.90, 'verfuegbar', 24, 1),
(24, 'verkauf', 'neu', 34.90, 'verfuegbar', 25, 1),
(25, 'verkauf', 'neu', 34.90, 'verfuegbar', 26, 1),
(26, 'verkauf', 'neu', 34.90, 'verfuegbar', 27, 1),
(27, 'verkauf', 'neu', 34.90, 'verfuegbar', 28, 1),
(28, 'verkauf', 'neu', 34.90, 'verfuegbar', 29, 1),
(29, 'verkauf', 'neu', 34.90, 'verfuegbar', 30, 1),
(30, 'verkauf', 'neu', 34.90, 'verfuegbar', 31, 1),
(31, 'verkauf', 'neu', 34.90, 'verfuegbar', 32, 1),
(32, 'verkauf', 'neu', 34.90, 'verfuegbar', 33, 1),
(33, 'verkauf', 'neu', 34.90, 'verfuegbar', 34, 1),
(34, 'verkauf', 'neu', 34.90, 'verfuegbar', 35, 1),
(35, 'verkauf', 'neu', 34.90, 'verkauft', 36, 1),
(36, 'verkauf', 'neu', 34.90, 'verfuegbar', 37, 1),
(37, 'verkauf', 'neu', 34.90, 'verfuegbar', 38, 1),
(38, 'verkauf', 'neu', 34.90, 'verkauft', 39, 1),
(39, 'verkauf', 'neu', 34.90, 'verfuegbar', 40, 1),
(40, 'verkauf', 'neu', 34.90, 'verfuegbar', 41, 1),
(41, 'verkauf', 'neu', 34.90, 'verfuegbar', 42, 1),
(42, 'verkauf', 'neu', 34.90, 'verfuegbar', 43, 1),
(43, 'verkauf', 'neu', 34.90, 'verfuegbar', 44, 1),
(44, 'verkauf', 'neu', 34.90, 'verfuegbar', 45, 1),
(45, 'verkauf', 'neu', 34.90, 'verfuegbar', 46, 1),
(46, 'verkauf', 'neu', 34.90, 'verfuegbar', 55, 1),
(47, 'verkauf', 'neu', 34.90, 'verfuegbar', 47, 1),
(48, 'verkauf', 'neu', 34.90, 'verfuegbar', 48, 1),
(49, 'verkauf', 'neu', 34.90, 'verfuegbar', 49, 1),
(50, 'verkauf', 'neu', 34.90, 'verfuegbar', 50, 1),
(51, 'verkauf', 'neu', 34.90, 'verfuegbar', 51, 1),
(52, 'verkauf', 'neu', 34.90, 'verfuegbar', 52, 1),
(53, 'verkauf', 'neu', 34.90, 'verfuegbar', 53, 1),
(54, 'verkauf', 'neu', 34.90, 'verfuegbar', 54, 1),
(64, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 2, 2),
(65, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 3, 2),
(66, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 4, 2),
(67, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 5, 2),
(68, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 6, 2),
(69, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 7, 2),
(70, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 8, 2),
(71, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 9, 2),
(72, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 12, 2),
(73, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 13, 2),
(74, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 14, 2),
(75, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 16, 2),
(76, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 19, 2),
(77, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 20, 2),
(78, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 21, 2),
(79, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 22, 2),
(80, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 23, 2),
(81, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 24, 2),
(82, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 35, 2),
(83, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 38, 2),
(84, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 39, 2),
(85, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 47, 2),
(86, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 48, 2),
(87, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 49, 2),
(88, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 51, 2),
(89, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 52, 2),
(90, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 53, 2),
(91, 'verkauf', 'gebraucht', 22.90, 'verfuegbar', 54, 2),
(95, 'verleih', 'sehr gut', NULL, 'ausgeliehen', 2, 1),
(96, 'verleih', 'sehr gut', NULL, 'verfuegbar', 3, 1),
(97, 'verleih', 'sehr gut', NULL, 'verfuegbar', 4, 1),
(98, 'verleih', 'sehr gut', NULL, 'verfuegbar', 5, 1),
(99, 'verleih', 'sehr gut', NULL, 'verfuegbar', 6, 1),
(100, 'verleih', 'sehr gut', NULL, 'verfuegbar', 7, 1),
(101, 'verleih', 'sehr gut', NULL, 'verfuegbar', 8, 1),
(102, 'verleih', 'sehr gut', NULL, 'verfuegbar', 9, 1),
(103, 'verleih', 'sehr gut', NULL, 'verfuegbar', 12, 1),
(104, 'verleih', 'sehr gut', NULL, 'verfuegbar', 13, 1),
(105, 'verleih', 'sehr gut', NULL, 'verfuegbar', 14, 1),
(106, 'verleih', 'sehr gut', NULL, 'verfuegbar', 15, 1),
(107, 'verleih', 'sehr gut', NULL, 'verfuegbar', 22, 1),
(108, 'verleih', 'sehr gut', NULL, 'ausgeliehen', 23, 1),
(109, 'verleih', 'sehr gut', NULL, 'verfuegbar', 24, 1),
(110, 'verleih', 'sehr gut', NULL, 'verfuegbar', 35, 1),
(111, 'verleih', 'sehr gut', NULL, 'verfuegbar', 36, 1),
(112, 'verleih', 'sehr gut', NULL, 'verfuegbar', 37, 1),
(113, 'verleih', 'sehr gut', NULL, 'verfuegbar', 47, 1),
(114, 'verleih', 'sehr gut', NULL, 'ausgeliehen', 48, 1),
(115, 'verleih', 'sehr gut', NULL, 'verfuegbar', 49, 1),
(116, 'verleih', 'sehr gut', NULL, 'verfuegbar', 50, 1),
(117, 'verleih', 'sehr gut', NULL, 'verfuegbar', 51, 1),
(118, 'verleih', 'sehr gut', NULL, 'verfuegbar', 52, 1),
(119, 'verleih', 'sehr gut', NULL, 'ausgeliehen', 53, 1),
(120, 'verleih', 'sehr gut', NULL, 'verfuegbar', 54, 1),
(126, 'verkauf', 'neu', 34.90, 'verfuegbar', 2, 1),
(127, 'verkauf', 'neu', 34.90, 'verfuegbar', 9, 1),
(128, 'verkauf', 'neu', 34.90, 'verfuegbar', 11, 1),
(129, 'verkauf', 'neu', 34.90, 'verfuegbar', 23, 1),
(130, 'verkauf', 'neu', 34.90, 'verfuegbar', 36, 1),
(131, 'verkauf', 'neu', 34.90, 'verfuegbar', 50, 1),
(132, 'verkauf', 'neu', 34.90, 'verfuegbar', 54, 1),
(133, 'verkauf', 'neu', 34.90, 'verfuegbar', 27, 2),
(134, 'verkauf', 'neu', 34.90, 'verfuegbar', 28, 2),
(135, 'verkauf', 'neu', 34.90, 'verfuegbar', 42, 2),
(136, 'verkauf', 'neu', 34.90, 'verfuegbar', 44, 2),
(137, 'verkauf', 'neu', 34.90, 'verfuegbar', 55, 2);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `genre`
--

CREATE TABLE `genre` (
  `genre_id` int(11) NOT NULL,
  `bezeichnung` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `genre`
--

INSERT INTO `genre` (`genre_id`, `bezeichnung`) VALUES
(8, 'Elektronik'),
(5, 'Grunge'),
(3, 'Hip-Hop'),
(6, 'Metal'),
(2, 'Pop'),
(7, 'Punk'),
(9, 'Reggae'),
(1, 'Rock'),
(4, 'Soul');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kuenstler`
--

CREATE TABLE `kuenstler` (
  `kuenstler_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `herkunftsland` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `kuenstler`
--

INSERT INTO `kuenstler` (`kuenstler_id`, `name`, `herkunftsland`) VALUES
(1, 'Pink Floyd', 'Grossbritannien'),
(2, 'The Beatles', 'Grossbritannien'),
(3, 'Amy Winehouse', 'Grossbritannien'),
(4, 'David Bowie', 'Grossbritannien'),
(5, 'Depeche Mode', 'Grossbritannien'),
(6, 'Nina Simone', 'USA'),
(7, 'Michael Jackson', 'USA'),
(8, 'Kendrick Lamar', 'USA'),
(9, 'A$AP Rocky', 'USA'),
(10, 'Red Hot Chili Peppers', 'USA'),
(11, 'Nirvana', 'USA'),
(12, 'Metallica', 'USA'),
(13, 'Green Day', 'USA'),
(14, 'The Killers', 'USA'),
(15, 'Souly', 'Deutschland'),
(16, 'ABBA', 'Schweden'),
(17, 'Bob Marley & The Wailers', 'Jamaika');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kunde`
--

CREATE TABLE `kunde` (
  `kunde_id` int(11) NOT NULL,
  `vorname` varchar(50) DEFAULT NULL,
  `nachname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `kunde`
--

INSERT INTO `kunde` (`kunde_id`, `vorname`, `nachname`, `email`, `telefon`) VALUES
(1, 'Lena', 'Meier', 'lena.meier@example.ch', '+41 79 123 45 67'),
(2, 'Jonas', 'Keller', 'jonas.keller@example.ch', '+41 78 234 56 78'),
(3, 'Mia', 'Fischer', 'mia.fischer@example.ch', NULL),
(4, 'Noah', 'Brunner', 'noah.brunner@example.ch', '+41 76 345 67 89'),
(5, 'Sara', 'Huber', 'sara.huber@example.ch', NULL),
(6, NULL, 'Hotel Seeblick AG', 'events@hotel-seeblick.example.ch', '+41 41 555 12 34'),
(7, NULL, 'Pixelwerk GmbH', 'info@pixelwerk.example.ch', '+41 44 555 98 76');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `reservierung`
--

CREATE TABLE `reservierung` (
  `reservierung_id` int(11) NOT NULL,
  `reserviert_am` datetime NOT NULL DEFAULT current_timestamp(),
  `abholfrist` date DEFAULT NULL,
  `ausgeliehen_am` date DEFAULT NULL,
  `faellig_am` date DEFAULT NULL,
  `zurueckgegeben_am` date DEFAULT NULL,
  `status` enum('reserviert','ausgeliehen','zurueckgegeben','storniert','abgeholt') NOT NULL DEFAULT 'reserviert',
  `kunde_id` int(11) NOT NULL,
  `exemplar_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `reservierung`
--

INSERT INTO `reservierung` (`reservierung_id`, `reserviert_am`, `abholfrist`, `ausgeliehen_am`, `faellig_am`, `zurueckgegeben_am`, `status`, `kunde_id`, `exemplar_id`) VALUES
(1, '2026-12-08 14:30:00', '2026-12-11', NULL, NULL, NULL, 'abgeholt', 1, 35),
(2, '2026-12-01 10:15:00', '2026-12-04', '2026-12-02', '2026-12-16', '2026-12-17', 'zurueckgegeben', 2, 102),
(3, '2026-11-10 16:00:00', '2026-11-13', '2026-11-11', '2026-11-25', '2026-11-24', 'zurueckgegeben', 3, 120),
(4, '2026-11-20 09:45:00', '2026-11-23', NULL, NULL, NULL, 'storniert', 4, 80),
(5, '2026-12-03 11:00:00', '2026-12-06', '2026-12-05', '2026-12-19', NULL, 'ausgeliehen', 6, 95),
(6, '2026-12-03 11:00:00', '2026-12-06', '2026-12-05', '2026-12-19', NULL, 'ausgeliehen', 6, 108),
(7, '2026-12-03 11:00:00', '2026-12-06', '2026-12-05', '2026-12-19', NULL, 'ausgeliehen', 6, 114),
(8, '2026-12-03 11:00:00', '2026-12-06', '2026-12-05', '2026-12-19', NULL, 'ausgeliehen', 6, 119),
(9, '2026-12-17 16:44:01', '2026-12-20', '2026-12-17', '2026-12-31', '2026-12-17', 'zurueckgegeben', 7, 116),
(10, '2026-12-17 16:44:07', '2026-12-20', NULL, NULL, NULL, 'storniert', 7, 38),
(11, '2026-12-17 16:44:32', '2026-12-20', NULL, NULL, NULL, 'abgeholt', 7, 38);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `schallplatte`
--

CREATE TABLE `schallplatte` (
  `schallplatte_id` int(11) NOT NULL,
  `titel` varchar(150) NOT NULL,
  `erscheinungsjahr` year(4) DEFAULT NULL,
  `beschreibung` text DEFAULT NULL,
  `bild_url` varchar(255) DEFAULT NULL,
  `kuenstler_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `schallplatte`
--

INSERT INTO `schallplatte` (`schallplatte_id`, `titel`, `erscheinungsjahr`, `beschreibung`, `bild_url`, `kuenstler_id`) VALUES
(2, 'The Dark Side of the Moon', '1973', 'Konzeptalbum über Zeit, Geld und Wahnsinn – einer der Meilensteine der Rockgeschichte.', 'aa8ac61ddc048d992e323e145f011b55.jpg', 1),
(3, 'Wish You Were Here', '1975', 'Hommage an Gründungsmitglied Syd Barrett mit dem legendären Titelsong.', '8bd93d16c4c7b2f6794f00d7cd59617d.jpg', 1),
(4, 'Animals', '1977', 'Gesellschaftskritisches Album mit nur fünf, dafür langen Songs.', '02e35625341ecdc8040eaf5c1eaa8df2.jpg', 1),
(5, 'The Wall', '1979', 'Rockoper über Isolation und Entfremdung, später verfilmt.', '5a0a00c0e2a69853abfb6b7f02e3ee79.jpg', 1),
(6, 'Revolver', '1966', 'Experimentelles Studioalbum, das die Wende der Beatles einleitete.', '47ddc0e41d78dec815cd6fa49e3372bf.jpg', 2),
(7, 'Sgt. Pepper\'s Lonely Hearts Club Band', '1967', 'Farbenfrohes Konzeptalbum und Symbol des Summer of Love.', 'cdf052f86ea95da973f4eded0616a6f2.jpg', 2),
(8, 'The Beatles (White Album)', '1968', 'Doppelalbum mit grosser stilistischer Vielfalt.', '7db81e9e6c21fea64493a67f765029bf.jpg', 2),
(9, 'Abbey Road', '1969', 'Das letzte gemeinsam aufgenommene Album mit dem berühmten Zebrastreifen-Cover.', '4da30345133a2639889f2281c31428f0.jpg', 2),
(10, 'Frank', '2003', 'Jazziges Debütalbum mit ehrlichen, persönlichen Texten.', 'f13b643bc1b6628b2cb9a927d98e8867.jpg', 3),
(11, 'Back to Black', '2006', 'Retro-Soul im Stil der 60er Jahre, mehrfach mit Grammys ausgezeichnet.', '40b7cb92842ebabe007db13247dc4ea0.jpg', 3),
(12, 'Hunky Dory', '1971', 'Klavierlastiges Album mit Klassikern wie «Life on Mars?».', '085b0f14e7fa35d7fa2d4ad88b70c07b.jpg', 4),
(13, 'The Rise and Fall of Ziggy Stardust and the Spiders from Mars', '1972', 'Glamrock-Konzeptalbum über einen ausserirdischen Rockstar.', 'f9e5cb41b2534c74cb72b3e9646133c1.jpg', 4),
(14, 'Heroes', '1977', 'In Berlin aufgenommen, Teil der berühmten Berlin-Trilogie.', '6473183567da4ae2a89dac55495a624a.jpg', 4),
(15, 'Blackstar', '2016', 'Bowies letztes Album, erschienen zwei Tage vor seinem Tod.', '85077e7b8b637a9e1aebaf9a114a2457.jpg', 4),
(16, 'Music for the Masses', '1987', 'Synthie-Pop mit dunkler Atmosphäre und Hits wie «Never Let Me Down Again».', '0c8ae1a9d1b220b25e1926cd2c32afdc.jpg', 5),
(17, 'Violator', '1990', 'Erfolgreichstes Album der Band mit «Enjoy the Silence» und «Personal Jesus».', 'a39e639d8f325cea5010369dc9a78775.jpg', 5),
(18, 'Songs of Faith and Devotion', '1993', 'Rockigeres Album mit Gospel- und Grunge-Einflüssen.', '9221b9c39422d89643bf3faaf0949c31.jpg', 5),
(19, 'Little Girl Blue', '1959', 'Debütalbum zwischen Jazz und Klassik mit «My Baby Just Cares for Me».', 'f417a67684676e5ec93ca48ed23389a4.jpg', 6),
(20, 'I Put a Spell on You', '1965', 'Soul- und Jazzalbum mit dem bekannten Titelsong und «Feeling Good».', '7a6dfedb10e9fe5f0f3456c3e0fe8fa7.jpg', 6),
(21, 'Wild Is the Wind', '1966', 'Gefühlvolle Sammlung von Balladen und Bluesstücken.', '6c683c191b6c383c377d3801512e989c.jpg', 6),
(22, 'Off the Wall', '1979', 'Disco- und Funk-Album, produziert von Quincy Jones.', '7527ca48d2cb194ff6868fef09bc309a.jpg', 7),
(23, 'Thriller', '1982', 'Das meistverkaufte Album aller Zeiten mit «Billie Jean» und «Beat It».', '84bf341d716c5a92450446f9031b896f.jpg', 7),
(24, 'Bad', '1987', 'Erstes Album mit fünf Nummer-1-Singles in den USA.', 'b89a7e882892de4f85e23a995a868f87.jpg', 7),
(25, 'good kid, m.A.A.d city', '2012', 'Erzählt die Jugend in Compton wie einen Film.', '8f8bf3646c1607931a7af485e55127a8.jpg', 8),
(26, 'To Pimp a Butterfly', '2015', 'Mischung aus Hip-Hop, Jazz und Funk mit politischen Texten.', '63221c894b1ab686d90c4a237bcce534.jpg', 8),
(27, 'DAMN.', '2017', 'Als erstes Hip-Hop-Album mit dem Pulitzer-Preis ausgezeichnet.', '464cb4ed450420fd8f88c00d904131c3.jpg', 8),
(28, 'GNX', '2024', 'Überraschend veröffentlichtes Album mit «Not Like Us».', 'dadf26a7ce3e5ed917eccbe330a1f076.jpg', 8),
(29, 'Long. Live. ASAP', '2013', 'Debütalbum, das auf Platz 1 der US-Charts einstieg.', '3e42027ce372568dc4b4624688e5f95b.jpg', 9),
(30, 'At. Long. Last. ASAP', '2015', 'Psychedelisch angehauchtes zweites Album.', 'd018e3cbb5495673b484d043ac38b618.jpg', 9),
(31, 'Testing', '2018', 'Experimentelles Album mit ungewöhnlichen Sounds.', '4c15eebcb6de35b93431ac61c086ab97.jpg', 9),
(32, 'Blood Sugar Sex Magik', '1991', 'Durchbruch mit «Under the Bridge» und «Give It Away».', '0b3cfadacd9bd3fea09ba4288919fd04.jpg', 10),
(33, 'Californication', '1999', 'Comeback-Album mit «Scar Tissue» und «Otherside».', 'e745eef5964881e65446bcac0240cd36.jpg', 10),
(34, 'By the Way', '2002', 'Melodischeres Album mit viel Gesang und Harmonien.', '422ed731a3ee4bee2da92c60e66ee370.jpg', 10),
(35, 'Bleach', '1989', 'Rohes Debütalbum, aufgenommen für wenige hundert Dollar.', '10bd774c9de50c375d1bea6090cca6e9.jpg', 11),
(36, 'Nevermind', '1991', 'Brachte Grunge in den Mainstream mit «Smells Like Teen Spirit».', '94c829a8de1e02ee49f18195eadff247.jpg', 11),
(37, 'In Utero', '1993', 'Rauer und härter, produziert von Steve Albini.', '6dd9c59c194376dcdc3bee2b10e107dc.jpg', 11),
(38, 'Master of Puppets', '1986', 'Gilt als eines der besten Thrash-Metal-Alben überhaupt.', 'f2584affd6f0cadf5ea8ec8b09afddb1.jpg', 12),
(39, '...And Justice for All', '1988', 'Lange, komplexe Songs, darunter «One».', '71bc10e33c3a0384d04eefe982c7768b.jpg', 12),
(40, 'Metallica (Black Album)', '1991', 'Erfolgreichstes Album mit «Enter Sandman» und «Nothing Else Matters».', '251326d44f432895ee24a4277f919879.jpg', 12),
(41, 'Dookie', '1994', 'Punkrock-Durchbruch mit «Basket Case» und «When I Come Around».', '48adf93a27b0c21d8621f9460c42fa71.jpg', 13),
(42, 'American Idiot', '2004', 'Politische Punk-Rockoper, später als Musical aufgeführt.', '083e4e69846cb355c498dd3f6311cba5.jpg', 13),
(43, '21st Century Breakdown', '2009', 'Zweite Rockoper der Band, erzählt in drei Akten.', 'e9970a1592b80b3533c3460d28390790.jpg', 13),
(44, 'Hot Fuss', '2004', 'Debütalbum mit «Mr. Brightside» und «Somebody Told Me».', 'bb80ec92ae4f7f5a37292f7136375279.jpg', 14),
(45, 'Sam\'s Town', '2006', 'Von Bruce Springsteen inspiriertes Album mit «When You Were Young».', 'a040b928021e3e749466b86556548a78.jpg', 14),
(46, 'Day & Age', '2008', 'Poppiger und tanzbarer, mit dem Hit «Human».', '75a027a7b473fdf1ff70e7244dc3ada5.jpg', 14),
(47, 'Waterloo', '1974', 'Album zum Eurovision-Siegersong von 1974.', '866ce39734ad9b7ed3308606d68d0adc.jpg', 16),
(48, 'Arrival', '1976', 'Enthält «Dancing Queen» und «Knowing Me, Knowing You».', '3b4871c14d383d060838a55dbdb936c5.jpg', 16),
(49, 'Voulez-Vous', '1979', 'Disco-geprägtes Album aus der Hochphase der Band.', 'ea8368df0c7c99eb85409a051081b69d.jpg', 16),
(50, 'ABBA Gold', '1992', 'Best-of-Sammlung und eines der meistverkauften Alben weltweit.', '0ac839a90a3be1d8029be622e231a584.jpg', 16),
(51, 'Catch a Fire', '1973', 'Erstes Album beim Label Island, brachte Reggae nach Europa.', '3f22964949656e0b5e9de4027bac8be4.jpg', 17),
(52, 'Natty Dread', '1974', 'Enthält die Studioversion von «No Woman, No Cry».', '9d8fbf24244f9a3681761bbd9b1ffcf0.jpg', 17),
(53, 'Exodus', '1977', 'In London aufgenommen, mit «Jamming» und «Three Little Birds».', '8da84cd3786c553d38197cae5b92ceee.jpg', 17),
(54, 'Legend', '1984', 'Best-of-Sammlung und das bekannteste Reggae-Album überhaupt.', '042006b4c98e4fa079a8a8a2555e739d.jpg', 17),
(55, 'Bossbaby Tape', '2024', 'Ein Mixtape des deutschen Rappers Souly, das experimentellen Cloud Rap, melodische Beats und emotionale Texte vereint. Bekannte Songs sind Bundeswehr, Herz schwer und Pferde Emblem.', '2439536256816cf5df186d74cbc2ae41.jpg', 15);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `schallplatte_genre`
--

CREATE TABLE `schallplatte_genre` (
  `schallplatte_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `schallplatte_genre`
--

INSERT INTO `schallplatte_genre` (`schallplatte_id`, `genre_id`) VALUES
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(6, 2),
(7, 1),
(7, 2),
(8, 1),
(8, 2),
(9, 1),
(9, 2),
(10, 2),
(10, 4),
(11, 2),
(11, 4),
(12, 1),
(12, 2),
(13, 1),
(13, 2),
(14, 1),
(14, 2),
(15, 1),
(15, 2),
(16, 2),
(16, 8),
(17, 2),
(17, 8),
(18, 2),
(18, 8),
(19, 4),
(20, 4),
(21, 4),
(22, 2),
(22, 4),
(23, 2),
(23, 4),
(24, 2),
(24, 4),
(25, 3),
(26, 3),
(27, 3),
(28, 3),
(29, 3),
(30, 3),
(31, 3),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(35, 5),
(36, 1),
(36, 5),
(37, 1),
(37, 5),
(38, 1),
(38, 6),
(39, 1),
(39, 6),
(40, 1),
(40, 6),
(41, 1),
(41, 7),
(42, 1),
(42, 7),
(43, 1),
(43, 7),
(44, 1),
(44, 2),
(45, 1),
(45, 2),
(46, 1),
(46, 2),
(47, 2),
(48, 2),
(49, 2),
(50, 2),
(51, 9),
(52, 9),
(53, 9),
(54, 9),
(55, 3);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `standort`
--

CREATE TABLE `standort` (
  `standort_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `adresse` varchar(150) NOT NULL,
  `plz` varchar(10) NOT NULL,
  `ort` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `standort`
--

INSERT INTO `standort` (`standort_id`, `name`, `adresse`, `plz`, `ort`) VALUES
(1, 'SPINNIN\' Luzern', 'Löwenstrasse 12', '6004', 'Luzern'),
(2, 'SPINNIN\' Zürich', 'Langstrasse 120', '8004', 'Zürich');

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `exemplar`
--
ALTER TABLE `exemplar`
  ADD PRIMARY KEY (`exemplar_id`),
  ADD KEY `schallplatte_id` (`schallplatte_id`),
  ADD KEY `standort_id` (`standort_id`);

--
-- Indizes für die Tabelle `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`genre_id`),
  ADD UNIQUE KEY `bezeichnung` (`bezeichnung`);

--
-- Indizes für die Tabelle `kuenstler`
--
ALTER TABLE `kuenstler`
  ADD PRIMARY KEY (`kuenstler_id`);

--
-- Indizes für die Tabelle `kunde`
--
ALTER TABLE `kunde`
  ADD PRIMARY KEY (`kunde_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indizes für die Tabelle `reservierung`
--
ALTER TABLE `reservierung`
  ADD PRIMARY KEY (`reservierung_id`),
  ADD KEY `kunde_id` (`kunde_id`),
  ADD KEY `exemplar_id` (`exemplar_id`);

--
-- Indizes für die Tabelle `schallplatte`
--
ALTER TABLE `schallplatte`
  ADD PRIMARY KEY (`schallplatte_id`),
  ADD KEY `kuenstler_id` (`kuenstler_id`);

--
-- Indizes für die Tabelle `schallplatte_genre`
--
ALTER TABLE `schallplatte_genre`
  ADD PRIMARY KEY (`schallplatte_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indizes für die Tabelle `standort`
--
ALTER TABLE `standort`
  ADD PRIMARY KEY (`standort_id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `exemplar`
--
ALTER TABLE `exemplar`
  MODIFY `exemplar_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `genre`
--
ALTER TABLE `genre`
  MODIFY `genre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT für Tabelle `kuenstler`
--
ALTER TABLE `kuenstler`
  MODIFY `kuenstler_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT für Tabelle `kunde`
--
ALTER TABLE `kunde`
  MODIFY `kunde_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT für Tabelle `reservierung`
--
ALTER TABLE `reservierung`
  MODIFY `reservierung_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT für Tabelle `schallplatte`
--
ALTER TABLE `schallplatte`
  MODIFY `schallplatte_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT für Tabelle `standort`
--
ALTER TABLE `standort`
  MODIFY `standort_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `exemplar`
--
ALTER TABLE `exemplar`
  ADD CONSTRAINT `exemplar_ibfk_1` FOREIGN KEY (`schallplatte_id`) REFERENCES `schallplatte` (`schallplatte_id`),
  ADD CONSTRAINT `exemplar_ibfk_2` FOREIGN KEY (`standort_id`) REFERENCES `standort` (`standort_id`);

--
-- Constraints der Tabelle `reservierung`
--
ALTER TABLE `reservierung`
  ADD CONSTRAINT `reservierung_ibfk_1` FOREIGN KEY (`kunde_id`) REFERENCES `kunde` (`kunde_id`),
  ADD CONSTRAINT `reservierung_ibfk_2` FOREIGN KEY (`exemplar_id`) REFERENCES `exemplar` (`exemplar_id`);

--
-- Constraints der Tabelle `schallplatte`
--
ALTER TABLE `schallplatte`
  ADD CONSTRAINT `schallplatte_ibfk_1` FOREIGN KEY (`kuenstler_id`) REFERENCES `kuenstler` (`kuenstler_id`);

--
-- Constraints der Tabelle `schallplatte_genre`
--
ALTER TABLE `schallplatte_genre`
  ADD CONSTRAINT `schallplatte_genre_ibfk_1` FOREIGN KEY (`schallplatte_id`) REFERENCES `schallplatte` (`schallplatte_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schallplatte_genre_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genre` (`genre_id`) ON DELETE CASCADE;
--
-- Preisregel (CHECK). phpMyAdmin lässt sie beim Export weg, darum hier von Hand ergänzt.
--
ALTER TABLE `exemplar`
  ADD CONSTRAINT `preis_regel` CHECK ((`verwendungsart` = 'verkauf' AND `verkaufspreis` IS NOT NULL AND `verkaufspreis` > 0) OR (`verwendungsart` = 'verleih' AND `verkaufspreis` IS NULL));
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
