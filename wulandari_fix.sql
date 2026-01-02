-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Jan 2026 pada 10.51
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wulandari fix`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulan_admin`
--

CREATE TABLE `ulan_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ulan_admin`
--

INSERT INTO `ulan_admin` (`id`, `username`, `password`, `created_at`) VALUES
(2, 'Wulandari', 'april123', '2025-12-24 18:20:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulan_layanan`
--

CREATE TABLE `ulan_layanan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `fitur` longtext DEFAULT NULL,
  `is_popular` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ulan_layanan`
--

INSERT INTO `ulan_layanan` (`id`, `nama`, `deskripsi`, `harga`, `fitur`, `is_popular`, `created_at`) VALUES
(1, 'Basic', 'Setup Dasar', 35000, '[\"Setup Server Dasar\",\"5 Channel\",\"Welcome Message\"]', 0, '2025-12-24 12:22:00'),
(2, 'Standard', 'Setup Lengkap', 100000, '[\"Setup Server Lengkap\",\"15 Channel\",\"Welcome Bot\",\"Moderation Tools\"]', 0, '2025-12-24 12:22:00'),
(3, 'Pro', 'Setup Premium', 170000, '[\"Setup Server Premium\",\"25 Channel\",\"Custom Bot\",\"Moderation Tools\",\"Support 24/7\"]', 1, '2025-12-24 12:22:00'),
(4, 'Elite', 'Setup Eksklusif', 300000, '[\"Setup Eksklusif\",\"Unlimited Channel\",\"Custom Multiple Bot\",\"Complete Moderation\",\"Priority Support\",\"Monthly Updates\"]', 0, '2025-12-24 12:22:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulan_preview`
--

CREATE TABLE `ulan_preview` (
  `id` int(11) NOT NULL,
  `paket` varchar(50) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `urutan` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ulan_preview`
--

INSERT INTO `ulan_preview` (`id`, `paket`, `judul`, `deskripsi`, `gambar`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Custom', 'Roles', '', '1767258370_onboarding prem.png', 1, '2026-01-01 09:06:10', '2026-01-01 09:06:10'),
(2, 'Custom', 'Roles', '', '1767258548_onboarding prem.png', 1, '2026-01-01 09:09:08', '2026-01-01 09:09:08'),
(3, 'Custom', 'tutor', '', '1767258635_cropped-image.png', 2, '2026-01-01 09:10:35', '2026-01-01 09:10:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulan_reservasi`
--

CREATE TABLE `ulan_reservasi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `wa` varchar(20) NOT NULL,
  `paket` varchar(50) NOT NULL,
  `kebutuhan` text NOT NULL,
  `tanggal` date NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Menunggu',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ulan_reservasi`
--

INSERT INTO `ulan_reservasi` (`id`, `nama`, `wa`, `paket`, `kebutuhan`, `tanggal`, `tanggal_mulai`, `tanggal_selesai`, `logo`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(8, 'wulan', '081324489460', 'Elite', 'Nama Server: lann\\r\\n\\r\\nTujuan: (gaming/bisnis/komunitas) game dan store\\r\\n\\r\\nWarna: (warna atau hex) hijau\\r\\n\\r\\nNotes: buat sebagus mungkin\\r\\n', '2026-01-02', '2026-01-02', '2026-01-04', '', 'Menunggu', NULL, '2026-01-02 03:18:30', '2026-01-02 03:18:30');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `ulan_admin`
--
ALTER TABLE `ulan_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `ulan_layanan`
--
ALTER TABLE `ulan_layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ulan_preview`
--
ALTER TABLE `ulan_preview`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ulan_reservasi`
--
ALTER TABLE `ulan_reservasi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `ulan_admin`
--
ALTER TABLE `ulan_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `ulan_layanan`
--
ALTER TABLE `ulan_layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `ulan_preview`
--
ALTER TABLE `ulan_preview`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `ulan_reservasi`
--
ALTER TABLE `ulan_reservasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
