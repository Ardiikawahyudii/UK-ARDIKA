-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 01:43 PM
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
-- Database: `praukk`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `kode_buku` varchar(10) NOT NULL,
  `nama_buku` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`kode_buku`, `nama_buku`, `kategori`, `penerbit`, `tahun_terbit`) VALUES
('AK1', 'Dasar Akuntansi 1', 'Produktif', 'Novi Damayanto', '2021'),
('CAC1', 'Coding Academy Camp', 'Pendidikan', 'Dika Praditya Saputra', '2026'),
('DP', 'Dunia Peri', 'Novel', 'Adinda Natasya', '2022'),
('DP2', 'Dunia Peri 1', 'Novel', 'Adinda Natasya', '2023'),
('DP3', 'Dunia Peri 3', 'Novel', 'Adinda Natasya', '2025'),
('GM00', 'Gajah Madha', 'Sejarah', 'Dika Praditya Saputra', '2022'),
('JKI2', 'Si Juki 2', 'Komik', 'Andika irasa', '2019'),
('PH01', 'Dasar Perhotelan', 'Produktif', 'Novi Damayanto', '2026'),
('PH02', 'Dasar Perhotelan di Era DIgital', 'Produktif', 'Novi Damayanto', '2025');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`kode_buku`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
