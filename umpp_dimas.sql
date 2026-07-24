-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 08, 2024 at 04:21 AM
-- Server version: 8.0.30
-- PHP Version: 7.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umpp_dimas`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL COMMENT '123r'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `username`, `password`) VALUES
(1, 'Admin', 'admin', '$2y$10$ty0FLVIXWxSTRQEZYJddFeLjWy9gWGOdxlMnIQDia.pRXQt/4ZJIi'),
(3, 'coba', 'kajenpkl2406', '$2y$10$g5LykQCpceA/xYjn.pXo/OYcav6OqEjUHaDboVpyRRonxNUv2GiHe'),
(4, 'a', 'nateriver48', '$2y$10$TZfUdUoLw333rSWxKt56o.p20h5YtKPdszrIF0rSVWCfU8Uzv7ATG');

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id_chat` int NOT NULL,
  `id_admin` int DEFAULT NULL,
  `id_pelanggan` int DEFAULT NULL,
  `pesan` varchar(1000) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id_chat`, `id_admin`, `id_pelanggan`, `pesan`, `waktu`) VALUES
(1, NULL, 1, 'Cobaaa', '2024-07-08 01:50:56'),
(7, 1, 1, 'dsf fsdf', '2024-07-08 03:29:42'),
(8, NULL, 1, 'fs gggerg', '2024-07-08 03:33:08');

-- --------------------------------------------------------

--
-- Table structure for table `foto`
--

CREATE TABLE `foto` (
  `id_foto` int NOT NULL,
  `id_kategori` int NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `foto`
--

INSERT INTO `foto` (`id_foto`, `id_kategori`, `foto`) VALUES
(1, 1, '1698392091-4.jpg'),
(2, 1, '1698392215-6.jpg'),
(3, 5, '1698392227-37.jpg'),
(4, 2, '1698392238-3.jpg'),
(5, 2, '1698392245-7.jpg'),
(6, 6, '1698392253-9.jpg'),
(7, 3, '1698392268-5.jpg'),
(8, 3, '1698392275-8.jpg'),
(9, 7, '1698392281-36.jpg'),
(11, 3, '1698392281-36.jpg'),
(12, 10, '1715665592-6200364a08a722e1cdbb25ae07b1d1de.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama`) VALUES
(1, 'Wedding'),
(2, 'Pre Wedding'),
(3, 'Engagement'),
(5, 'Sport'),
(6, 'Yearbook'),
(7, 'Graduation'),
(10, 'New Born');

-- --------------------------------------------------------

--
-- Table structure for table `paket`
--

CREATE TABLE `paket` (
  `id_paket` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama` varchar(5) NOT NULL,
  `ket` varchar(100) NOT NULL,
  `harga` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `paket`
--

INSERT INTO `paket` (`id_paket`, `id_kategori`, `nama`, `ket`, `harga`) VALUES
(1, 1, 'A', '1 Album', 500000),
(2, 1, 'B', '2 Album', 1000000),
(4, 3, 'A', '1 Album', 700000),
(8, 3, 'B', '2 Album', 1400000);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '123r'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `no_hp`, `password`) VALUES
(1, 'Adi Nugroho', 'Kajen Pekalongan', '083861772611', '$2y$10$ty0FLVIXWxSTRQEZYJddFeLjWy9gWGOdxlMnIQDia.pRXQt/4ZJIi'),
(2, 'Carmi', 'kajen', '081391473351', '$2y$10$e3tPyGsVTMIMpNBW.9dM.utJ0QXYdzA5AufJTtKH7ZpXqIbJMlvni'),
(4, 'Aden Hasanal', 'Kajen', '083861772612', '$2y$10$SNMFAaCsBdGglLVd3PPnjeFKGo/re1tnaKMG0CxKlXcDPP1GPkbfS');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int NOT NULL,
  `id_paket` int NOT NULL,
  `id_pelanggan` int NOT NULL,
  `lokasi` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tanggal` date NOT NULL,
  `dari` time NOT NULL,
  `sampai` time NOT NULL,
  `status` varchar(10) NOT NULL,
  `tgl_bayar` date DEFAULT NULL,
  `bukti_bayar` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `id_paket`, `id_pelanggan`, `lokasi`, `tanggal`, `dari`, `sampai`, `status`, `tgl_bayar`, `bukti_bayar`, `waktu`) VALUES
(1, 4, 1, 'Kajen', '2024-02-14', '12:45:00', '14:45:00', 'Diterima', '2024-07-08', '1720402208-default-image.png', '2024-03-26 04:33:09'),
(5, 2, 1, 'Kesesi', '2024-03-27', '14:21:00', '18:22:00', 'Menunggu', NULL, NULL, '2024-03-26 06:22:10'),
(6, 4, 4, 'Kajen Peklaongan', '2024-05-15', '15:00:00', '17:00:00', 'Diterima', NULL, NULL, '2024-05-14 05:44:08'),
(7, 8, 4, 'kk', '2024-05-14', '16:18:00', '19:18:00', 'Menunggu', NULL, NULL, '2024-05-14 06:18:21');

-- --------------------------------------------------------

--
-- Table structure for table `slide`
--

CREATE TABLE `slide` (
  `id_slide` int NOT NULL,
  `nomor` int NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slide`
--

INSERT INTO `slide` (`id_slide`, `nomor`, `foto`) VALUES
(1, 1, '11.jpg'),
(2, 2, '12.jpg'),
(3, 3, '13.jpg'),
(4, 4, '14.jpg'),
(5, 5, '15.jpg'),
(6, 6, '16.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id_chat`);

--
-- Indexes for table `foto`
--
ALTER TABLE `foto`
  ADD PRIMARY KEY (`id_foto`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`);

--
-- Indexes for table `slide`
--
ALTER TABLE `slide`
  ADD PRIMARY KEY (`id_slide`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id_chat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `foto`
--
ALTER TABLE `foto`
  MODIFY `id_foto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `paket`
--
ALTER TABLE `paket`
  MODIFY `id_paket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `slide`
--
ALTER TABLE `slide`
  MODIFY `id_slide` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
