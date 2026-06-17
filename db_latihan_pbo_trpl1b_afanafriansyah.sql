-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 17, 2026 at 01:47 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_latihan_pbo_trpl1b_afanafriansyah`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_tiket`
--

CREATE TABLE `tabel_tiket` (
  `id_tiket` int NOT NULL,
  `nama_film` varchar(150) NOT NULL,
  `jadwal_tayang` datetime NOT NULL,
  `jumlah_kursi` int NOT NULL,
  `harga_dasar_tiket` int NOT NULL,
  `jenis_studio` enum('Regular','IMAX','Velvet') NOT NULL,
  `tipe_audio` varchar(50) DEFAULT NULL,
  `lokasi_baris` varchar(10) DEFAULT NULL,
  `kacamata_3d_id` varchar(50) DEFAULT NULL,
  `efek_gerak_fitur` varchar(100) DEFAULT NULL,
  `bantal_selimut_pack` varchar(50) DEFAULT NULL,
  `layanan_butler` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_tiket`
--

INSERT INTO `tabel_tiket` (`id_tiket`, `nama_film`, `jadwal_tayang`, `jumlah_kursi`, `harga_dasar_tiket`, `jenis_studio`, `tipe_audio`, `lokasi_baris`, `kacamata_3d_id`, `efek_gerak_fitur`, `bantal_selimut_pack`, `layanan_butler`) VALUES
(1, 'Avengers: Endgame', '2026-06-20 13:00:00', 2, 40000, 'Regular', 'Dolby Digital', 'Baris G', NULL, NULL, NULL, NULL),
(2, 'Inception', '2026-06-20 15:30:00', 1, 40000, 'Regular', 'Dolby Digital', 'Baris E', NULL, NULL, NULL, NULL),
(3, 'Interstellar', '2026-06-20 18:00:00', 4, 45000, 'Regular', 'DTS:X', 'Baris C', NULL, NULL, NULL, NULL),
(4, 'The Batman', '2026-06-21 10:00:00', 2, 40000, 'Regular', 'Dolby Digital', 'Baris F', NULL, NULL, NULL, NULL),
(5, 'Spiderman: No Way Home', '2026-06-21 14:15:00', 3, 40000, 'Regular', 'Dolby Digital', 'Baris D', NULL, NULL, NULL, NULL),
(6, 'Gundala', '2026-06-21 17:00:00', 1, 35000, 'Regular', 'Dolby Digital', 'Baris H', NULL, NULL, NULL, NULL),
(7, 'KKN di Desa Penari', '2026-06-21 20:00:00', 2, 40000, 'Regular', 'DTS:X', 'Baris A', NULL, NULL, NULL, NULL),
(8, 'Dune: Part Two', '2026-06-20 12:00:00', 2, 60000, 'IMAX', NULL, NULL, 'GL-IMAX-01', 'Standard 3D Screen', NULL, NULL),
(9, 'Oppenheimer', '2026-06-20 16:00:00', 1, 65000, 'IMAX', NULL, NULL, 'GL-IMAX-02', 'Laser Xenon Audio', NULL, NULL),
(10, 'Avatar: The Way of Water', '2026-06-20 20:00:00', 3, 60000, 'IMAX', NULL, NULL, 'GL-IMAX-03', '4D Motion Vibration', NULL, NULL),
(11, 'Top Gun: Maverick', '2026-06-21 11:00:00', 2, 60000, 'IMAX', NULL, NULL, 'GL-IMAX-04', 'Laser Xenon Audio', NULL, NULL),
(12, 'Tenet', '2026-06-21 14:30:00', 2, 60000, 'IMAX', NULL, NULL, 'GL-IMAX-05', 'Standard 3D Screen', NULL, NULL),
(13, 'Jurassic World', '2026-06-21 18:00:00', 4, 60000, 'IMAX', NULL, NULL, 'GL-IMAX-06', '4D Motion Vibration', NULL, NULL),
(14, 'Godzilla x Kong', '2026-06-21 21:30:00', 2, 60000, 'IMAX', NULL, NULL, 'GL-IMAX-07', 'Standard 3D Screen', NULL, NULL),
(15, 'Titanic', '2026-06-20 14:00:00', 2, 100000, 'Velvet', NULL, NULL, NULL, NULL, '2 Bantal + 1 Selimut Premium', 'Standar Butler Service'),
(16, 'The Godfather', '2026-06-20 19:00:00', 2, 120000, 'Velvet', NULL, NULL, NULL, NULL, '4 Bantal + 2 Selimut Premium', 'VIP Food Delivery'),
(17, 'La La Land', '2026-06-21 13:00:00', 2, 100000, 'Velvet', NULL, NULL, NULL, NULL, '2 Bantal + 1 Selimut Premium', 'Standar Butler Service'),
(18, 'Past Lives', '2026-06-21 16:00:00', 2, 100000, 'Velvet', NULL, NULL, NULL, NULL, '2 Bantal + 1 Selimut Premium', 'Standar Butler Service'),
(19, 'Agak Laen', '2026-06-21 18:30:00', 2, 100000, 'Velvet', NULL, NULL, NULL, NULL, '2 Bantal + 1 Selimut Premium', 'VIP Food Delivery'),
(20, 'Exhuma', '2026-06-21 21:00:00', 2, 120000, 'Velvet', NULL, NULL, NULL, NULL, '4 Bantal + 2 Selimut Premium', 'VIP Food Delivery');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  ADD PRIMARY KEY (`id_tiket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  MODIFY `id_tiket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
