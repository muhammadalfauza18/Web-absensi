-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Nov 2025 pada 19.16
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sage_absensi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id_absen` int(11) NOT NULL,
  `id_staff` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `latitude_masuk` varchar(50) DEFAULT NULL,
  `longitude_masuk` varchar(50) DEFAULT NULL,
  `latitude_pulang` varchar(50) DEFAULT NULL,
  `longitude_pulang` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id_absen`, `id_staff`, `tanggal`, `jam_masuk`, `jam_pulang`, `latitude_masuk`, `longitude_masuk`, `latitude_pulang`, `longitude_pulang`) VALUES
(1, 2, '2025-11-18', '22:10:23', '22:17:00', '0.4849664', '101.4267904', '0.4772124', '101.3935076'),
(2, 4, '2025-11-18', '22:43:39', '22:43:42', '0.4772124', '101.3935076', '0.4772124', '101.3935076'),
(3, 5, '2025-11-18', '22:44:09', '22:44:36', '0.4772124', '101.3935076', '0.4772124', '101.3935076');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_kantor`
--

CREATE TABLE `pengaturan_kantor` (
  `id` int(11) NOT NULL DEFAULT 1,
  `nama_kantor` varchar(100) DEFAULT 'Perkumpulan Elang',
  `latitude_kantor` varchar(50) NOT NULL,
  `longitude_kantor` varchar(50) NOT NULL,
  `radius_meter` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan_kantor`
--

INSERT INTO `pengaturan_kantor` (`id`, `nama_kantor`, `latitude_kantor`, `longitude_kantor`, `radius_meter`) VALUES
(1, 'Perkumpulan Elang', '0.4778981', '101.4041362', 100);

-- --------------------------------------------------------

--
-- Struktur dari tabel `staff`
--

CREATE TABLE `staff` (
  `id_staff` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `divisi` varchar(50) DEFAULT NULL,
  `peran` enum('staff','admin') DEFAULT 'staff',
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `staff`
--

INSERT INTO `staff` (`id_staff`, `nama_lengkap`, `email`, `password_hash`, `divisi`, `peran`, `foto`) VALUES
(1, 'Admin HRD', 'admin@perkumpulanelang.org', '$2y$10$G5dvxRowk11ppRjp1aTdt.E7mo.DN2wCa1X0c09QsEHiOX4SZwHMy', 'HRD', 'admin', NULL),
(2, 'Contoh Staff', 'staff@perkumpulanelang.org', '$2y$10$SllHvOkJZtQSNbNusYNi8etR5ektHke1KOKlEOCPMsAjaURhhEkA6', 'Program', 'staff', NULL),
(3, 'doni iskandar', 'doniiskandar2019@gmail.com', '$2y$10$ne69tXHY6PqSuML.06DahOQiVmLek2gpzVhOsRHaEdezspjvhKmdu', 'Media', 'staff', NULL),
(4, 'doniajgh', 'dracko2905@gmail.com', '$2y$10$09jyJYxpRiAAMik47riO7.5EbK6GQnZt6lR14Hk.dDLNTZ6OMG.aq', 'Lainnya', 'staff', 'uploads/profiles/4_1763487373.jpeg'),
(5, 'habib akunbarulagi', 'habibakunbarulagi@gmail.com', '$2y$10$iXlP0BE.NqgB1/z47Y4eUuArP4Ca/lap.2jF2G0ZNSdB4iIXEl0Dq', 'Lainnya', 'staff', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id_absen`),
  ADD KEY `id_staff` (`id_staff`);

--
-- Indeks untuk tabel `pengaturan_kantor`
--
ALTER TABLE `pengaturan_kantor`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id_staff`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id_absen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `staff`
--
ALTER TABLE `staff`
  MODIFY `id_staff` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id_staff`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
