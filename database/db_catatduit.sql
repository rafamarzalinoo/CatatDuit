-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 07:25 PM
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
-- Database: `db_catatduit`
--

-- --------------------------------------------------------

--
-- Table structure for table `investasi`
--

CREATE TABLE `investasi` (
  `id` int(11) NOT NULL,
  `jenis_aset` varchar(15) NOT NULL,
  `kode_aset` varchar(20) NOT NULL,
  `nama_aset` varchar(100) NOT NULL,
  `jumlah_unit` decimal(18,8) NOT NULL,
  `harga_beli` decimal(18,2) NOT NULL,
  `harga_terakhir` decimal(18,2) NOT NULL DEFAULT 0.00,
  `waktu_update` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `investasi`
--

INSERT INTO `investasi` (`id`, `jenis_aset`, `kode_aset`, `nama_aset`, `jumlah_unit`, `harga_beli`, `harga_terakhir`, `waktu_update`) VALUES
(1, 'Crypto', 'BTC', 'Bitcoin', 0.00150000, 900000000.00, 780685267.00, '2026-12-05 20:48:57'),
(2, 'Crypto', 'ETH', 'Ethereum', 0.50000000, 30000000.00, 23920762.00, '2026-12-05 20:48:57'),
(3, 'Forex', 'USD', 'US Dollar', 90.00000000, 16000.00, 18416.95, '2026-12-05 20:48:57'),
(4, 'Saham', 'BBCA', 'Bank Central Asia', 10.00000000, 9000.00, 9100.00, '2026-12-05 14:16:21');

-- --------------------------------------------------------

--
-- Table structure for table `kekayaan`
--

CREATE TABLE `kekayaan` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `total_saldo` decimal(18,2) NOT NULL,
  `total_investasi` decimal(18,2) NOT NULL,
  `total_kekayaan` decimal(18,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kekayaan`
--

INSERT INTO `kekayaan` (`id`, `tanggal`, `total_saldo`, `total_investasi`, `total_kekayaan`) VALUES
(1, '2026-12-01', 1500000.00, 15500000.00, 17000000.00),
(2, '2026-12-02', 1460000.00, 15650000.00, 17110000.00),
(3, '2026-12-03', 1900000.00, 15300000.00, 17200000.00),
(4, '2026-12-04', 2188000.00, 15700000.00, 17888000.00),
(5, '2026-12-06', 2038000.00, 14879934.40, 16917934.40);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `jenis` varchar(15) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `jenis`, `kategori`, `jumlah`, `tanggal`, `keterangan`) VALUES
(1, 'Pemasukan', 'Uang Saku', 1500000, '2026-12-01', 'Kiriman bulanan'),
(2, 'Pemasukan', 'Beasiswa', 500000, '2026-12-03', 'Beasiswa semester'),
(3, 'Pemasukan', 'Freelance', 300000, '2026-12-04', 'Desain poster'),
(4, 'Pengeluaran', 'Makan', 25000, '2026-12-02', 'Makan siang'),
(5, 'Pengeluaran', 'Transportasi', 15000, '2026-12-02', 'Ongkos pulang kuliah'),
(6, 'Pengeluaran', 'Kuota Internet', 60000, '2026-12-03', 'Paket data bulanan'),
(7, 'Pengeluaran', 'Fotokopi', 12000, '2026-12-04', 'Materi kuliah'),
(8, 'Pengeluaran', 'Hiburan', 50000, '2026-12-05', 'Nonton film'),
(9, 'Pengeluaran', 'makan', 100000, '2026-12-06', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `investasi`
--
ALTER TABLE `investasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kekayaan`
--
ALTER TABLE `kekayaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tanggal` (`tanggal`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `investasi`
--
ALTER TABLE `investasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kekayaan`
--
ALTER TABLE `kekayaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
