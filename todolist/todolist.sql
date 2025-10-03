-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 24, 2025 at 04:53 PM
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
-- Database: `todolist`
--

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id_tugas` int NOT NULL,
  `judul_tugas` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `status` enum('belum selesai','selesai') COLLATE utf8mb4_general_ci DEFAULT 'belum selesai',
  `tanggal_buat` datetime DEFAULT CURRENT_TIMESTAMP,
  `tanggal_selesai` datetime DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `id_user` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id_tugas`, `judul_tugas`, `deskripsi`, `status`, `tanggal_buat`, `tanggal_selesai`, `tanggal_deadline`, `id_user`) VALUES
(6, 'Dance', 'latihan koreografi pohon cabe', 'belum selesai', '2025-06-17 21:50:20', NULL, '2025-06-30 21:41:00', 2),
(7, 'nulis', 'lirik lagu maung belum kelar', 'belum selesai', '2025-06-17 21:51:06', NULL, '2025-06-27 22:51:00', 2),
(8, 'rekaman', 'nyanyi balonku ada 5 dulu bang', 'belum selesai', '2025-06-17 22:10:15', NULL, '2025-06-28 00:10:00', 3),
(10, 'REKAYASA PERANGKAT LUNAK', 'Kerjakan laporan tugas akhir rekayasa perangkat lunak', 'belum selesai', '2025-06-24 23:51:22', NULL, '2025-06-26 23:51:00', 4),
(11, 'KRENOVASI DAN KEWIRAUSAHAAN', 'Kerjakan tugas mandiri 2.3', 'belum selesai', '2025-06-24 23:52:50', NULL, '2025-06-25 23:52:00', 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `email`, `nama`) VALUES
(1, 'wonwoo', '$2y$10$ehDCxp1fjYfHgeFrJxY1geCUl46OoNH4uQV.oOYbeyT2yt48QqHE2', 'jeonwonwoo@gmail.com', ''),
(2, 'Jun Ganteng Banget', '$2y$10$UghX4yUjjmMaY912HkPmUefelH823LxVqGJjWf8jNxBtt56rxoqF6', 'moonjunhui@gmail.com', ''),
(3, 'horangishison', '$2y$10$Vby2IevTiAeEEztiYBRqte/Sq5o7UVoroKtq6HWrbzTL0Uz8hZB86', 'hoshikecebgt@gmail.com', 'Hoshi Maung'),
(4, 'Lutfi.17', '$2y$10$yfGq8.NSYiAzf4TRrR22U.gT.92C9YnXScYT.aC.awHZDHzmotlgC', 'lutfiahdwifitriani.17@gmail.com', 'Lutfiah Dwi Fitriani'),
(5, 'Imas.23', '$2y$10$4pnEbuHElvovxFT/ikoJWu8dThHvPvMCtT.YfUlUNlFMYr71dgBPm', 'imasmasturoh2310@gmail.com', 'Imas Masturoh');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id_tugas`),
  ADD KEY `fk_id_user` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id_tugas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `fk_id_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
