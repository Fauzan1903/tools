-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Apr 2026 pada 20.54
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
-- Database: `tools`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat`
--

CREATE TABLE `alat` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `kode_alat` varchar(50) NOT NULL,
  `nama_alat` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `stok_total` int(11) NOT NULL DEFAULT 1,
  `stok_tersedia` int(11) NOT NULL DEFAULT 1,
  `kondisi` enum('baik','cukup','rusak') NOT NULL DEFAULT 'baik',
  `status` enum('tersedia','dipinjam','rusak','maintenance') NOT NULL DEFAULT 'tersedia',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alat`
--

INSERT INTO `alat` (`id`, `kategori_id`, `kode_alat`, `nama_alat`, `deskripsi`, `merk`, `lokasi`, `stok_total`, `stok_tersedia`, `kondisi`, `status`, `foto`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'ELK001', 'Multimeter Digital', 'Multimeter digital untuk pengukuran tegangan, arus, dan resistansi', 'Sanwa', 'Rak A1', 10, 10, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(2, 1, 'ELK002', 'Osiloskop Digital', 'Osiloskop 2 channel 100MHz', 'Rigol', 'Rak A2', 5, 5, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(3, 1, 'ELK003', 'Power Supply DC', 'Power supply adjustable 0-30V 5A', 'Atten', 'Rak A3', 8, 8, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(4, 1, 'ELK004', 'Solder Station', 'Solder station dengan temperatur adjustable', 'Hakko', 'Rak A4', 15, 15, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(5, 2, 'KOM001', 'Laptop', 'Laptop untuk praktikum', 'Lenovo ThinkPad', 'Lemari B1', 20, 20, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(6, 2, 'KOM002', 'Raspberry Pi 4', 'Single board computer untuk IoT', 'Raspberry Pi', 'Rak B2', 15, 15, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(7, 2, 'KOM003', 'Arduino Uno', 'Mikrokontroler Arduino Uno R3', 'Arduino', 'Rak B3', 25, 22, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(8, 3, 'JAR001', 'Switch Managed', 'Switch 24 port managed', 'Cisco', 'Rak C1', 5, 5, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(9, 3, 'JAR002', 'Router', 'Router untuk praktikum jaringan', 'MikroTik', 'Rak C2', 8, 8, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(10, 3, 'JAR003', 'Kabel UTP', 'Kabel UTP Cat 6 (per roll 100m)', 'Belden', 'Gudang', 10, 10, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(11, 3, 'JAR004', 'Crimping Tool', 'Tang crimping RJ45', 'AMP', 'Rak C3', 12, 12, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(12, 4, 'MEK001', 'Toolset Elektronik', 'Set peralatan elektronik lengkap', 'Jakemy', 'Lemari D1', 10, 10, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(13, 4, 'MEK002', 'Obeng Set', 'Set obeng presisi', 'Vessel', 'Rak D2', 20, 20, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(14, 5, 'MUL001', 'Proyektor', 'Proyektor LCD 4000 lumens', 'Epson', 'Lemari E1', 5, 5, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(15, 5, 'MUL002', 'Kamera DSLR', 'Kamera DSLR untuk dokumentasi', 'Canon', 'Lemari E2', 3, 3, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(16, 5, 'MUL003', 'Tripod', 'Tripod kamera', 'Takara', 'Rak E3', 5, 5, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(17, 6, 'UKR001', 'Jangka Sorong Digital', 'Jangka sorong digital 150mm', 'Mitutoyo', 'Rak F1', 10, 10, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(18, 6, 'UKR002', 'Termometer Infrared', 'Termometer non-contact', 'Fluke', 'Rak F2', 8, 8, 'baik', 'tersedia', NULL, '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Elektronika', 'Alat-alat elektronika seperti multimeter, osiloskop, dll', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(2, 'Komputer', 'Perangkat komputer dan aksesoris', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(3, 'Jaringan', 'Peralatan jaringan komputer', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(4, 'Mekanik', 'Alat-alat mekanik dan perkakas', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(5, 'Multimedia', 'Peralatan multimedia seperti kamera, proyektor', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(6, 'Pengukuran', 'Alat ukur dan instrumen laboratorium', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aktivitas`, `keterangan`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'Login', 'Admin melakukan login', '127.0.0.1', NULL, '2026-04-21 01:50:42'),
(2, 2, 'Approval', 'Menyetujui peminjaman PJM240101001', '127.0.0.1', NULL, '2026-04-21 01:50:42'),
(3, 3, 'Peminjaman', 'Mengajukan peminjaman PJM240101001', '127.0.0.1', NULL, '2026-04-21 01:50:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `kode_peminjaman` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `alat_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_rencana_kembali` date NOT NULL,
  `tanggal_kembali_aktual` date DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','dipinjam','dikembalikan') NOT NULL DEFAULT 'pending',
  `catatan_petugas` text DEFAULT NULL,
  `kondisi_sebelum` enum('baik','cukup','rusak') DEFAULT NULL,
  `kondisi_sesudah` enum('baik','cukup','rusak') DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `kode_peminjaman`, `user_id`, `alat_id`, `jumlah`, `tanggal_pinjam`, `tanggal_rencana_kembali`, `tanggal_kembali_aktual`, `keperluan`, `status`, `catatan_petugas`, `kondisi_sebelum`, `kondisi_sesudah`, `approved_by`, `approved_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PJM240101001', 3, 1, 2, '2024-01-15', '2024-01-20', NULL, 'Praktikum Elektronika Dasar', 'dikembalikan', NULL, NULL, NULL, 2, '2024-01-15 09:00:00', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(2, 'PJM240101002', 4, 5, 1, '2024-01-16', '2024-01-18', NULL, 'Tugas Akhir - Pengembangan Aplikasi', 'dikembalikan', NULL, NULL, NULL, 2, '2024-01-16 10:00:00', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(3, 'PJM240101003', 3, 7, 3, '2026-04-21', '2026-04-26', NULL, 'Praktikum IoT', 'dipinjam', NULL, NULL, NULL, 2, '2026-04-21 01:50:42', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','user') NOT NULL DEFAULT 'user',
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `no_hp`, `alamat`, `jurusan`, `foto`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Administrator', 'admin@lab.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '081234567890', NULL, 'Sistem Informasi', NULL, 'active', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(2, 'Petugas Lab', 'petugas@lab.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas', '081234567891', NULL, 'Teknik Informatika', NULL, 'active', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(3, 'Budi Santoso', 'user@lab.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '081234567892', NULL, 'Teknik Informatika', NULL, 'active', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(4, 'Siti Rahayu', 'siti@lab.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '081234567893', NULL, 'Sistem Informasi', NULL, 'active', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(5, 'Ahmad Pratama', 'ahmad@lab.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '081234567894', NULL, 'Teknik Komputer', NULL, 'active', '2026-04-21 01:50:42', '2026-04-21 01:50:42', NULL),
(6, 'fauzan', 'fauzan@gmail.com', '$2y$10$E481zB5n6.Ou1xbRdQqo/evbH5xgPly6qu3aCNfV5VRYTF3T8lvYW', 'admin', NULL, NULL, NULL, NULL, 'active', '2026-04-21 17:38:12', '2026-04-22 00:48:10', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_alat` (`kode_alat`),
  ADD KEY `id_alat_kategori` (`kategori_id`),
  ADD KEY `id_alat_status` (`status`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_peminjaman` (`kode_peminjaman`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `id_peminjaman_status` (`status`),
  ADD KEY `id_peminjaman_user` (`user_id`),
  ADD KEY `id_peminjaman_alat` (`alat_id`),
  ADD KEY `id_peminjaman_tanggal` (`tanggal_pinjam`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_users_role` (`role`),
  ADD KEY `id_users_email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alat`
--
ALTER TABLE `alat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD CONSTRAINT `alat_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`alat_id`) REFERENCES `alat` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
