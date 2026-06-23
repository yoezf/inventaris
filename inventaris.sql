-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 23, 2026 at 04:32 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama_barang`, `stok`, `created_at`) VALUES
(1, 'Kertas A4 (Rim)', 50, '2026-06-23 16:20:58'),
(2, 'Pulpen Hitam', 100, '2026-06-23 16:20:58'),
(3, 'Pensil 2B', 100, '2026-06-23 16:20:58'),
(4, 'Spidol Marker Putih', 20, '2026-06-23 16:20:58'),
(5, 'Penghapus', 15, '2026-06-23 16:20:58'),
(6, 'Buku Catatan', 40, '2026-06-23 16:20:58'),
(7, 'Staples', 5, '2026-06-23 16:20:58'),
(8, 'Isi Staples', 50, '2026-06-23 16:20:58'),
(9, 'Lakban Bening', 15, '2026-06-23 16:20:58'),
(10, 'Gunting', 9, '2026-06-23 16:20:58');

-- --------------------------------------------------------

--
-- Table structure for table `peminjam`
--

CREATE TABLE `peminjam` (
  `id` int NOT NULL,
  `nama` varchar(150) NOT NULL,
  `team_id` int NOT NULL,
  `role` enum('leader','anggota') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjam`
--

INSERT INTO `peminjam` (`id`, `nama`, `team_id`, `role`, `created_at`) VALUES
(1, 'Armada Suratman', 1, 'anggota', '2026-06-23 16:14:45'),
(2, 'Siti Anjelika', 1, 'anggota', '2026-06-23 16:14:45'),
(3, 'Rosvina Kalman', 1, 'anggota', '2026-06-23 16:14:45'),
(4, 'Muhammad Fathurrahman', 1, 'anggota', '2026-06-23 16:14:45'),
(5, 'Fitria Ningsih', 1, 'anggota', '2026-06-23 16:14:45'),
(6, 'Aslam Muzaky', 1, 'anggota', '2026-06-23 16:14:45'),
(7, 'Alhadid Azier', 1, 'anggota', '2026-06-23 16:14:45'),
(8, 'Ananda Rayhan Barizky', 1, 'anggota', '2026-06-23 16:14:45'),
(9, 'Naila Moza', 1, 'anggota', '2026-06-23 16:14:45'),
(10, 'Raneu Aprianti', 2, 'leader', '2026-06-23 16:14:45'),
(11, 'Auliya Nur Amanda', 2, 'anggota', '2026-06-23 16:14:45'),
(12, 'Nurul Alfiani', 2, 'anggota', '2026-06-23 16:14:45'),
(13, 'Novelya Arzena Levia', 2, 'anggota', '2026-06-23 16:14:45'),
(14, 'Iwan Setiawan', 2, 'anggota', '2026-06-23 16:14:45'),
(15, 'Achmad Chumayri', 2, 'anggota', '2026-06-23 16:14:45'),
(16, 'Kaila Rahmalia Agustin', 2, 'anggota', '2026-06-23 16:14:45'),
(17, 'Muhammad Dzikrullah', 2, 'anggota', '2026-06-23 16:14:45'),
(18, 'Doni Setiawan', 2, 'anggota', '2026-06-23 16:14:45'),
(19, 'Hudri Ramadan', 2, 'anggota', '2026-06-23 16:14:45'),
(20, 'Siti Annisa\'tulalawiyah', 3, 'leader', '2026-06-23 16:14:45'),
(21, 'Dzulfikri Hidayattuloh', 3, 'anggota', '2026-06-23 16:14:45'),
(22, 'Evandra Na\'zim', 3, 'anggota', '2026-06-23 16:14:45'),
(23, 'Muhammad Yusuf', 3, 'anggota', '2026-06-23 16:14:45'),
(24, 'Nurul Intan', 3, 'anggota', '2026-06-23 16:14:45'),
(25, 'Erna Septiana', 3, 'anggota', '2026-06-23 16:14:45'),
(26, 'Siti Nurhalizah', 3, 'anggota', '2026-06-23 16:14:45'),
(27, 'Olivia Regina Tambunan', 3, 'anggota', '2026-06-23 16:14:45'),
(28, 'Aulia Alfath', 3, 'anggota', '2026-06-23 16:14:45'),
(29, 'Revo Jeza Pratama', 3, 'anggota', '2026-06-23 16:14:45'),
(30, 'Sulistiowati', 3, 'anggota', '2026-06-23 16:14:45'),
(31, 'Rico Kurniawan', 4, 'leader', '2026-06-23 16:14:45'),
(32, 'Ayu Altsani Andayani', 4, 'anggota', '2026-06-23 16:14:45'),
(33, 'Ahmad Arif Kiana', 4, 'anggota', '2026-06-23 16:14:45'),
(34, 'Niken Dwi Sholehatun', 4, 'anggota', '2026-06-23 16:14:45'),
(35, 'Abdan Syakuro', 4, 'anggota', '2026-06-23 16:14:45'),
(36, 'Galih Widjaya Kusuma', 4, 'anggota', '2026-06-23 16:14:45'),
(37, 'Ananda Tiara Putri', 4, 'anggota', '2026-06-23 16:14:45'),
(38, 'Bagus Rizky Jumahadi', 4, 'anggota', '2026-06-23 16:14:45'),
(39, 'Putra Setiawan', 4, 'anggota', '2026-06-23 16:14:45'),
(40, 'Bunga Kirana', 4, 'anggota', '2026-06-23 16:14:45'),
(41, 'Muhammad Al farizi Abdullah', 5, 'leader', '2026-06-23 16:14:45'),
(42, 'Jeni Aulia', 5, 'anggota', '2026-06-23 16:14:45'),
(43, 'Muhamad Ali', 5, 'anggota', '2026-06-23 16:14:45'),
(44, 'Ahmad Faisal', 5, 'anggota', '2026-06-23 16:14:45'),
(45, 'Candra Bahtiar', 5, 'anggota', '2026-06-23 16:14:45'),
(46, 'Ayu Safitri', 5, 'anggota', '2026-06-23 16:14:45'),
(47, 'Anwar Nasrulloh Hoer', 5, 'anggota', '2026-06-23 16:14:45'),
(48, 'Wisnu Aditia', 5, 'anggota', '2026-06-23 16:14:45'),
(49, 'Amey Jumayni Fasslah', 5, 'anggota', '2026-06-23 16:14:45'),
(50, 'Mira Antika', 5, 'anggota', '2026-06-23 16:14:45'),
(51, 'Muhammad I\'dil Akbar', 5, 'anggota', '2026-06-23 16:14:45'),
(52, 'Saepul Jamiludin', 6, 'leader', '2026-06-23 16:14:45'),
(53, 'Luhur Tegar Sahaja', 6, 'anggota', '2026-06-23 16:14:45'),
(54, 'Anisa Nurmala Sari', 6, 'anggota', '2026-06-23 16:14:45'),
(55, 'Yefta Deni Setiawan', 6, 'anggota', '2026-06-23 16:14:45'),
(56, 'Retno Diwanti', 6, 'anggota', '2026-06-23 16:14:45'),
(57, 'Arif Rifaldi', 6, 'anggota', '2026-06-23 16:14:45'),
(58, 'Ayu Anjani', 6, 'anggota', '2026-06-23 16:14:45'),
(59, 'Sindianti', 6, 'anggota', '2026-06-23 16:14:45'),
(60, 'Michelle Fairen', 6, 'anggota', '2026-06-23 16:14:45'),
(61, 'Faisal Akmaludin', 6, 'anggota', '2026-06-23 16:14:45'),
(62, 'Lucky Chandra', 6, 'anggota', '2026-06-23 16:14:45'),
(63, 'Deva Octaviana', 7, 'leader', '2026-06-23 16:14:45'),
(64, 'M Ridwan Maulana', 7, 'anggota', '2026-06-23 16:14:45'),
(65, 'Yulia daniati', 7, 'anggota', '2026-06-23 16:14:45'),
(66, 'Siti Anindya', 7, 'anggota', '2026-06-23 16:14:45'),
(67, 'Dafit Santoso', 7, 'anggota', '2026-06-23 16:14:45'),
(68, 'Ardhy Rizky Suharyadi', 7, 'anggota', '2026-06-23 16:14:45'),
(69, 'Zahwa', 7, 'anggota', '2026-06-23 16:14:45'),
(70, 'Zulmi Fajar', 7, 'anggota', '2026-06-23 16:14:45'),
(71, 'Hery Ardiansyah', 7, 'anggota', '2026-06-23 16:14:45'),
(72, 'Aang Ramadhan', 7, 'anggota', '2026-06-23 16:14:45'),
(73, 'Riki Athorik', 7, 'anggota', '2026-06-23 16:14:45'),
(74, 'Linsan', 8, 'leader', '2026-06-23 16:14:45'),
(75, 'Rinaldi Lesmana', 8, 'anggota', '2026-06-23 16:14:45'),
(76, 'Nurholipah', 8, 'anggota', '2026-06-23 16:14:45'),
(77, 'Dani Kuswanto', 8, 'anggota', '2026-06-23 16:14:45'),
(78, 'Aulia Sabila', 8, 'anggota', '2026-06-23 16:14:45'),
(79, 'Arya Wira', 8, 'anggota', '2026-06-23 16:14:45'),
(80, 'Novita Dewi', 8, 'anggota', '2026-06-23 16:14:45'),
(81, 'Kosimah Qurrotu Aini', 8, 'anggota', '2026-06-23 16:14:45'),
(82, 'Muhamad Rifa', 8, 'anggota', '2026-06-23 16:14:45'),
(83, 'Samsul', 8, 'anggota', '2026-06-23 16:14:45'),
(84, 'Firhan Agustian', 8, 'anggota', '2026-06-23 16:14:45'),
(85, 'Untung Kurniawan', 9, 'leader', '2026-06-23 16:14:45'),
(86, 'Abdi Surya Negara', 9, 'anggota', '2026-06-23 16:14:45'),
(87, 'Putri Nurhaliza', 9, 'anggota', '2026-06-23 16:14:45'),
(88, 'Dede Nuranisa', 9, 'anggota', '2026-06-23 16:14:45'),
(89, 'Axel Aditya Gunawan', 9, 'anggota', '2026-06-23 16:14:45'),
(90, 'Anggun Prastika', 9, 'anggota', '2026-06-23 16:14:45'),
(91, 'Ahmad Pauji', 9, 'anggota', '2026-06-23 16:14:45'),
(92, 'Firel Pebriansyah', 9, 'anggota', '2026-06-23 16:14:45'),
(93, 'Muhammad Farhan', 9, 'anggota', '2026-06-23 16:14:45'),
(94, 'Maurilla Herasti Eka Putri', 9, 'anggota', '2026-06-23 16:14:45'),
(95, 'Vicky Fajar Ramadhany', 10, 'leader', '2026-06-23 16:14:45'),
(96, 'Andy', 10, 'anggota', '2026-06-23 16:14:45'),
(97, 'Fitra loka', 10, 'anggota', '2026-06-23 16:14:45'),
(98, 'Yogi Marnia Sanam', 10, 'anggota', '2026-06-23 16:14:45'),
(99, 'Norma Anggraeni', 10, 'anggota', '2026-06-23 16:14:45'),
(100, 'Aldinata Giumelar', 10, 'anggota', '2026-06-23 16:14:45'),
(101, 'Pirmansyah', 10, 'anggota', '2026-06-23 16:14:45'),
(102, 'Rifa Zanirah', 10, 'anggota', '2026-06-23 16:14:45'),
(103, 'Algi Ardiansyah', 10, 'anggota', '2026-06-23 16:14:45'),
(104, 'Predy Pratama', 10, 'anggota', '2026-06-23 16:14:45'),
(105, 'Latifah', 10, 'anggota', '2026-06-23 16:14:45'),
(106, 'Fajriyanto', 11, 'leader', '2026-06-23 16:14:45'),
(107, 'M Luthfi Ardiansyah Putra', 11, 'anggota', '2026-06-23 16:14:45'),
(108, 'Ajeng Kinangti', 11, 'anggota', '2026-06-23 16:14:45'),
(109, 'Surya Ade Lesmana', 11, 'anggota', '2026-06-23 16:14:45'),
(110, 'Ahmad Khudori', 11, 'anggota', '2026-06-23 16:14:45'),
(111, 'Kori Auliah Putri', 11, 'anggota', '2026-06-23 16:14:45'),
(112, 'Fachry Ramdhani Rosman', 11, 'anggota', '2026-06-23 16:14:45'),
(113, 'Shinita Theresia', 11, 'anggota', '2026-06-23 16:14:45'),
(114, 'Wa Fia', 11, 'anggota', '2026-06-23 16:14:45'),
(115, 'Ilham Ibnu Riziq', 11, 'anggota', '2026-06-23 16:14:45'),
(116, 'Irnawati', 11, 'anggota', '2026-06-23 16:14:45'),
(117, 'Maida', 12, 'leader', '2026-06-23 16:14:45'),
(118, 'Ananda Eka Putra Jahara', 12, 'anggota', '2026-06-23 16:14:45'),
(119, 'Muhamad Reza', 12, 'anggota', '2026-06-23 16:14:45'),
(120, 'Denis Yudistira', 12, 'anggota', '2026-06-23 16:14:45'),
(121, 'Firman Maulana', 12, 'anggota', '2026-06-23 16:14:45'),
(122, 'Putri Fahtika Rahayu', 12, 'anggota', '2026-06-23 16:14:45'),
(123, 'Muhamad Pikri Ramadan', 12, 'anggota', '2026-06-23 16:14:45'),
(124, 'Nursita Dewi Lestari', 12, 'anggota', '2026-06-23 16:14:45'),
(125, 'Maharani', 12, 'anggota', '2026-06-23 16:14:45'),
(126, 'Rizki Putra Wibowo', 12, 'anggota', '2026-06-23 16:14:45'),
(127, 'Hisan mualim', 12, 'anggota', '2026-06-23 16:14:45'),
(128, 'Muhamad Reja Sutansah', 1, 'leader', '2026-06-23 16:17:36');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int NOT NULL,
  `peminjam_id` int NOT NULL,
  `pengembali_id` int DEFAULT NULL,
  `barang_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `status` enum('dipinjam','dikembalikan') DEFAULT 'dipinjam',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `peminjam_id`, `pengembali_id`, `barang_id`, `jumlah`, `tanggal_pinjam`, `status`, `created_at`) VALUES
(3, 72, NULL, 10, 1, '2026-06-23', 'dipinjam', '2026-06-23 16:22:27'),
(4, 72, NULL, 9, 10, '2026-06-23', 'dipinjam', '2026-06-23 16:22:27'),
(5, 72, NULL, 5, 15, '2026-06-23', 'dipinjam', '2026-06-23 16:22:27'),
(6, 72, NULL, 7, 10, '2026-06-23', 'dipinjam', '2026-06-23 16:22:27');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int NOT NULL,
  `nama_team` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `nama_team`, `created_at`) VALUES
(1, 'A', '2026-06-23 15:38:29'),
(2, 'B', '2026-06-23 15:38:33'),
(3, 'C', '2026-06-23 15:38:36'),
(4, 'D', '2026-06-23 15:38:39'),
(5, 'E', '2026-06-23 15:38:44'),
(6, 'F', '2026-06-23 15:38:47'),
(7, 'G', '2026-06-23 15:38:51'),
(8, 'H', '2026-06-23 15:38:54'),
(9, 'I', '2026-06-23 15:39:03'),
(10, 'J', '2026-06-23 15:39:05'),
(11, 'K', '2026-06-23 15:39:07'),
(12, 'L', '2026-06-23 15:39:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjam`
--
ALTER TABLE `peminjam`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_id` (`team_id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjam_id` (`peminjam_id`),
  ADD KEY `pengembali_id` (`pengembali_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `peminjam`
--
ALTER TABLE `peminjam`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjam`
--
ALTER TABLE `peminjam`
  ADD CONSTRAINT `peminjam_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`peminjam_id`) REFERENCES `peminjam` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`pengembali_id`) REFERENCES `peminjam` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `peminjaman_ibfk_3` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
