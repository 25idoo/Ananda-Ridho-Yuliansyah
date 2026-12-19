-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Waktu pembuatan: 19 Nov 2026 pada 09.53
-- Versi server: 8.0.40
-- Versi PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siakad3db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int NOT NULL,
  `judul` varchar(50) NOT NULL,
  `isipengumuman` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isipengumuman`, `waktu`) VALUES
(1, 'Tes Pengumuman 1', 'Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman ', '2026-11-12 09:08:26'),
(2, 'Tes Pengumuman 2', 'Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman 2Tes Pengumuman ', '2026-11-10 09:08:26'),
(4, 'dsafsdf', 'sdfsdfs', '2026-11-12 09:19:36'),
(5, 'sdfsdf', 'sdgfsdgs', '2026-11-12 16:44:29'),
(7, 'Tes Pengumuman 3', 'Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman 1Tes Pengumuman ', '2026-11-19 16:18:49'),
(8, 'Contoh', 'Contoh juga', '2026-11-19 16:19:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `user`, `pass`, `role`) VALUES
(1, 'dosen1', 'f499263a253447dd5cb68dafb9f13235', 'dosen'),
(2, 'mhs1', '79f6a8779d6f41d312bcd4d72cf66e0f', 'mahasiswa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
