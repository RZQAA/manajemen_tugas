-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 03:15 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manajemen_tugas`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengumpulan`
--

CREATE TABLE `pengumpulan` (
  `id_pengumpulan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `file_tugas` varchar(250) NOT NULL,
  `nilai` int(11) NOT NULL,
  `tanggal_kumpul` date NOT NULL,
  `id_tugas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumpulan`
--

INSERT INTO `pengumpulan` (`id_pengumpulan`, `id_user`, `file_tugas`, `nilai`, `tanggal_kumpul`, `id_tugas`) VALUES
(3, 5, 'file', 80, '2025-10-16', 1),
(4, 3, 'MTK', 90, '2025-10-16', 4),
(5, 2, 'tugas', 100, '2025-10-16', 5),
(6, 4, 'tugas', 90, '2025-10-16', 3),
(11, 10, 'tugas', 80, '2025-10-22', 8),
(12, 9, 'file', 98, '2025-10-08', 9),
(15, 6, 'tugas', 87, '2025-10-09', 10),
(16, 1, 'tugas', 100, '2025-10-07', 2),
(23, 7, 'tugas', 90, '2025-10-08', 7),
(24, 8, 'tugas', 90, '2025-10-09', 6);

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id_tugas` int(11) NOT NULL,
  `nama_tugas` varchar(250) NOT NULL,
  `deskripsi` text NOT NULL,
  `deadline` date NOT NULL,
  `file_tugas` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id_tugas`, `nama_tugas`, `deskripsi`, `deadline`, `file_tugas`) VALUES
(1, 'MTK', 'VARIABLE', '2025-10-16', 'file'),
(2, 'PJOK', 'DRIBLE', '2025-10-02', 'file'),
(3, 'SEJRAH', '1945', '2025-10-22', 'file'),
(4, 'KKRPL', 'PROJECT APK', '2025-11-24', 'file'),
(5, 'KK RPL', 'class diagram', '2025-10-10', 'file'),
(6, 'JEPANG', 'Menulis', '2025-10-16', 'file'),
(7, 'Inggris', 'listening', '2025-10-22', 'file'),
(8, 'agama', 'rangkum', '2025-10-16', 'file'),
(9, 'wowo', 'wea', '2025-10-16', 'file'),
(10, 'dawdsadsadwa', 'dawdsa', '2025-10-16', 'file');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Razaqa', 'RZQ', '1234', 'admin'),
(2, 'flower', 'raaa', '1234', 'user'),
(3, 'Resky', 'resky', '1234', 'user'),
(4, 'Malvin', 'malvin', '1234', 'user'),
(5, 'Hilman', 'hilman', '1234', 'user'),
(6, 'Alfi', 'alfi', '1234', 'admin'),
(7, 'Rizky', 'rizky', '1234', 'admin'),
(8, 'Fitri', 'fitri', '1234', 'admin'),
(9, 'Nessa', 'nessa', '1234', 'user'),
(10, 'Alfian', 'alfian', '1234', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengumpulan`
--
ALTER TABLE `pengumpulan`
  ADD PRIMARY KEY (`id_pengumpulan`),
  ADD UNIQUE KEY `id_tugas` (`id_tugas`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id_tugas`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengumpulan`
--
ALTER TABLE `pengumpulan`
  MODIFY `id_pengumpulan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id_tugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengumpulan`
--
ALTER TABLE `pengumpulan`
  ADD CONSTRAINT `pengumpulan_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `pengumpulan_ibfk_3` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
