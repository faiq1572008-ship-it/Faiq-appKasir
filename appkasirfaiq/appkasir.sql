-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Nov 2025 pada 07.51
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
-- Database: `appkasir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detailpenjualan`
--

CREATE TABLE `detailpenjualan` (
  `DetailID` int(11) NOT NULL,
  `PenjualanID` int(11) DEFAULT NULL,
  `ProdukID` int(11) DEFAULT NULL,
  `JumlahProduk` int(11) DEFAULT NULL,
  `Subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detailpenjualan`
--

INSERT INTO `detailpenjualan` (`DetailID`, `PenjualanID`, `ProdukID`, `JumlahProduk`, `Subtotal`) VALUES
(1, 1, 2, 2, 10.00),
(2, 2, 6, 1, 110000.00),
(3, 3, 3, 1, 3.50),
(4, 4, 9, 1, 5000.00),
(5, 5, 9, 1, 5000.00),
(6, 7, 11, 32, 1280000.00),
(7, 7, 9, 5, 25000.00),
(8, 7, 8, 3, 9000.00),
(9, 7, 12, 3, 7500.00),
(10, 8, 11, 1, 40000.00),
(11, 8, 12, 1, 2500.00),
(12, 8, 10, 1, 3500.00),
(13, 8, 8, 1, 3000.00),
(14, 8, 2, 1, 5000.00),
(15, 9, 2, 1, 5000.00),
(16, 10, 8, 2, 6000.00),
(17, 10, 9, 2, 10000.00),
(18, 10, 12, 2, 5000.00),
(19, 10, 11, 1, 40000.00),
(20, 11, 9, 1, 5000.00),
(21, 12, 8, 1, 3000.00),
(22, 12, 11, 1, 40000.00),
(23, 12, 12, 1, 2500.00),
(24, 13, 9, 1, 5000.00),
(25, 13, 12, 1, 2500.00),
(26, 13, 11, 2, 80000.00),
(27, 14, 9, 2, 10000.00),
(28, 14, 11, 1, 40000.00),
(29, 14, 12, 1, 2500.00),
(30, 14, 8, 1, 3000.00),
(31, 14, 2, 1, 5000.00),
(32, 14, 10, 1, 3500.00),
(33, 15, 9, 1, 5000.00),
(34, 15, 8, 1, 3000.00),
(35, 15, 2, 1, 5000.00),
(36, 15, 10, 1, 3500.00),
(37, 15, 11, 1, 40000.00),
(38, 16, 8, 1, 3000.00),
(39, 16, 9, 1, 5000.00),
(40, 17, 9, 1, 5000.00),
(41, 17, 12, 1, 2500.00),
(42, 17, 11, 1, 40000.00),
(43, 17, 2, 1, 5000.00),
(44, 18, 9, 1, 5000.00),
(45, 18, 12, 1, 2500.00),
(46, 18, 11, 1, 40000.00),
(47, 18, 8, 1, 3000.00),
(48, 19, 13, 3, 2970000.00),
(49, 20, 8, 2, 6000.00),
(50, 20, 9, 1, 5000.00),
(51, 21, 9, 1, 5000.00),
(52, 21, 12, 1, 2500.00),
(53, 22, 8, 1, 3000.00),
(54, 22, 11, 2, 80000.00),
(55, 22, 9, 1, 5000.00),
(56, 22, 12, 1, 2500.00),
(57, 23, 12, 1, 2500.00),
(58, 23, 11, 1, 40000.00),
(59, 24, 12, 1, 2500.00),
(60, 25, 10, 1, 3500.00),
(61, 25, 2, 1, 5000.00),
(62, 25, 12, 1, 2500.00),
(63, 26, 10, 1, 3500.00),
(64, 27, 10, 1, 3500.00),
(65, 27, 8, 1, 3000.00),
(66, 28, 8, 1, 3000.00),
(67, 28, 9, 1, 5000.00),
(68, 29, 9, 1, 5000.00),
(69, 29, 12, 1, 2500.00),
(70, 29, 13, 1, 990000.00),
(71, 30, 12, 1, 2500.00),
(72, 30, 11, 1, 40000.00),
(73, 30, 8, 1, 3000.00),
(74, 31, 9, 10, 50000.00),
(75, 32, 9, 1, 5000.00),
(76, 32, 11, 1, 40000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `PelangganID` int(11) NOT NULL,
  `NamaPelanggan` varchar(255) DEFAULT NULL,
  `Alamat` text DEFAULT NULL,
  `NomorTelepon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`PelangganID`, `NamaPelanggan`, `Alamat`, `NomorTelepon`) VALUES
(1, 'Faiq khoiru', 'ponorogo', '082767165456'),
(2, 'Marsha', 'soko', '0889319389');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `PenjualanID` int(11) NOT NULL,
  `TanggalPenjualan` date DEFAULT NULL,
  `TotalHarga` decimal(10,2) DEFAULT NULL,
  `PelangganID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`PenjualanID`, `TanggalPenjualan`, `TotalHarga`, `PelangganID`) VALUES
(1, '2025-11-24', 10.00, NULL),
(2, '2025-11-24', 110000.00, NULL),
(3, '2025-11-24', 3.50, 1),
(4, '2025-11-24', 5000.00, NULL),
(5, '2025-11-24', 5000.00, NULL),
(6, '2025-11-24', 0.00, NULL),
(7, '2025-11-24', 1321500.00, NULL),
(8, '2025-11-24', 54000.00, NULL),
(9, '2025-11-24', 5000.00, NULL),
(10, '2025-11-24', 61000.00, NULL),
(11, '2025-11-24', 5000.00, NULL),
(12, '2025-11-24', 45500.00, NULL),
(13, '2025-11-24', 87500.00, NULL),
(14, '2025-11-24', 64000.00, NULL),
(15, '2025-11-24', 56500.00, NULL),
(16, '2025-11-24', 8000.00, NULL),
(17, '2025-11-24', 52500.00, NULL),
(18, '2025-11-25', 50500.00, NULL),
(19, '2025-11-25', 2970000.00, NULL),
(20, '2025-11-26', 11000.00, NULL),
(21, '2025-11-26', 7500.00, NULL),
(22, '2025-11-26', 90500.00, NULL),
(23, '2025-11-26', 42500.00, NULL),
(24, '2025-11-26', 2500.00, NULL),
(25, '2025-11-26', 11000.00, NULL),
(26, '2025-11-26', 3500.00, 2),
(27, '2025-11-26', 6500.00, NULL),
(28, '2025-11-26', 8000.00, NULL),
(29, '2025-11-26', 997500.00, 2),
(30, '2025-11-26', 45500.00, NULL),
(31, '2025-11-26', 50000.00, NULL),
(32, '2025-11-26', 45000.00, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `ProdukID` int(11) NOT NULL,
  `NamaProduk` varchar(255) DEFAULT NULL,
  `Harga` decimal(10,2) DEFAULT NULL,
  `Stok` int(11) DEFAULT NULL,
  `Status` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`ProdukID`, `NamaProduk`, `Harga`, `Stok`, `Status`) VALUES
(2, 'AQUA', 5000.00, 37, 1),
(3, 'Mie Sedap', 3.50, 49, 0),
(5, 'Pop Mie', 5000.00, 55, 0),
(6, 'Arak', 110000.00, 9, 0),
(8, 'Le mineral', 3000.00, 55, 1),
(9, 'Pop Mie', 5000.00, 47, 1),
(10, 'Mie Sedap', 3500.00, 39, 1),
(11, 'Arak Bali', 40000.00, 34, 1),
(12, 'Kopi Susu', 2500.00, 37, 1),
(13, 'Mbako garing', 990000.00, 1, 0),
(14, 'mie ayam', 30000.00, 55, 0);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detailpenjualan`
--
ALTER TABLE `detailpenjualan`
  ADD PRIMARY KEY (`DetailID`),
  ADD KEY `PenjualanID` (`PenjualanID`),
  ADD KEY `ProdukID` (`ProdukID`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`PelangganID`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`PenjualanID`),
  ADD KEY `PelangganID` (`PelangganID`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`ProdukID`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detailpenjualan`
--
ALTER TABLE `detailpenjualan`
  MODIFY `DetailID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `PelangganID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `PenjualanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `ProdukID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detailpenjualan`
--
ALTER TABLE `detailpenjualan`
  ADD CONSTRAINT `detailpenjualan_ibfk_1` FOREIGN KEY (`PenjualanID`) REFERENCES `penjualan` (`PenjualanID`),
  ADD CONSTRAINT `detailpenjualan_ibfk_2` FOREIGN KEY (`ProdukID`) REFERENCES `produk` (`ProdukID`);

--
-- Ketidakleluasaan untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`PelangganID`) REFERENCES `pelanggan` (`PelangganID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
