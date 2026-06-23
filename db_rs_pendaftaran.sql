-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Jun 2026 pada 07.03
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rs_pendaftaran`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int(11) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialis`) VALUES
(1, 'dr. Andi Pratama', 'Umum'),
(2, 'dr. Siti Rahma', 'Anak'),
(3, 'dr. Budi Santoso', 'Penyakit Dalam'),
(4, 'dr. Rina Lestari', 'Kandungan'),
(5, 'dr. Ahmad Fauzi', 'Gigi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_daftar` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_dokter` int(11) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `keluhan` text NOT NULL,
  `tgl_kunjungan` datetime NOT NULL,
  `status` enum('proses','disetujui','ditolak') DEFAULT 'proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pendaftaran`
--

INSERT INTO `pendaftaran` (`id_daftar`, `id_pasien`, `id_dokter`, `nama_pasien`, `tgl_lahir`, `alamat`, `no_telp`, `keluhan`, `tgl_kunjungan`, `status`) VALUES
(1, 2, 1, 'Budi Pasien', '2006-05-09', 'kotabumi 2', '081284408300', 'batuk dan pilek', '2026-06-26 23:15:00', 'disetujui'),
(2, 4, 1, 'cindi', '2006-10-18', 'Batuceper', '081284408300', 'batuk', '2026-06-29 13:42:00', 'disetujui'),
(3, 4, 5, 'cindi', '2006-10-18', 'batuceper', '081284408300', 'batuk', '2026-07-01 21:49:00', 'disetujui'),
(4, 4, 1, 'cindi', '2026-06-23', 'jl merdeka', '081284408300', 'pilek', '2026-06-23 08:36:00', 'disetujui'),
(5, 4, 1, 'cindi', '2026-06-23', 'batuceper', '081284408300', 'batuk', '2026-06-23 10:22:00', 'proses'),
(6, 4, 5, 'cindi', '2026-06-23', 'batuceper', '081284408300', 'gigi', '2026-06-23 10:26:00', 'proses'),
(7, 4, 5, 'cindi', '2026-06-23', 'batuceper', '081284408300', 'gigi', '2026-06-23 10:26:00', 'proses'),
(8, 4, 1, 'adit', '2026-06-23', 'kotabumi2', '081284408300', 'pusing', '2026-06-23 10:29:00', 'disetujui');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','pasien') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', '$2y$12$LNCvpKfBUiz9z9m9EYKrS.Fb0lvs8jsQOpwdXkQrcMtOq4L8hfAj.', 'Administrator Rumah Sakit', 'admin'),
(2, 'budi', '$2y$10$iLBQ47ewC2FXCNPRhmpHd.XTKYuv9FHji2p0hZYXIVkxEG6RdXIFK', 'Budi Pasien', 'pasien'),
(4, 'cindi', '$2y$10$Lan1eOg2SNmVPy19E1X0PumFZ7OyIwKINzxi9sZPXnlZ0jHSumz.u', 'cindi', 'pasien'),
(5, 'yonzz', '$2y$10$qbdpKOH4XdXmKfYGi7DEXeO4UwdwAGQgdt1h8V0ZBaT6ZeHthvPyS', 'yon prasetyo', 'pasien');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indeks untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id_daftar`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_daftar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
