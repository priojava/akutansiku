-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2026 at 05:18 AM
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
-- Database: `akutansi_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `type` enum('Debit','Credit') NOT NULL DEFAULT 'Debit',
  `initial_debit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `initial_credit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `company_id`, `code`, `name`, `category`, `type`, `initial_debit`, `initial_credit`, `parent_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, '1-10001', 'Kas', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(2, 1, '1-10002', 'Rekening Bank', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(3, 1, '1-10003', 'Bank Mandiri', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(4, 1, '1-10004', 'Bank Negara Indonesia (BNI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(5, 1, '1-10005', 'Bank Rakyat Indonesia (BRI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(6, 1, '1-10006', 'Bank Tabungan Negara (BTN)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(7, 1, '1-10007', 'Bank Central Asia (BCA)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(8, 1, '1-10008', 'GoPay', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(9, 1, '1-10009', 'OVO', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(10, 1, '1-10010', 'Dana', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(11, 1, '1-10011', 'Link Aja', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(12, 1, '1-10012', 'Cashlez', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(13, 1, '1-10100', 'Piutang Usaha', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(14, 1, '1-10101', 'Piutang Belum Ditagih', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(15, 1, '1-10200', 'Persediaan Barang', 'Persediaan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(16, 1, '1-10300', 'Piutang Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(17, 1, '1-10301', 'Piutang Karyawan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(18, 1, '1-10400', 'Dana Belum Disetor', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(19, 1, '1-10401', 'Aset Lancar Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(20, 1, '1-10402', 'Biaya Dibayar Di Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(21, 1, '1-10403', 'Uang Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(22, 1, '1-10500', 'PPN Masukan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(23, 1, '1-10501', 'Pajak Penghasilan Dibayar Di Muka - PPh 22', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(24, 1, '1-10502', 'Pajak Penghasilan Dibayar Di Muka - PPh 23', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(25, 1, '1-10503', 'Pajak Penghasilan Dibayar Di Muka - PPh 25', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(26, 1, '1-10700', 'Aktiva Tetap - Tanah', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(27, 1, '1-10701', 'Aset Tetap - Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(28, 1, '1-10702', 'Aset Tetap - Pengembangan Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(29, 1, '1-10703', 'Aset Tetap - Kendaraan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(30, 1, '1-10704', 'Aset Tetap - Mesin & Peralatan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(31, 1, '1-10705', 'Aset Tetap - Peralatan Kantor', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(32, 1, '1-10706', 'Aset Tetap - Aset Sewaan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(33, 1, '1-10707', 'Aset Tidak Berwujud', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(34, 1, '1-10751', 'Akumulasi Penyusutan - Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(35, 1, '1-10752', 'Akumulasi Penyusutan - Pengembangan Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(36, 1, '1-10753', 'Akumulasi Penyusutan - Kendaraan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(37, 1, '1-10754', 'Akumulasi Penyusutan - Mesin & Peralatan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(38, 1, '1-10755', 'Akumulasi Penyusutan - Peralatan Kantor', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(39, 1, '1-10756', 'Akumulasi Penyusutan - Aset Sewaan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(40, 1, '1-10757', 'Akumulasi Armotisasi', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(41, 1, '1-10800', 'Investasi', 'Harta Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(42, 1, '2-20100', 'Hutang Usaha', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(43, 1, '2-20101', 'Hutang Belum Ditagih', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(44, 1, '2-20200', 'Hutang Lainnya', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(45, 1, '2-20201', 'Hutang Gaji', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(46, 1, '2-20202', 'Hutang Deviden', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:48', '2026-09-10 21:18:47'),
(47, 1, '3-30200', 'Deviden', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(48, 1, '3-30300', 'Pendapatan Komprehensif Lainnya', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(49, 1, '3-30999', 'Saldo Awal', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(50, 1, '4-40000', 'Pendapatan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(51, 1, '4-40100', 'Diskon Penjualan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(52, 1, '4-40200', 'Pengembalian Penjualan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(53, 1, '5-50000', 'Beban Pokok Pendapatan', 'Harga Pokok Penjualan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(54, 1, '5-50100', 'Diskon Pembelian', 'Harga Pokok Penjualan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(55, 1, '5-50200', 'Pengembalian Pembelian', 'Harga Pokok Penjualan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(56, 1, '5-50300', 'Pengiriman / Pengangkutan', 'Harga Pokok Penjualan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(57, 1, '5-50400', 'Biaya Import', 'Harga Pokok Penjualan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(58, 1, '5-50500', 'Biaya Produksi', 'Harga Pokok Penjualan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(59, 1, '6-60000', 'Biaya Penjualan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(60, 1, '6-60001', 'Iklan & Promosi', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(61, 1, '6-60002', 'Komisi & Fee', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(62, 1, '6-60003', 'Bensin - Toll - dan Parkir - Penjualan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(63, 1, '6-60004', 'Perjalanan (Travelling) - Penjualan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(64, 1, '6-60005', 'Komunikasi - Penjualan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(65, 1, '6-60006', 'Pemasaran Lainnya', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(66, 1, '6-60100', 'Biaya Umum & Administratif', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(67, 1, '6-60101', 'Gaji', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(68, 1, '6-60102', 'Upah', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(69, 1, '6-60103', 'Konsumsi & Transport', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(70, 1, '6-60104', 'Lembur', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(71, 1, '6-60105', 'Kesehatan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(72, 1, '6-60106', 'THR dan Bonus', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(73, 1, '6-60107', 'Jamsostek', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(74, 1, '6-60108', 'Insentif', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(75, 1, '6-60109', 'Pesangon', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(76, 1, '6-60110', 'Tunjangan Lainnya', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(77, 1, '6-60200', 'Donasi', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(78, 1, '6-60201', 'Hiburan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(79, 1, '6-60202', 'Bensin - Toll - dan Parkir - Umum', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(80, 1, '6-60203', 'Perbaikan dan Perawatan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(81, 1, '6-60204', 'Perjalanan (Travelling) - Umum', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(82, 1, '6-60205', 'Konsumsi', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(83, 1, '6-60206', 'Komunikasi - Umum', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(84, 1, '6-60207', 'Iuran & Berlangganan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(85, 1, '6-60208', 'Asuransi', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(86, 1, '6-60209', 'Biaya Hukum & Professional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(87, 1, '6-60210', 'Beban Tunjangan Karyawan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(88, 1, '6-60211', 'Sarana Kantor', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(89, 1, '6-60212', 'Pelatihan & Pengembangan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(90, 1, '6-60213', 'Beban Hutang Buruk', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:49', '2026-09-10 21:18:47'),
(91, 1, '6-60214', 'Pajak & Lisensi', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(92, 1, '6-60215', 'Denda', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(93, 1, '6-60216', 'Pengeluaran Barang Rusak', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(94, 1, '6-60300', 'Beban Kantor', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(95, 1, '6-60301', 'ATK & Print', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(96, 1, '6-60302', 'Materai', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(97, 1, '6-60303', 'Keamanan & Kebersihan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(98, 1, '6-60304', 'Persediaan Material', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(99, 1, '6-60305', 'Sub Kontraktor', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(100, 1, '6-60400', 'Beban Sewa - Bangunan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(101, 1, '6-60401', 'Beban Sewa - Kendaraan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(102, 1, '6-60402', 'Beban Sewa - Sewa Operasional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(103, 1, '6-60403', 'Beban Sewa - Lainnya', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(104, 1, '6-60500', 'Depresiasi - Bangunan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(105, 1, '6-60501', 'Depresiasi - Pengembangan Bangunan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(106, 1, '6-60502', 'Depresiasi - Kendaraan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(107, 1, '6-60503', 'Depresiasi - Mesin & Peralatan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(108, 1, '6-60504', 'Depresiasi - Peralatan Kantor', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(109, 1, '6-60599', 'Depresiasi - Aset Sewaan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(110, 1, '7-70000', 'Pendapatan Bunga - Bank', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(111, 1, '7-70001', 'Pendapatan Bunga - Waktu Deposit', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(112, 1, '7-70099', 'Pendapatan Lainnya', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(113, 1, '8-80000', 'Beban Bunga', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(114, 1, '8-80001', 'Persediaan', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(115, 1, '8-80002', '(Keuntungan) / Kerugian Pembuangan Aset Tetap', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(116, 1, '8-80100', 'Penyesuaian Persediaan', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(117, 1, '8-80999', 'Biaya Lainnya', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(118, 1, '9-90000', 'Pajak Penghasilan - Saat Ini', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(119, 1, '9-90001', 'Pajak Penghasilan - Ditangguhkan', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-08 20:00:50', '2026-09-10 21:18:47'),
(120, 1, '2-20500', 'PPN Keluaran', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-08 21:36:59', '2026-09-10 21:18:47'),
(1184, 12, '1-10001', 'Kas', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1185, 12, '1-10002', 'Rekening Bank', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1186, 12, '1-10003', 'Bank Mandiri', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1187, 12, '1-10004', 'Bank Negara Indonesia (BNI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1188, 12, '1-10005', 'Bank Rakyat Indonesia (BRI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1189, 12, '1-10006', 'Bank Tabungan Negara (BTN)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1190, 12, '1-10007', 'Bank Central Asia (BCA)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1191, 12, '1-10008', 'GoPay', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1192, 12, '1-10009', 'OVO', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1193, 12, '1-10010', 'Dana', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1194, 12, '1-10011', 'Link Aja', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1195, 12, '1-10012', 'Cashlez', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1196, 12, '1-10100', 'Piutang Usaha', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1197, 12, '1-10101', 'Piutang Belum Ditagih', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1198, 12, '1-10200', 'Persediaan Barang', 'Persediaan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1199, 12, '1-10300', 'Piutang Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1200, 12, '1-10301', 'Piutang Karyawan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1201, 12, '1-10400', 'Dana Belum Disetor', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1202, 12, '1-10401', 'Aset Lancar Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1203, 12, '1-10402', 'Biaya Dibayar Di Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1204, 12, '1-10403', 'Uang Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1205, 12, '1-10500', 'PPN Masukan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1206, 12, '1-10501', 'Pajak Penghasilan Dibayar Di Muka - PPh 22', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1207, 12, '1-10502', 'Pajak Penghasilan Dibayar Di Muka - PPh 23', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1208, 12, '1-10503', 'Pajak Penghasilan Dibayar Di Muka - PPh 25', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1209, 12, '1-10700', 'Aktiva Tetap - Tanah', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1210, 12, '1-10701', 'Aset Tetap - Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1211, 12, '1-10702', 'Aset Tetap - Pengembangan Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1212, 12, '1-10703', 'Aset Tetap - Kendaraan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1213, 12, '1-10704', 'Aset Tetap - Mesin & Peralatan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1214, 12, '1-10705', 'Aset Tetap - Peralatan Kantor', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1215, 12, '1-10706', 'Aset Tetap - Aset Sewaan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1216, 12, '1-10707', 'Aset Tidak Berwujud', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1217, 12, '1-10751', 'Akumulasi Penyusutan - Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1218, 12, '1-10752', 'Akumulasi Penyusutan - Pengembangan Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1219, 12, '1-10753', 'Akumulasi Penyusutan - Kendaraan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1220, 12, '1-10754', 'Akumulasi Penyusutan - Mesin & Peralatan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1221, 12, '1-10755', 'Akumulasi Penyusutan - Peralatan Kantor', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1222, 12, '1-10756', 'Akumulasi Penyusutan - Aset Sewaan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1223, 12, '1-10757', 'Akumulasi Armotisasi', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1224, 12, '1-10800', 'Investasi', 'Harta Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1225, 12, '2-20100', 'Hutang Usaha', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1226, 12, '2-20101', 'Hutang Belum Ditagih', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1227, 12, '2-20200', 'Hutang Lainnya', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1228, 12, '2-20201', 'Hutang Gaji', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1229, 12, '2-20202', 'Hutang Dividen', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1230, 12, '2-20203', 'Hutang Bunga', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1231, 12, '2-20204', 'Hutang Komisi', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1232, 12, '2-20205', 'Hutang Biaya', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1233, 12, '2-20206', 'Pendapatan Diterima Dimuka', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1234, 12, '2-20207', 'Uang Muka Penjualan', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1235, 12, '2-20208', 'Deposit Pelanggan', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1236, 12, '2-20209', 'Klaim Biaya Karyawan (Reimbursement)', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1237, 12, '2-20300', 'Hutang Jangka Pendek', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1238, 12, '2-20500', 'PPN Keluaran', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1239, 12, '2-20501', 'Hutang Pajak Penghasilan - PPh 21', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1240, 12, '2-20502', 'Hutang Pajak Penghasilan - PPh 23', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1241, 12, '2-20503', 'Hutang Pajak Penghasilan - PPh 25', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1242, 12, '2-20504', 'Hutang Pajak Penghasilan - PPh 29', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1243, 12, '2-20505', 'Hutang Pajak Penghasilan - PPh Final', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1244, 12, '2-20506', 'Hutang PPh 4 ayat 2', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1245, 12, '2-20600', 'Hutang Pemegang Saham', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1246, 12, '2-20700', 'Hutang Jangka Panjang', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1247, 12, '2-20701', 'Hutang Bank', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1248, 12, '2-20702', 'Hutang Hipotik', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1249, 12, '2-20703', 'Hutang Sewa Pembiayaan', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1250, 12, '3-30000', 'Modal Saham', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1251, 12, '3-30001', 'Modal Disetor', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1252, 12, '3-30002', 'Tambahan Modal Disetor', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1253, 12, '3-30100', 'Laba Ditahan', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1254, 12, '3-30200', 'Laba Periode Berjalan', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1255, 12, '3-30300', 'Dividen', 'Modal', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1256, 12, '3-30999', 'Saldo Awal', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1257, 12, '4-40000', 'Pendapatan Penjualan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1258, 12, '4-40001', 'Pendapatan Jasa', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1259, 12, '4-40002', 'Pendapatan Catering / Masakan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1260, 12, '4-40100', 'Diskon Penjualan', 'Pendapatan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1261, 12, '4-40200', 'Retur Penjualan', 'Pendapatan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1262, 12, '4-40300', 'Pendapatan Pengiriman', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1263, 12, '5-50000', 'Harga Pokok Penjualan (HPP)', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1264, 12, '5-50001', 'Biaya Bahan Baku Makanan', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1265, 12, '5-50002', 'Biaya Tenaga Kerja Langsung', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1266, 12, '5-50003', 'Biaya Overhead Produksi', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1267, 12, '5-50100', 'Diskon Pembelian', 'HPP', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1268, 12, '5-50200', 'Retur Pembelian', 'HPP', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1269, 12, '5-50300', 'Biaya Pengiriman Pembelian', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1270, 12, '5-50400', 'Biaya Import', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1271, 12, '5-50500', 'Biaya Pengemasan & Packaging', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1272, 12, '6-60000', 'Beban Gaji Karyawan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1273, 12, '6-60001', 'Beban Tunjangan & Bonus', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1274, 12, '6-60002', 'Beban Lembur', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1275, 12, '6-60100', 'Beban Sewa Tempat & Gedung', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1276, 12, '6-60101', 'Beban BPJS Ketenagakerjaan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1277, 12, '6-60102', 'Beban BPJS Kesehatan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1278, 12, '6-60103', 'Beban THR & Bonus', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1279, 12, '6-60200', 'Beban Listrik, Air & Gas', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1280, 12, '6-60201', 'Beban Internet & Telepon', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1281, 12, '6-60202', 'Beban Jamuan & Entertainment', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1282, 12, '6-60203', 'Beban Perjalanan Dinas', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1283, 12, '6-60204', 'Beban Asuransi Operasional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1284, 12, '6-60205', 'Beban Kebersihan & Keamanan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1285, 12, '6-60206', 'Beban Legal & Perizinan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1286, 12, '6-60207', 'Beban Konsultan & Profesional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1287, 12, '6-60300', 'Beban Pemasaran & Iklan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1288, 12, '6-60301', 'Beban Promosi & Diskon Promo', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1289, 12, '6-60400', 'Beban Perlengkapan & ATK', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1290, 12, '6-60401', 'Beban Piutang Tak Tertagih', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1291, 12, '6-60500', 'Beban Perbaikan & Pemeliharaan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1292, 12, '6-60600', 'Beban Transportasi & Bensin', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1293, 12, '6-60700', 'Beban Penyusutan Aset', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1294, 12, '6-60800', 'Beban Konsumsi & Dapur Staf', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1295, 12, '6-60900', 'Beban Operasional Lainnya', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1296, 12, '7-70000', 'Pendapatan Bunga Bank', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1297, 12, '7-70100', 'Keuntungan Penjualan Aset', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1298, 12, '7-70200', 'Pendapatan Lain-lain', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1299, 12, '8-80000', 'Beban Administrasi Bank', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1300, 12, '8-80100', 'Beban Bunga Pinjaman', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1301, 12, '8-80200', 'Beban Pajak Penghasilan Perusahaan', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1302, 12, '8-80300', 'Beban Denda & Penalti', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1303, 12, '8-80900', 'Beban Non-Operasional Lainnya', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(1304, 12, '1-10103', 'PRIVE', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-15 02:16:21', '2026-09-15 02:16:21'),
(1305, 13, '1-10001', 'Kas', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1306, 13, '1-10002', 'Rekening Bank', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1307, 13, '1-10003', 'Bank Mandiri', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1308, 13, '1-10004', 'Bank Negara Indonesia (BNI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1309, 13, '1-10005', 'Bank Rakyat Indonesia (BRI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1310, 13, '1-10006', 'Bank Tabungan Negara (BTN)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1311, 13, '1-10007', 'Bank Central Asia (BCA)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1312, 13, '1-10008', 'GoPay', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1313, 13, '1-10009', 'OVO', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1314, 13, '1-10010', 'Dana', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1315, 13, '1-10011', 'Link Aja', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1316, 13, '1-10012', 'Cashlez', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1317, 13, '1-10100', 'Piutang Usaha', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1318, 13, '1-10101', 'Piutang Belum Ditagih', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1319, 13, '1-10200', 'Persediaan Barang', 'Persediaan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1320, 13, '1-10300', 'Piutang Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1321, 13, '1-10301', 'Piutang Karyawan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1322, 13, '1-10400', 'Dana Belum Disetor', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1323, 13, '1-10401', 'Aset Lancar Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1324, 13, '1-10402', 'Biaya Dibayar Di Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1325, 13, '1-10403', 'Uang Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1326, 13, '1-10500', 'PPN Masukan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1327, 13, '1-10501', 'Pajak Penghasilan Dibayar Di Muka - PPh 22', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1328, 13, '1-10502', 'Pajak Penghasilan Dibayar Di Muka - PPh 23', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1329, 13, '1-10503', 'Pajak Penghasilan Dibayar Di Muka - PPh 25', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1330, 13, '1-10700', 'Aktiva Tetap - Tanah', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1331, 13, '1-10701', 'Aset Tetap - Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1332, 13, '1-10702', 'Aset Tetap - Pengembangan Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1333, 13, '1-10703', 'Aset Tetap - Kendaraan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1334, 13, '1-10704', 'Aset Tetap - Mesin & Peralatan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1335, 13, '1-10705', 'Aset Tetap - Peralatan Kantor', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1336, 13, '1-10706', 'Aset Tetap - Aset Sewaan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1337, 13, '1-10707', 'Aset Tidak Berwujud', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1338, 13, '1-10751', 'Akumulasi Penyusutan - Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1339, 13, '1-10752', 'Akumulasi Penyusutan - Pengembangan Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1340, 13, '1-10753', 'Akumulasi Penyusutan - Kendaraan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1341, 13, '1-10754', 'Akumulasi Penyusutan - Mesin & Peralatan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1342, 13, '1-10755', 'Akumulasi Penyusutan - Peralatan Kantor', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1343, 13, '1-10756', 'Akumulasi Penyusutan - Aset Sewaan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1344, 13, '1-10757', 'Akumulasi Armotisasi', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1345, 13, '1-10800', 'Investasi', 'Harta Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1346, 13, '2-20100', 'Hutang Usaha', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1347, 13, '2-20101', 'Hutang Belum Ditagih', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1348, 13, '2-20200', 'Hutang Lainnya', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1349, 13, '2-20201', 'Hutang Gaji', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1350, 13, '2-20202', 'Hutang Dividen', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1351, 13, '2-20203', 'Hutang Bunga', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1352, 13, '2-20204', 'Hutang Komisi', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1353, 13, '2-20205', 'Hutang Biaya', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1354, 13, '2-20206', 'Pendapatan Diterima Dimuka', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1355, 13, '2-20207', 'Uang Muka Penjualan', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1356, 13, '2-20208', 'Deposit Pelanggan', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1357, 13, '2-20209', 'Klaim Biaya Karyawan (Reimbursement)', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1358, 13, '2-20300', 'Hutang Jangka Pendek', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1359, 13, '2-20500', 'PPN Keluaran', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1360, 13, '2-20501', 'Hutang Pajak Penghasilan - PPh 21', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1361, 13, '2-20502', 'Hutang Pajak Penghasilan - PPh 23', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1362, 13, '2-20503', 'Hutang Pajak Penghasilan - PPh 25', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1363, 13, '2-20504', 'Hutang Pajak Penghasilan - PPh 29', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1364, 13, '2-20505', 'Hutang Pajak Penghasilan - PPh Final', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1365, 13, '2-20506', 'Hutang PPh 4 ayat 2', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1366, 13, '2-20600', 'Hutang Pemegang Saham', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1367, 13, '2-20700', 'Hutang Jangka Panjang', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1368, 13, '2-20701', 'Hutang Bank', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1369, 13, '2-20702', 'Hutang Hipotik', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1370, 13, '2-20703', 'Hutang Sewa Pembiayaan', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1371, 13, '3-30000', 'Modal Saham', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1372, 13, '3-30001', 'Modal Disetor', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1373, 13, '3-30002', 'Tambahan Modal Disetor', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1374, 13, '3-30100', 'Laba Ditahan', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1375, 13, '3-30200', 'Laba Periode Berjalan', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1376, 13, '3-30300', 'Dividen', 'Modal', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1377, 13, '3-30999', 'Saldo Awal', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1378, 13, '4-40000', 'Pendapatan Penjualan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1379, 13, '4-40001', 'Pendapatan Jasa', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1380, 13, '4-40002', 'Pendapatan Catering / Masakan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1381, 13, '4-40100', 'Diskon Penjualan', 'Pendapatan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1382, 13, '4-40200', 'Retur Penjualan', 'Pendapatan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1383, 13, '4-40300', 'Pendapatan Pengiriman', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1384, 13, '5-50000', 'Harga Pokok Penjualan (HPP)', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1385, 13, '5-50001', 'Biaya Bahan Baku Makanan', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1386, 13, '5-50002', 'Biaya Tenaga Kerja Langsung', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1387, 13, '5-50003', 'Biaya Overhead Produksi', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1388, 13, '5-50100', 'Diskon Pembelian', 'HPP', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1389, 13, '5-50200', 'Retur Pembelian', 'HPP', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1390, 13, '5-50300', 'Biaya Pengiriman Pembelian', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1391, 13, '5-50400', 'Biaya Import', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1392, 13, '5-50500', 'Biaya Pengemasan & Packaging', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1393, 13, '6-60000', 'Beban Gaji Karyawan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1394, 13, '6-60001', 'Beban Tunjangan & Bonus', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1395, 13, '6-60002', 'Beban Lembur', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1396, 13, '6-60100', 'Beban Sewa Tempat & Gedung', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1397, 13, '6-60101', 'Beban BPJS Ketenagakerjaan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1398, 13, '6-60102', 'Beban BPJS Kesehatan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1399, 13, '6-60103', 'Beban THR & Bonus', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1400, 13, '6-60200', 'Beban Listrik, Air & Gas', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1401, 13, '6-60201', 'Beban Internet & Telepon', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1402, 13, '6-60202', 'Beban Jamuan & Entertainment', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1403, 13, '6-60203', 'Beban Perjalanan Dinas', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1404, 13, '6-60204', 'Beban Asuransi Operasional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1405, 13, '6-60205', 'Beban Kebersihan & Keamanan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1406, 13, '6-60206', 'Beban Legal & Perizinan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1407, 13, '6-60207', 'Beban Konsultan & Profesional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1408, 13, '6-60300', 'Beban Pemasaran & Iklan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1409, 13, '6-60301', 'Beban Promosi & Diskon Promo', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1410, 13, '6-60400', 'Beban Perlengkapan & ATK', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1411, 13, '6-60401', 'Beban Piutang Tak Tertagih', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1412, 13, '6-60500', 'Beban Perbaikan & Pemeliharaan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1413, 13, '6-60600', 'Beban Transportasi & Bensin', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1414, 13, '6-60700', 'Beban Penyusutan Aset', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1415, 13, '6-60800', 'Beban Konsumsi & Dapur Staf', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1416, 13, '6-60900', 'Beban Operasional Lainnya', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1417, 13, '7-70000', 'Pendapatan Bunga Bank', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1418, 13, '7-70100', 'Keuntungan Penjualan Aset', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1419, 13, '7-70200', 'Pendapatan Lain-lain', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1420, 13, '8-80000', 'Beban Administrasi Bank', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1421, 13, '8-80100', 'Beban Bunga Pinjaman', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1422, 13, '8-80200', 'Beban Pajak Penghasilan Perusahaan', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1423, 13, '8-80300', 'Beban Denda & Penalti', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1424, 13, '8-80900', 'Beban Non-Operasional Lainnya', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(1425, 14, '1-10001', 'Kas', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40');
INSERT INTO `accounts` (`id`, `company_id`, `code`, `name`, `category`, `type`, `initial_debit`, `initial_credit`, `parent_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1426, 14, '1-10002', 'Rekening Bank', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1427, 14, '1-10003', 'Bank Mandiri', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1428, 14, '1-10004', 'Bank Negara Indonesia (BNI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1429, 14, '1-10005', 'Bank Rakyat Indonesia (BRI)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1430, 14, '1-10006', 'Bank Tabungan Negara (BTN)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1431, 14, '1-10007', 'Bank Central Asia (BCA)', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1432, 14, '1-10008', 'GoPay', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1433, 14, '1-10009', 'OVO', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1434, 14, '1-10010', 'Dana', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1435, 14, '1-10011', 'Link Aja', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1436, 14, '1-10012', 'Cashlez', 'Kas & Bank', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1437, 14, '1-10100', 'Piutang Usaha', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1438, 14, '1-10101', 'Piutang Belum Ditagih', 'Akun Piutang', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1439, 14, '1-10200', 'Persediaan Barang', 'Persediaan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1440, 14, '1-10300', 'Piutang Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1441, 14, '1-10301', 'Piutang Karyawan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1442, 14, '1-10400', 'Dana Belum Disetor', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1443, 14, '1-10401', 'Aset Lancar Lainnya', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1444, 14, '1-10402', 'Biaya Dibayar Di Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1445, 14, '1-10403', 'Uang Muka', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1446, 14, '1-10500', 'PPN Masukan', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1447, 14, '1-10501', 'Pajak Penghasilan Dibayar Di Muka - PPh 22', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1448, 14, '1-10502', 'Pajak Penghasilan Dibayar Di Muka - PPh 23', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1449, 14, '1-10503', 'Pajak Penghasilan Dibayar Di Muka - PPh 25', 'Harta Lancar Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1450, 14, '1-10700', 'Aktiva Tetap - Tanah', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1451, 14, '1-10701', 'Aset Tetap - Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1452, 14, '1-10702', 'Aset Tetap - Pengembangan Bangunan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1453, 14, '1-10703', 'Aset Tetap - Kendaraan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1454, 14, '1-10704', 'Aset Tetap - Mesin & Peralatan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1455, 14, '1-10705', 'Aset Tetap - Peralatan Kantor', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1456, 14, '1-10706', 'Aset Tetap - Aset Sewaan', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1457, 14, '1-10707', 'Aset Tidak Berwujud', 'Harta Tetap', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1458, 14, '1-10751', 'Akumulasi Penyusutan - Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1459, 14, '1-10752', 'Akumulasi Penyusutan - Pengembangan Bangunan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1460, 14, '1-10753', 'Akumulasi Penyusutan - Kendaraan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1461, 14, '1-10754', 'Akumulasi Penyusutan - Mesin & Peralatan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1462, 14, '1-10755', 'Akumulasi Penyusutan - Peralatan Kantor', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1463, 14, '1-10756', 'Akumulasi Penyusutan - Aset Sewaan', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1464, 14, '1-10757', 'Akumulasi Armotisasi', 'Depresiasi & Amortisasi', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1465, 14, '1-10800', 'Investasi', 'Harta Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1466, 14, '2-20100', 'Hutang Usaha', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1467, 14, '2-20101', 'Hutang Belum Ditagih', 'Akun Hutang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1468, 14, '2-20200', 'Hutang Lainnya', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1469, 14, '2-20201', 'Hutang Gaji', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1470, 14, '2-20202', 'Hutang Dividen', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1471, 14, '2-20203', 'Hutang Bunga', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1472, 14, '2-20204', 'Hutang Komisi', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1473, 14, '2-20205', 'Hutang Biaya', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1474, 14, '2-20206', 'Pendapatan Diterima Dimuka', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1475, 14, '2-20207', 'Uang Muka Penjualan', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1476, 14, '2-20208', 'Deposit Pelanggan', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1477, 14, '2-20209', 'Klaim Biaya Karyawan (Reimbursement)', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1478, 14, '2-20300', 'Hutang Jangka Pendek', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1479, 14, '2-20500', 'PPN Keluaran', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1480, 14, '2-20501', 'Hutang Pajak Penghasilan - PPh 21', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1481, 14, '2-20502', 'Hutang Pajak Penghasilan - PPh 23', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1482, 14, '2-20503', 'Hutang Pajak Penghasilan - PPh 25', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1483, 14, '2-20504', 'Hutang Pajak Penghasilan - PPh 29', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1484, 14, '2-20505', 'Hutang Pajak Penghasilan - PPh Final', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1485, 14, '2-20506', 'Hutang PPh 4 ayat 2', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1486, 14, '2-20600', 'Hutang Pemegang Saham', 'Kewajiban Lancar Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1487, 14, '2-20700', 'Hutang Jangka Panjang', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1488, 14, '2-20701', 'Hutang Bank', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1489, 14, '2-20702', 'Hutang Hipotik', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1490, 14, '2-20703', 'Hutang Sewa Pembiayaan', 'Kewajiban Jangka Panjang', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1491, 14, '3-30000', 'Modal Saham', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1492, 14, '3-30001', 'Modal Disetor', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1493, 14, '3-30002', 'Tambahan Modal Disetor', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1494, 14, '3-30100', 'Laba Ditahan', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1495, 14, '3-30200', 'Laba Periode Berjalan', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1496, 14, '3-30300', 'Dividen', 'Modal', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1497, 14, '3-30999', 'Saldo Awal', 'Modal', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1498, 14, '4-40000', 'Pendapatan Penjualan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1499, 14, '4-40001', 'Pendapatan Jasa', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1500, 14, '4-40002', 'Pendapatan Catering / Masakan', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1501, 14, '4-40100', 'Diskon Penjualan', 'Pendapatan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1502, 14, '4-40200', 'Retur Penjualan', 'Pendapatan', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1503, 14, '4-40300', 'Pendapatan Pengiriman', 'Pendapatan', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1504, 14, '5-50000', 'Harga Pokok Penjualan (HPP)', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1505, 14, '5-50001', 'Biaya Bahan Baku Makanan', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1506, 14, '5-50002', 'Biaya Tenaga Kerja Langsung', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1507, 14, '5-50003', 'Biaya Overhead Produksi', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1508, 14, '5-50100', 'Diskon Pembelian', 'HPP', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1509, 14, '5-50200', 'Retur Pembelian', 'HPP', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1510, 14, '5-50300', 'Biaya Pengiriman Pembelian', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1511, 14, '5-50400', 'Biaya Import', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1512, 14, '5-50500', 'Biaya Pengemasan & Packaging', 'HPP', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1513, 14, '6-60000', 'Beban Gaji Karyawan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1514, 14, '6-60001', 'Beban Tunjangan & Bonus', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1515, 14, '6-60002', 'Beban Lembur', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1516, 14, '6-60100', 'Beban Sewa Tempat & Gedung', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1517, 14, '6-60101', 'Beban BPJS Ketenagakerjaan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1518, 14, '6-60102', 'Beban BPJS Kesehatan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1519, 14, '6-60103', 'Beban THR & Bonus', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1520, 14, '6-60200', 'Beban Listrik, Air & Gas', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1521, 14, '6-60201', 'Beban Internet & Telepon', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1522, 14, '6-60202', 'Beban Jamuan & Entertainment', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1523, 14, '6-60203', 'Beban Perjalanan Dinas', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1524, 14, '6-60204', 'Beban Asuransi Operasional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1525, 14, '6-60205', 'Beban Kebersihan & Keamanan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1526, 14, '6-60206', 'Beban Legal & Perizinan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1527, 14, '6-60207', 'Beban Konsultan & Profesional', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1528, 14, '6-60300', 'Beban Pemasaran & Iklan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1529, 14, '6-60301', 'Beban Promosi & Diskon Promo', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1530, 14, '6-60400', 'Beban Perlengkapan & ATK', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1531, 14, '6-60401', 'Beban Piutang Tak Tertagih', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1532, 14, '6-60500', 'Beban Perbaikan & Pemeliharaan', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1533, 14, '6-60600', 'Beban Transportasi & Bensin', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1534, 14, '6-60700', 'Beban Penyusutan Aset', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1535, 14, '6-60800', 'Beban Konsumsi & Dapur Staf', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1536, 14, '6-60900', 'Beban Operasional Lainnya', 'Beban', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1537, 14, '7-70000', 'Pendapatan Bunga Bank', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1538, 14, '7-70100', 'Keuntungan Penjualan Aset', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1539, 14, '7-70200', 'Pendapatan Lain-lain', 'Pendapatan Lainnya', 'Credit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1540, 14, '8-80000', 'Beban Administrasi Bank', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1541, 14, '8-80100', 'Beban Bunga Pinjaman', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1542, 14, '8-80200', 'Beban Pajak Penghasilan Perusahaan', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1543, 14, '8-80300', 'Beban Denda & Penalti', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(1544, 14, '8-80900', 'Beban Non-Operasional Lainnya', 'Beban Lainnya', 'Debit', 0.00, 0.00, NULL, 1, '2026-09-29 21:14:40', '2026-09-29 21:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `assets`
--

CREATE TABLE `assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `asset_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `acquisition_date` date NOT NULL,
  `usage_date` date DEFAULT NULL,
  `acquisition_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `asset_account_id` bigint(20) UNSIGNED NOT NULL,
  `tax_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `credited_account_id` bigint(20) UNSIGNED NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `is_depreciated` tinyint(1) NOT NULL DEFAULT 0,
  `depreciation_method` varchar(255) DEFAULT 'straight_line',
  `useful_life_years` int(11) DEFAULT NULL,
  `useful_life_months` int(11) DEFAULT NULL,
  `salvage_value` decimal(15,2) NOT NULL DEFAULT 0.00,
  `expense_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accumulated_depreciation_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accumulated_depreciation_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `depreciation_end_date` date DEFAULT NULL,
  `depreciation_status` varchar(255) NOT NULL DEFAULT 'active',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assets`
--

INSERT INTO `assets` (`id`, `company_id`, `asset_type_id`, `code`, `name`, `description`, `acquisition_date`, `usage_date`, `acquisition_cost`, `asset_account_id`, `tax_account_id`, `tax_amount`, `credited_account_id`, `photo_path`, `is_depreciated`, `depreciation_method`, `useful_life_years`, `useful_life_months`, `salvage_value`, `expense_account_id`, `accumulated_depreciation_account_id`, `accumulated_depreciation_amount`, `depreciation_end_date`, `depreciation_status`, `created_by`, `created_at`, `updated_at`) VALUES
(4, 13, NULL, 'kendaraan', 'Motor beat', 'untuk operasional', '2026-10-01', NULL, 10000000.00, 1333, NULL, 0.00, 1305, NULL, 1, 'straight_line', 5, 60, 0.00, 1414, 1340, 0.00, '2031-10-01', 'active', 10, '2026-09-17 00:11:58', '2026-09-17 00:11:58'),
(5, 12, 6, 'beat2026', 'SEPEDA MOTOR BEAT 2026', 'B 1234 GT', '2026-09-01', '2026-09-21', 21000000.00, 1212, NULL, 0.00, 1184, NULL, 1, 'straight_line', 4, 48, 0.00, 1295, 1219, 437500.00, '2030-09-21', 'active', 9, '2026-09-20 22:57:22', '2026-09-20 23:00:28');

-- --------------------------------------------------------

--
-- Table structure for table `asset_depreciation_logs`
--

CREATE TABLE `asset_depreciation_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` bigint(20) UNSIGNED NOT NULL,
  `journal_entry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `period` varchar(7) NOT NULL,
  `depreciation_date` date NOT NULL,
  `depreciation_amount` decimal(15,2) NOT NULL,
  `book_value_before` decimal(15,2) NOT NULL DEFAULT 0.00,
  `book_value_after` decimal(15,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_depreciation_logs`
--

INSERT INTO `asset_depreciation_logs` (`id`, `company_id`, `asset_id`, `journal_entry_id`, `period`, `depreciation_date`, `depreciation_amount`, `book_value_before`, `book_value_after`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 12, 5, 60, '2026-09', '2026-09-30', 437500.00, 21000000.00, 20562500.00, 'Depresiasi metode garis lurus untuk periode 2026-09', 9, '2026-09-20 23:00:28', '2026-09-20 23:00:28');

-- --------------------------------------------------------

--
-- Table structure for table `asset_types`
--

CREATE TABLE `asset_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `useful_life_years` int(11) DEFAULT 4,
  `asset_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `expense_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accumulated_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_depreciated` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_types`
--

INSERT INTO `asset_types` (`id`, `company_id`, `name`, `code`, `useful_life_years`, `asset_account_id`, `expense_account_id`, `accumulated_account_id`, `is_depreciated`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kendaraan', 'KND', 4, 29, 106, 36, 1, 'Mobil operasional, motor, truk armada distribusi', '2026-09-20 21:10:13', '2026-09-20 21:10:13'),
(2, 1, 'Bangunan & Gedung', 'BGN', 20, 27, 104, 34, 1, 'Gedung kantor, ruko, gudang penyimpanan', '2026-09-20 21:10:13', '2026-09-20 21:10:13'),
(3, 1, 'Mesin & Peralatan Pabrik', 'MSN', 8, 30, 107, 37, 1, 'Mesin produksi, alat berat, generator, instalasi', '2026-09-20 21:10:13', '2026-09-20 21:10:13'),
(4, 1, 'Peralatan & Inventaris Kantor', 'PLT', 4, 31, 108, 38, 1, 'Komputer, laptop, printer, AC, meja kursi kantor', '2026-09-20 21:10:13', '2026-09-20 21:10:13'),
(5, 1, 'Tanah', 'TNH', 0, 26, NULL, NULL, 0, 'Lahan tanah usaha (tidak mengalami penyusutan nilai)', '2026-09-20 21:10:13', '2026-09-20 21:10:13'),
(6, 12, 'Kendaraan', 'KND', 4, 1212, NULL, 1219, 1, 'Mobil operasional, motor, truk armada distribusi', '2026-09-20 21:48:32', '2026-09-20 21:48:32'),
(7, 12, 'Bangunan & Gedung', 'BGN', 20, 1210, 1291, 1217, 1, 'Gedung kantor, ruko, gudang penyimpanan', '2026-09-20 21:48:32', '2026-09-20 21:48:32'),
(8, 12, 'Mesin & Peralatan Pabrik', 'MSN', 8, 1213, NULL, 1220, 1, 'Mesin produksi, alat berat, generator, instalasi', '2026-09-20 21:48:32', '2026-09-20 21:48:32'),
(9, 12, 'Peralatan & Inventaris Kantor', 'PLT', 4, 1214, NULL, 1221, 1, 'Komputer, laptop, printer, AC, meja kursi kantor', '2026-09-20 21:48:32', '2026-09-20 21:48:32'),
(10, 12, 'Tanah', 'TNH', 0, 1209, NULL, NULL, 0, 'Lahan tanah usaha (tidak mengalami penyusutan nilai)', '2026-09-20 21:48:32', '2026-09-20 21:48:32');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `closing_periods`
--

CREATE TABLE `closing_periods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `closing_date` datetime NOT NULL,
  `period_name` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `total_revenue` decimal(18,2) NOT NULL DEFAULT 0.00,
  `total_expense` decimal(18,2) NOT NULL DEFAULT 0.00,
  `net_profit_before_tax` decimal(18,2) NOT NULL DEFAULT 0.00,
  `tax_expense_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tax_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `tax_payable_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `retained_earnings_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `net_profit_after_tax` decimal(18,2) NOT NULL DEFAULT 0.00,
  `worksheet_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`worksheet_data`)),
  `journal_entry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `closing_periods`
--

INSERT INTO `closing_periods` (`id`, `company_id`, `closing_date`, `period_name`, `notes`, `total_revenue`, `total_expense`, `net_profit_before_tax`, `tax_expense_account_id`, `tax_amount`, `tax_payable_account_id`, `retained_earnings_account_id`, `net_profit_after_tax`, `worksheet_data`, `journal_entry_id`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 13, '2026-09-30 23:59:59', 'September 2026', 'TUTUP BUKU SEPT 2026', 0.00, 1103500.00, -1103500.00, 1422, 0.00, 1364, 1375, -1103500.00, '{\"closing_date\":\"2026-09-30\",\"rows\":[{\"id\":1305,\"code\":\"1-10001\",\"name\":\"Kas\",\"category\":\"Kas & Bank\",\"type\":\"Debit\",\"ns_debit\":3896500,\"ns_credit\":0,\"lr_debit\":0,\"lr_credit\":0,\"nrc_debit\":3896500,\"nrc_credit\":0},{\"id\":1366,\"code\":\"2-20600\",\"name\":\"Hutang Pemegang Saham\",\"category\":\"Kewajiban Lancar Lainnya\",\"type\":\"Credit\",\"ns_debit\":0,\"ns_credit\":5000000,\"lr_debit\":0,\"lr_credit\":0,\"nrc_debit\":0,\"nrc_credit\":5000000},{\"id\":1400,\"code\":\"6-60200\",\"name\":\"Beban Listrik, Air & Gas\",\"category\":\"Beban\",\"type\":\"Debit\",\"ns_debit\":1003500,\"ns_credit\":0,\"lr_debit\":1003500,\"lr_credit\":0,\"nrc_debit\":0,\"nrc_credit\":0},{\"id\":1410,\"code\":\"6-60400\",\"name\":\"Beban Perlengkapan & ATK\",\"category\":\"Beban\",\"type\":\"Debit\",\"ns_debit\":100000,\"ns_credit\":0,\"lr_debit\":100000,\"lr_credit\":0,\"nrc_debit\":0,\"nrc_credit\":0}],\"totals\":{\"ns_debit\":5000000,\"ns_credit\":5000000,\"lr_debit\":1103500,\"lr_credit\":0,\"nrc_debit\":3896500,\"nrc_credit\":5000000,\"laba_rugi\":-1103500},\"laba_rugi_bersih\":-1103500}', 53, 10, '2026-09-17 00:05:21', '2026-09-17 00:05:21');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `plan_type` enum('free','premium') NOT NULL DEFAULT 'premium',
  `subscription_status` varchar(255) NOT NULL DEFAULT 'trial',
  `subscription_expires_at` datetime DEFAULT NULL,
  `max_companies` int(11) NOT NULL DEFAULT 1,
  `subscription_plan` varchar(255) NOT NULL DEFAULT 'premium',
  `conversion_date` date DEFAULT NULL,
  `is_initial_balance_locked` tinyint(1) NOT NULL DEFAULT 0,
  `owner_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `city`, `address`, `phone`, `email`, `logo`, `plan_type`, `subscription_status`, `subscription_expires_at`, `max_companies`, `subscription_plan`, `conversion_date`, `is_initial_balance_locked`, `owner_id`, `created_at`, `updated_at`) VALUES
(1, 'PT TALENTSMART', 'Bekasi Kota', 'Jl. Boulevard Raya No. 88, Bekasi', '082220073300', 'admin@talentsmart.co.id', NULL, 'premium', 'active', '2029-12-17 08:44:37', 3, 'premium', '2026-09-01', 0, 1, '2026-09-08 20:00:47', '2026-09-23 21:21:18'),
(12, 'TOKO SEMBAKO TAJI', 'Bekasi', NULL, '085714680135', 'taji@gmail.com', NULL, 'premium', 'trial', '2026-09-29 08:46:35', 3, 'premium', '2026-09-01', 0, 9, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(13, 'PT Kanopi Insan Sejahtera', 'Bekasi', NULL, '082220073301', 'priojava4@gmail.com', NULL, 'premium', 'trial', '2026-10-01 06:27:45', 3, 'premium', '2026-09-01', 0, 10, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(14, 'Bisnis Priojava', 'Bekasi', NULL, NULL, 'priojava1@gmail.com', NULL, 'premium', 'trial', '2026-10-14 04:14:40', 3, 'premium', '2026-09-01', 0, 11, '2026-09-29 21:14:40', '2026-09-29 21:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `company_settings`
--

CREATE TABLE `company_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `preview_transaksi` tinyint(1) NOT NULL DEFAULT 1,
  `number_format` varchar(255) NOT NULL DEFAULT '1,000,000.00',
  `decimal_places` int(11) NOT NULL DEFAULT 0,
  `cache_reports` tinyint(1) NOT NULL DEFAULT 0,
  `cache_ar_ap` tinyint(1) NOT NULL DEFAULT 0,
  `gemini_api_key` text DEFAULT NULL,
  `account_inventory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_sales_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_sales_return_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_sales_discount_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_goods_in_transit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_cogs_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_purchase_return_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_expense_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_unbilled_purchases_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_receivable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_payable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_cash_drawer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_rounding_diff_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_sales_deposit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_purchase_downpayment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_settings`
--

INSERT INTO `company_settings` (`id`, `company_id`, `preview_transaksi`, `number_format`, `decimal_places`, `cache_reports`, `cache_ar_ap`, `gemini_api_key`, `account_inventory_id`, `account_sales_id`, `account_sales_return_id`, `account_sales_discount_id`, `account_goods_in_transit_id`, `account_cogs_id`, `account_purchase_return_id`, `account_expense_id`, `account_unbilled_purchases_id`, `account_receivable_id`, `account_payable_id`, `account_cash_drawer_id`, `account_rounding_diff_id`, `account_sales_deposit_id`, `account_purchase_downpayment_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '1,000,000.00', 0, 0, 0, 'AQ.Ab8RN6LoDJ7glHsP2wlfOaR38B9JaMfatPa3C7CCJLkBOYdksQ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-08 20:00:48', '2026-09-08 21:06:43'),
(10, 12, 1, '1,000,000.00', 0, 0, 0, 'AQ.Ab8RN6LoDJ7glHsP2wlfOaR38B9JaMfatPa3C7CCJLkBOYdksQ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(11, 13, 1, '1,000,000.00', 0, 0, 0, 'AQ.Ab8RN6LoDJ7glHsP2wlfOaR38B9JaMfatPa3C7CCJLkBOYdksQ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(12, 14, 1, '1,000,000.00', 0, 0, 0, 'AQ.Ab8RN6LoDJ7glHsP2wlfOaR38B9JaMfatPa3C7CCJLkBOYdksQ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-29 21:14:40', '2026-09-29 21:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `company_user`
--

CREATE TABLE `company_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_user`
--

INSERT INTO `company_user` (`id`, `company_id`, `user_id`, `role`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'admin', '2026-09-08 20:00:47', '2026-09-08 20:00:47'),
(2, 1, 2, 'accountant', '2026-09-08 20:00:47', '2026-09-08 20:00:47'),
(3, 1, 3, 'cashier', '2026-09-08 20:00:47', '2026-09-08 20:00:47'),
(12, 1, 7, 'staff', '2026-09-14 23:35:16', '2026-09-14 23:35:16'),
(13, 1, 8, 'auditor', '2026-09-15 00:32:45', '2026-09-15 00:32:45'),
(14, 12, 9, 'admin', '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(15, 13, 10, 'admin', '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(16, 14, 11, 'admin', '2026-09-29 21:14:40', '2026-09-29 21:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('customer','vendor','employee','other') NOT NULL DEFAULT 'customer',
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `company_id`, `name`, `type`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pelanggan Umum', 'customer', '081234567890', 'customer@example.com', 'Jakarta', '2026-09-08 20:00:50', '2026-09-08 20:00:50'),
(2, 1, 'PT KIE Indonesia', 'customer', '-', NULL, NULL, '2026-09-08 20:26:57', '2026-09-08 20:26:57'),
(3, 1, 'PT. Lokatara Abinaya', 'vendor', NULL, NULL, NULL, '2026-09-08 20:27:35', '2026-09-08 20:27:35'),
(7, 13, 'DAYA TALENTA', 'customer', NULL, NULL, NULL, '2026-09-16 23:46:07', '2026-09-16 23:46:07');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `company_id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'TJL', 'Divisi Kemitraan TJL', 'Departemen khusus kemitraan proyek TJL', 1, '2026-09-17 21:38:29', '2026-09-17 21:38:29'),
(2, 1, 'DTG', 'DTG', NULL, 1, '2026-09-18 02:41:07', '2026-09-18 02:41:07');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `journal_entries`
--

CREATE TABLE `journal_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `entry_number` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL DEFAULT '00:00:00',
  `reference_number` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `journal_entries`
--

INSERT INTO `journal_entries` (`id`, `company_id`, `transaction_id`, `entry_number`, `date`, `time`, `reference_number`, `description`, `created_by`, `created_at`, `updated_at`) VALUES
(33, 12, 35, 'JRN/202609/0001', '2026-09-17', '02:21:00', 'TRX/202609/0001', 'Transfer Kas - PAK TAJI SETOR UANG   DI BANK BCA', 9, '2026-09-16 19:22:54', '2026-09-16 19:22:54'),
(34, 12, 36, 'JRN/202609/0002', '2026-09-17', '02:23:00', 'TRX/202609/0002', 'Pengeluaran - setor lagi ke kas 30jt dari pak taji', 9, '2026-09-16 19:24:14', '2026-09-16 19:24:14'),
(35, 12, 37, 'JRN/202609/0003', '2026-09-17', '02:25:00', 'TRX/202609/0003', 'Pengeluaran - utnuk alat kair dan komputer second', 9, '2026-09-16 19:26:00', '2026-09-16 19:26:00'),
(36, 12, 38, 'JRN/202609/0004', '2026-09-17', '02:27:00', 'TRX/202609/0004', 'Pengeluaran - PEMBAYARAN BIAYA LISTRIK', 9, '2026-09-16 19:29:02', '2026-09-16 19:29:02'),
(37, 12, 39, 'JRN/202609/0005', '2026-09-17', '02:31:00', 'TRX/202609/0005', 'Pengeluaran - beras dan minyak goreng 1 karung 100kg dan  20liter', 9, '2026-09-16 19:32:54', '2026-09-16 19:32:54'),
(38, 12, 40, 'JRN/202609/0006', '2026-09-17', '02:33:00', 'TRX/202609/0006', 'Jurnal Majemuk - penjualan beras 20kg dan minyak 4 liter', 9, '2026-09-16 19:36:16', '2026-09-16 19:36:16'),
(39, 12, 41, 'JRN/202609/0007', '2026-09-17', '02:51:00', 'TRX/202609/0007', 'Pengeluaran - Beli beras lagi 1 karung 10 liter minyak hutang dulu', 9, '2026-09-16 19:56:41', '2026-09-16 19:56:41'),
(40, 12, 42, 'JRN/202609/0008', '2026-09-17', '02:57:00', 'TRX/202609/0008', 'Jurnal Majemuk - Pelanggan tetap mengambil sembako total senilai Rp300.000 tapi janjinya dibayar minggu depan. Diketahui modal (HPP) barang tersebut adalah Rp200.000.', 9, '2026-09-16 19:59:30', '2026-09-16 19:59:30'),
(41, 12, 43, 'JRN/202609/0009', '2026-09-17', '03:05:00', 'TRX/202609/0009', 'Pengeluaran - Toko membayar hutang pembelian minyak goreng tempo hari sebesar Rp2.000.000 menggunakan uang tunai dari kas.', 9, '2026-09-16 20:06:52', '2026-09-16 20:06:52'),
(42, 12, 44, 'JRN/202609/0010', '2026-09-17', '03:07:00', 'TRX/202609/0010', 'Pengeluaran - pelunasan vendor A', 9, '2026-09-16 20:08:19', '2026-09-16 20:08:19'),
(44, 12, 46, 'JRN/202609/0011', '2026-09-17', '03:17:00', 'TRX/202609/0011', 'Pemasukan - pelunasan bon pelanggan A', 9, '2026-09-16 20:18:09', '2026-09-16 20:18:09'),
(45, 12, 47, 'JRN/202609/0012', '2026-09-17', '03:27:00', 'TRX/202609/0012', 'Pemasukan - bayar lunas utang pelanggan', 9, '2026-09-16 20:27:40', '2026-09-16 20:27:40'),
(46, 12, 48, 'JRN/202609/0013', '2026-09-17', '03:27:00', 'TRX/202609/0013', 'Jurnal Majemuk - JOKO HUTANG LAGI BON KURANG 100 RIBU', 9, '2026-09-16 20:35:47', '2026-09-16 20:35:47'),
(48, 12, 50, 'JRN/202609/0014', '2026-09-17', '06:13:18', 'TRX/202609/0014', 'Pengeluaran - Beli token listrik toko via API', NULL, '2026-09-16 23:13:18', '2026-09-16 23:13:18'),
(50, 13, 52, 'JRN/202609/0001', '2026-09-17', '06:36:00', 'TRX/202609/0001', 'Pemasukan - Pinjam ke bu prapti 5 juta', 10, '2026-09-16 23:38:52', '2026-09-16 23:38:52'),
(51, 13, 53, 'JRN/202609/0002', '2026-09-17', '06:39:00', 'TRX/202609/0002', 'Pengeluaran - kertas a4 1 rim', 10, '2026-09-16 23:40:12', '2026-09-16 23:40:12'),
(52, 13, 54, 'JRN/202609/0003', '2026-09-17', '06:40:00', 'TRX/202609/0003', 'Pengeluaran - bayar listrik token', 10, '2026-09-16 23:43:01', '2026-09-16 23:43:01'),
(53, 13, NULL, 'CLO/202609/0004', '2026-09-30', '23:59:59', 'TUTUP-BUKU-202609', 'Jurnal Penutup - TUTUP BUKU SEPT 2026', 10, '2026-09-17 00:05:21', '2026-09-17 00:05:21'),
(54, 13, 55, 'JRN/202610/0001', '2026-10-01', '07:11:58', 'TRX/202610/0001', 'Pengeluaran - Perolehan Aset Tetap: Motor beat (kendaraan)', 10, '2026-09-17 00:11:58', '2026-09-17 00:11:58'),
(55, 13, 56, 'JRN/202609/0004', '2026-09-17', '07:29:00', 'TRX/202609/0004', 'Pengeluaran - JALAN JALAN KE DASTAN', 10, '2026-09-17 00:30:10', '2026-09-17 00:30:10'),
(56, 13, 57, 'JRN/202609/0005', '2026-09-17', '07:30:00', 'TRX/202609/0005', 'Pengeluaran - JALAN KE TJL', 10, '2026-09-17 00:31:04', '2026-09-17 00:31:04'),
(57, 1, 58, 'JRN/202609/0001', '2026-09-18', '06:58:00', 'TRX/202609/0001', 'Pemasukan - pendapatan DP DARI kandidat', NULL, '2026-09-17 23:59:57', '2026-09-17 23:59:57'),
(58, 1, 59, 'JRN/202609/0002', '2026-09-18', '09:41:00', 'TRX/202609/0002', 'Pengeluaran - PENDAPATAN DTG', NULL, '2026-09-18 02:41:52', '2026-09-18 02:41:52'),
(59, 12, 60, 'JRN/202609/0015', '2026-09-01', '05:57:22', 'TRX/202609/0015', 'Pengeluaran - Perolehan Aset Tetap: SEPEDA MOTOR BEAT 2026 (beat2026)', 9, '2026-09-20 22:57:22', '2026-09-20 22:57:22'),
(60, 12, 61, 'JRN/202609/0016', '2026-09-30', '23:59:59', 'TRX/202609/0016', 'Pengeluaran - Penyusutan Aset Bulanan (2026-09): SEPEDA MOTOR BEAT 2026 [beat2026]', 9, '2026-09-20 23:00:28', '2026-09-20 23:00:28');

-- --------------------------------------------------------

--
-- Table structure for table `journal_items`
--

CREATE TABLE `journal_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `journal_entry_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `debit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `memo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `journal_items`
--

INSERT INTO `journal_items` (`id`, `journal_entry_id`, `account_id`, `debit`, `credit`, `memo`, `created_at`, `updated_at`) VALUES
(72, 33, 1190, 20000000.00, 0.00, 'PAK TAJI SETOR UANG   DI BANK BCA', '2026-09-16 19:22:54', '2026-09-16 19:22:54'),
(73, 33, 1184, 0.00, 20000000.00, 'PAK TAJI SETOR UANG   DI BANK BCA', '2026-09-16 19:22:54', '2026-09-16 19:22:54'),
(74, 34, 1184, 30000000.00, 0.00, 'setor lagi ke kas 30jt dari pak taji', '2026-09-16 19:24:14', '2026-09-16 19:24:14'),
(75, 34, 1251, 0.00, 30000000.00, 'setor lagi ke kas 30jt dari pak taji', '2026-09-16 19:24:14', '2026-09-16 19:24:14'),
(76, 35, 1214, 3000000.00, 0.00, 'utnuk alat kair dan komputer second', '2026-09-16 19:26:00', '2026-09-16 19:26:00'),
(77, 35, 1184, 0.00, 3000000.00, 'utnuk alat kair dan komputer second', '2026-09-16 19:26:00', '2026-09-16 19:26:00'),
(78, 36, 1279, 150000.00, 0.00, 'PEMBAYARAN BIAYA LISTRIK', '2026-09-16 19:29:02', '2026-09-16 19:29:02'),
(79, 36, 1184, 0.00, 150000.00, 'PEMBAYARAN BIAYA LISTRIK', '2026-09-16 19:29:02', '2026-09-16 19:29:02'),
(80, 37, 1198, 3500000.00, 0.00, 'beras dan minyak goreng 1 karung 100kg dan  20liter', '2026-09-16 19:32:54', '2026-09-16 19:32:54'),
(81, 37, 1184, 0.00, 3500000.00, 'beras dan minyak goreng 1 karung 100kg dan  20liter', '2026-09-16 19:32:54', '2026-09-16 19:32:54'),
(82, 38, 1184, 750000.00, 0.00, 'Penerimaan Kas dari Pelanggan', '2026-09-16 19:36:16', '2026-09-16 19:36:16'),
(83, 38, 1257, 0.00, 750000.00, 'Penjualan Barang (Oli)', '2026-09-16 19:36:16', '2026-09-16 19:36:16'),
(84, 38, 1263, 500000.00, 0.00, 'Beban Pokok Penjualan (HPP Oli)', '2026-09-16 19:36:16', '2026-09-16 19:36:16'),
(85, 38, 1198, 0.00, 500000.00, 'Pengurangan Stok Persediaan (Oli)', '2026-09-16 19:36:16', '2026-09-16 19:36:16'),
(86, 39, 1198, 2300000.00, 0.00, 'Beli beras lagi 1 karung 10 liter minyak hutang dulu', '2026-09-16 19:56:41', '2026-09-16 19:56:41'),
(87, 39, 1225, 0.00, 2300000.00, 'Beli beras lagi 1 karung 10 liter minyak hutang dulu', '2026-09-16 19:56:41', '2026-09-16 19:56:41'),
(88, 40, 1196, 300000.00, 0.00, 'bon pelanggan', '2026-09-16 19:59:31', '2026-09-16 19:59:31'),
(89, 40, 1257, 0.00, 300000.00, 'Pelanggan tetap mengambil sembako total senilai Rp300.000 tapi janjinya dibayar minggu depan. Diketahui modal (HPP) barang tersebut adalah Rp200.000.', '2026-09-16 19:59:31', '2026-09-16 19:59:31'),
(90, 40, 1263, 200000.00, 0.00, 'Pelanggan tetap mengambil sembako total senilai Rp300.000 tapi janjinya dibayar minggu depan. Diketahui modal (HPP) barang tersebut adalah Rp200.000.', '2026-09-16 19:59:31', '2026-09-16 19:59:31'),
(91, 40, 1198, 0.00, 200000.00, 'Pelanggan tetap mengambil sembako total senilai Rp300.000 tapi janjinya dibayar minggu depan. Diketahui modal (HPP) barang tersebut adalah Rp200.000.', '2026-09-16 19:59:31', '2026-09-16 19:59:31'),
(92, 41, 1225, 2000000.00, 0.00, 'Toko membayar hutang pembelian minyak goreng tempo hari sebesar Rp2.000.000 menggunakan uang tunai dari kas.', '2026-09-16 20:06:52', '2026-09-16 20:06:52'),
(93, 41, 1184, 0.00, 2000000.00, 'Toko membayar hutang pembelian minyak goreng tempo hari sebesar Rp2.000.000 menggunakan uang tunai dari kas.', '2026-09-16 20:06:52', '2026-09-16 20:06:52'),
(94, 42, 1225, 300000.00, 0.00, 'pelunasan vendor A', '2026-09-16 20:08:19', '2026-09-16 20:08:19'),
(95, 42, 1184, 0.00, 300000.00, 'pelunasan vendor A', '2026-09-16 20:08:19', '2026-09-16 20:08:19'),
(98, 44, 1184, 100000.00, 0.00, 'pelunasan bon pelanggan A', '2026-09-16 20:18:09', '2026-09-16 20:18:09'),
(99, 44, 1196, 0.00, 100000.00, 'pelunasan bon pelanggan A', '2026-09-16 20:18:09', '2026-09-16 20:18:09'),
(100, 45, 1184, 200000.00, 0.00, 'bayar lunas utang pelanggan', '2026-09-16 20:27:40', '2026-09-16 20:27:40'),
(101, 45, 1196, 0.00, 200000.00, 'bayar lunas utang pelanggan', '2026-09-16 20:27:40', '2026-09-16 20:27:40'),
(102, 46, 1184, 200000.00, 0.00, 'JOKO HUTANG LAGI BON KURANG 100 RIBU', '2026-09-16 20:35:47', '2026-09-16 20:35:47'),
(103, 46, 1196, 100000.00, 0.00, 'JOKO HUTANG LAGI BON KURANG 100 RIBU', '2026-09-16 20:35:47', '2026-09-16 20:35:47'),
(104, 46, 1257, 0.00, 300000.00, 'JOKO HUTANG LAGI BON KURANG 100 RIBU', '2026-09-16 20:35:47', '2026-09-16 20:35:47'),
(105, 46, 1263, 200000.00, 0.00, 'JOKO HUTANG LAGI BON KURANG 100 RIBU', '2026-09-16 20:35:47', '2026-09-16 20:35:47'),
(106, 46, 1198, 0.00, 200000.00, 'JOKO HUTANG LAGI BON KURANG 100 RIBU', '2026-09-16 20:35:47', '2026-09-16 20:35:47'),
(109, 48, 1279, 75000.00, 0.00, 'Beli token listrik toko via API', '2026-09-16 23:13:18', '2026-09-16 23:13:18'),
(110, 48, 1184, 0.00, 75000.00, 'Beli token listrik toko via API', '2026-09-16 23:13:18', '2026-09-16 23:13:18'),
(113, 50, 1305, 5000000.00, 0.00, 'Pinjam ke bu prapti 5 juta', '2026-09-16 23:38:52', '2026-09-16 23:38:52'),
(114, 50, 1366, 0.00, 5000000.00, 'Pinjam ke bu prapti 5 juta', '2026-09-16 23:38:52', '2026-09-16 23:38:52'),
(115, 51, 1410, 100000.00, 0.00, 'kertas a4 1 rim', '2026-09-16 23:40:12', '2026-09-16 23:40:12'),
(116, 51, 1305, 0.00, 100000.00, 'kertas a4 1 rim', '2026-09-16 23:40:12', '2026-09-16 23:40:12'),
(117, 52, 1400, 1003500.00, 0.00, 'bayar listrik token', '2026-09-16 23:43:01', '2026-09-16 23:43:01'),
(118, 52, 1305, 0.00, 1003500.00, 'bayar listrik token', '2026-09-16 23:43:01', '2026-09-16 23:43:01'),
(119, 53, 1400, 0.00, 1003500.00, 'Penutupan Beban Beban Listrik, Air & Gas', '2026-09-17 00:05:21', '2026-09-17 00:05:21'),
(120, 53, 1410, 0.00, 100000.00, 'Penutupan Beban Beban Perlengkapan & ATK', '2026-09-17 00:05:21', '2026-09-17 00:05:21'),
(121, 53, 1375, 1103500.00, 0.00, 'Transfer Rugi Bersih ke Laba Ditahan', '2026-09-17 00:05:21', '2026-09-17 00:05:21'),
(122, 54, 1333, 10000000.00, 0.00, 'Perolehan Aset Tetap: Motor beat (kendaraan)', '2026-09-17 00:11:58', '2026-09-17 00:11:58'),
(123, 54, 1305, 0.00, 10000000.00, 'Perolehan Aset Tetap: Motor beat (kendaraan)', '2026-09-17 00:11:58', '2026-09-17 00:11:58'),
(124, 55, 1413, 50000.00, 0.00, 'JALAN JALAN KE DASTAN', '2026-09-17 00:30:10', '2026-09-17 00:30:10'),
(125, 55, 1305, 0.00, 50000.00, 'JALAN JALAN KE DASTAN', '2026-09-17 00:30:10', '2026-09-17 00:30:10'),
(126, 56, 1413, 100000.00, 0.00, 'JALAN KE TJL', '2026-09-17 00:31:04', '2026-09-17 00:31:04'),
(127, 56, 1305, 0.00, 100000.00, 'JALAN KE TJL', '2026-09-17 00:31:04', '2026-09-17 00:31:04'),
(128, 57, 4, 1500000.00, 0.00, 'pendapatan DP DARI kandidat', '2026-09-17 23:59:57', '2026-09-17 23:59:57'),
(129, 57, 50, 0.00, 1500000.00, 'pendapatan DP DARI kandidat', '2026-09-17 23:59:57', '2026-09-17 23:59:57'),
(130, 58, 1, 2000000.00, 0.00, 'PENDAPATAN DTG', '2026-09-18 02:41:52', '2026-09-18 02:41:52'),
(131, 58, 50, 0.00, 2000000.00, 'PENDAPATAN DTG', '2026-09-18 02:41:52', '2026-09-18 02:41:52'),
(132, 59, 1212, 21000000.00, 0.00, 'Perolehan Aset Tetap: SEPEDA MOTOR BEAT 2026 (beat2026)', '2026-09-20 22:57:22', '2026-09-20 22:57:22'),
(133, 59, 1184, 0.00, 21000000.00, 'Perolehan Aset Tetap: SEPEDA MOTOR BEAT 2026 (beat2026)', '2026-09-20 22:57:22', '2026-09-20 22:57:22'),
(134, 60, 1295, 437500.00, 0.00, 'Penyusutan Aset Bulanan (2026-09): SEPEDA MOTOR BEAT 2026 [beat2026]', '2026-09-20 23:00:28', '2026-09-20 23:00:28'),
(135, 60, 1219, 0.00, 437500.00, 'Penyusutan Aset Bulanan (2026-09): SEPEDA MOTOR BEAT 2026 [beat2026]', '2026-09-20 23:00:28', '2026-09-20 23:00:28');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_09_000001_create_accounting_tables', 1),
(5, '2026_09_09_000002_add_lock_initial_balance_to_companies', 1),
(6, '2026_09_09_033018_create_assets_table', 2),
(7, '2026_09_09_040954_create_closing_periods_table', 3),
(8, '2026_09_09_042037_add_tax_accounts_to_taxes_table', 4),
(9, '2026_09_09_080000_create_saas_subscriptions_table', 5),
(10, '2026_09_09_090000_add_account_mappings_to_company_settings', 6),
(11, '2026_09_10_000001_fix_tenant_unique_constraints', 7),
(12, '2026_09_14_033150_add_gemini_api_key_to_company_settings', 8),
(13, '2026_09_15_000001_create_saas_payment_settings_table', 9),
(14, '2026_09_15_000002_create_saas_plans_table', 10),
(15, '2026_09_15_000003_add_snap_token_to_subscription_invoices', 11),
(16, '2026_09_15_074320_add_max_companies_to_companies_table', 12),
(17, '2026_09_18_000001_create_departments_and_projects_tables', 13),
(18, '2026_09_21_000001_create_asset_types_and_depreciation_logs', 14),
(19, '2026_09_24_061740_create_personal_access_tokens_table', 15);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `company_id`, `name`, `account_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kas Tunai', 1, '2026-09-08 20:00:50', '2026-09-08 20:00:50'),
(2, 1, 'Transfer Bank BCA', 7, '2026-09-08 20:00:50', '2026-09-08 20:00:50'),
(3, 1, 'GoPay', 8, '2026-09-08 20:00:50', '2026-09-08 20:00:50'),
(4, 1, 'QRIS', 11, '2026-09-08 20:10:21', '2026-09-08 20:10:21'),
(29, 12, 'Kas Tunai', 1184, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(30, 12, 'Transfer Bank BCA', 1190, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(31, 12, 'QRIS Instant', 1184, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(32, 13, 'Kas Tunai', 1305, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(33, 13, 'Transfer Bank BCA', 1311, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(34, 13, 'QRIS Instant', 1305, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(35, 14, 'Kas Tunai', 1425, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(36, 14, 'Transfer Bank BCA', 1431, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(37, 14, 'QRIS Instant', 1425, '2026-09-29 21:14:40', '2026-09-29 21:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(2, 'App\\Models\\User', 1, 'Integration Token (24 Sep 2026)', '9f322f39e4a66a755f40b78abae175ee102958f899100f8002a753eb6eb5e744', '[\"*\"]', NULL, NULL, '2026-09-23 23:27:26', '2026-09-23 23:27:26'),
(3, 'App\\Models\\User', 1, 'Postman_Client', '5f25f0eaa64a0cc771de13af173de01e28bdc25af7ebe9475d1a4374d3550179', '[\"*\"]', NULL, NULL, '2026-09-23 23:38:05', '2026-09-23 23:38:05'),
(4, 'App\\Models\\User', 1, 'Postman_Client', '060bfeaca5ccc6752a8dd39e37cb89003ce2c297feb1e964072ac2754898b298', '[\"*\"]', NULL, NULL, '2026-09-27 20:07:34', '2026-09-27 20:07:34'),
(5, 'App\\Models\\User', 9, 'Postman_Client', '341da3b10a89399da60b55e2fb593ef46c753eccfe5110246309035c0465dcc4', '[\"*\"]', NULL, NULL, '2026-09-27 20:10:00', '2026-09-27 20:10:00'),
(6, 'App\\Models\\User', 9, 'Postman_Client', 'ef2cd15c80dcc50045f9bbc5dff5b78bfdb2a63ea134f2c4a1a91be933edc4d4', '[\"*\"]', NULL, NULL, '2026-09-27 20:34:25', '2026-09-27 20:34:25'),
(7, 'App\\Models\\User', 9, 'Postman_Client', 'a4c60da2e633642367b747560a729e16d72f8b54ed0c150c0f45ebda0987c7a9', '[\"*\"]', NULL, NULL, '2026-09-27 20:34:43', '2026-09-27 20:34:43'),
(8, 'App\\Models\\User', 9, 'Postman_Client', '664f31d1448f266374a93a7fd1a4bc8496808b67274de955142e14cb2bd4ae1c', '[\"*\"]', NULL, NULL, '2026-09-27 21:18:42', '2026-09-27 21:18:42'),
(9, 'App\\Models\\User', 9, 'Postman_Client', '2f003ee0534afb9757b2bedd2a5536a97c9b556c24f7374cc0a157d83d86723e', '[\"*\"]', NULL, NULL, '2026-09-28 00:25:42', '2026-09-28 00:25:42'),
(10, 'App\\Models\\User', 9, 'test', '9c7db61baf60ecaadb957c9d60cd8891b0a38e46f306060c6ceba49d20dc43ad', '[\"*\"]', '2026-09-28 00:43:42', NULL, '2026-09-28 00:41:48', '2026-09-28 00:43:42'),
(11, 'App\\Models\\User', 9, 'Postman_Client', '983dd3366acdc1c4c48f2b58a96386aa28bb1d8cb1903e2c6b7eb69579af7e39', '[\"*\"]', '2026-09-28 01:12:35', NULL, '2026-09-28 01:11:43', '2026-09-28 01:12:35'),
(12, 'App\\Models\\User', 9, 'Postman_Client', '08a1b02768b1dff6a7bcd56a6103c81862a86b11e74fb5b4547c7588766731bc', '[\"*\"]', '2026-09-28 22:59:26', NULL, '2026-09-28 22:40:34', '2026-09-28 22:59:26');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `contract_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','completed','on_hold') NOT NULL DEFAULT 'active',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `company_id`, `department_id`, `code`, `name`, `contract_amount`, `start_date`, `end_date`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'PRJ-TJL-A', 'Project A - Pengadaan TJL', 50000000.00, NULL, NULL, 'active', NULL, '2026-09-17 21:41:45', '2026-09-17 21:41:45');

-- --------------------------------------------------------

--
-- Table structure for table `saas_payment_settings`
--

CREATE TABLE `saas_payment_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `midtrans_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `midtrans_server_key` varchar(255) DEFAULT NULL,
  `midtrans_client_key` varchar(255) DEFAULT NULL,
  `midtrans_merchant_id` varchar(255) DEFAULT NULL,
  `midtrans_is_production` tinyint(1) NOT NULL DEFAULT 0,
  `xendit_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `xendit_secret_key` varchar(255) DEFAULT NULL,
  `xendit_public_key` varchar(255) DEFAULT NULL,
  `xendit_webhook_token` varchar(255) DEFAULT NULL,
  `xendit_is_production` tinyint(1) NOT NULL DEFAULT 0,
  `manual_transfer_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `bank_accounts_info` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saas_payment_settings`
--

INSERT INTO `saas_payment_settings` (`id`, `midtrans_enabled`, `midtrans_server_key`, `midtrans_client_key`, `midtrans_merchant_id`, `midtrans_is_production`, `xendit_enabled`, `xendit_secret_key`, `xendit_public_key`, `xendit_webhook_token`, `xendit_is_production`, `manual_transfer_enabled`, `bank_accounts_info`, `created_at`, `updated_at`) VALUES
(1, 1, 'SB-Mid-server-hHmhs2IKssYW4mnL_dVYiE0A', 'SB-Mid-client-lVTtdlqWA9350pM3', 'G874319890', 0, 0, 'xnd_development_SecretDemoKey123', 'xnd_public_DemoKey123', 'wh_token_demo_123', 0, 1, 'BCA: 800-123-4567 a/n PT Akuntansi Cloud Indonesia\r\nMandiri: 137-00-123456-7 a/n PT Akuntansi Cloud Indonesia', '2026-09-14 21:42:49', '2026-09-15 00:06:50');

-- --------------------------------------------------------

--
-- Table structure for table `saas_plans`
--

CREATE TABLE `saas_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price_monthly` decimal(18,2) NOT NULL DEFAULT 99000.00,
  `discount_6_months` int(11) NOT NULL DEFAULT 10,
  `discount_12_months` int(11) NOT NULL DEFAULT 20,
  `max_branches` int(11) DEFAULT 2,
  `description` text DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saas_plans`
--

INSERT INTO `saas_plans` (`id`, `code`, `name`, `price_monthly`, `discount_6_months`, `discount_12_months`, `max_branches`, `description`, `features`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'standard', 'Standard', 99000.00, 10, 20, 2, 'Maks 2 Cabang, Kasir POS, Laporan Keuangan Dasar', '[\"Maksimal 2 Cabang\",\"Kasir POS & Catat Transaksi Harian\",\"Master 120 Bagan Akun (COA)\",\"Laporan Laba Rugi & Arus Kas Dasar\"]', 1, '2026-09-14 22:53:42', '2026-09-14 22:53:42'),
(2, 'premium', 'Pro Enterprise', 249000.00, 10, 20, NULL, 'Unlimited Cabang, AI Jurnal Google Gemini & Pajak DJP', '[\"Unlimited Cabang (Banyak Outlet)\",\"AI Natural Language Journaling (Google Gemini)\",\"Modul Pajak DJP Lengkap (PPN, PPh 21, PPh 23, PPh Final)\",\"Laporan Akuntansi Lengkap: Neraca Saldo, Buku Besar, Tutup Buku\",\"Multi-User Penuh (Owner, Akuntan, Kasir, Auditor)\"]', 1, '2026-09-14 22:53:42', '2026-09-14 22:53:42');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ban0l7ptyVQcON1kFWjrQmwz0nNtLBcgl3R0z7Bc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiR3p3WHRsWGtUWnN4WER5c0wxUVJDbDFDT2dZVkxDN084Y3NCQTZZciI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zZXR0aW5ncy9tYWluIjtzOjU6InJvdXRlIjtzOjEzOiJzZXR0aW5ncy5tYWluIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJhY3RpdmVfY29tcGFueV9pZCI7aToxO30=', 1790750170);

-- --------------------------------------------------------

--
-- Table structure for table `subscription_invoices`
--

CREATE TABLE `subscription_invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `plan_name` varchar(255) NOT NULL DEFAULT 'premium',
  `duration_months` int(11) NOT NULL DEFAULT 1,
  `amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `status` enum('paid','pending','rejected','expired') NOT NULL DEFAULT 'pending',
  `description` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `snap_redirect_url` text DEFAULT NULL,
  `proof_file` varchar(255) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscription_invoices`
--

INSERT INTO `subscription_invoices` (`id`, `company_id`, `invoice_number`, `plan_name`, `duration_months`, `amount`, `status`, `description`, `payment_method`, `snap_token`, `snap_redirect_url`, `proof_file`, `start_date`, `end_date`, `paid_at`, `created_by`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'INV2026090908443727', 'premium', 1, 0.00, 'paid', 'Trial fitur premium 14 hari', 'Trial Activation', NULL, NULL, NULL, '2026-09-08 08:44:37', '2026-09-23 08:44:37', '2026-09-08 08:44:37', 4, NULL, '2026-09-09 01:44:37', '2026-09-09 01:44:37'),
(2, 1, 'INV2026090908451736', 'premium', 6, 1344600.00, 'paid', 'Perpanjangan Paket Premium (6 Bulan)', 'Transfer Bank BCA (Otomatis)', NULL, NULL, NULL, '2026-09-23 08:44:37', '2027-03-23 08:44:37', '2026-09-09 08:45:17', 4, NULL, '2026-09-09 01:45:17', '2026-09-09 01:45:17'),
(15, 12, 'INV2026091508463533', 'premium', 1, 0.00, 'paid', 'Trial fitur premium 14 hari', 'Trial Onboarding', NULL, NULL, NULL, '2026-09-15 08:46:35', '2026-09-29 08:46:35', '2026-09-15 08:46:35', 9, NULL, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(16, 13, 'INV2026091706274527', 'premium', 1, 0.00, 'paid', 'Trial fitur premium 14 hari', 'Trial Onboarding', NULL, NULL, NULL, '2026-09-17 06:27:45', '2026-10-01 06:27:45', '2026-09-17 06:27:45', 10, NULL, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(17, 14, 'INV2026093004144048', 'premium', 1, 0.00, 'paid', 'Trial fitur premium 14 hari', 'Trial Onboarding', NULL, NULL, NULL, '2026-09-30 04:14:40', '2026-10-14 04:14:40', '2026-09-30 04:14:40', 11, NULL, '2026-09-29 21:14:40', '2026-09-29 21:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `color` varchar(20) NOT NULL DEFAULT '#3b82f6',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `company_id`, `name`, `color`, `created_at`, `updated_at`) VALUES
(3, 13, 'dastan', '#f59e0b', '2026-09-16 23:36:14', '2026-09-16 23:36:14'),
(4, 13, 'TJL', '#10b981', '2026-09-16 23:36:27', '2026-09-16 23:36:27'),
(5, 1, 'progres', '#10b981', '2026-09-20 20:55:27', '2026-09-20 20:55:27');

-- --------------------------------------------------------

--
-- Table structure for table `taxes`
--

CREATE TABLE `taxes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_withholding` tinyint(1) NOT NULL DEFAULT 0,
  `sales_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `purchase_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `taxes`
--

INSERT INTO `taxes` (`id`, `company_id`, `name`, `rate`, `is_withholding`, `sales_account_id`, `purchase_account_id`, `account_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'PPN 11%', 11.00, 0, NULL, 22, NULL, '2026-09-08 21:24:07', '2026-09-08 21:24:07'),
(18, 12, 'PPN 11%', 11.00, 0, 1238, 1205, NULL, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(19, 12, 'PPh 23 (Jasa) 2%', 2.00, 1, 1238, 1205, NULL, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(20, 13, 'PPN 11%', 11.00, 0, 1359, 1326, NULL, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(21, 13, 'PPh 23 (Jasa) 2%', 2.00, 1, 1359, 1326, NULL, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(22, 14, 'PPN 11%', 11.00, 0, 1479, 1446, NULL, '2026-09-29 21:14:40', '2026-09-29 21:14:40'),
(23, 14, 'PPh 23 (Jasa) 2%', 2.00, 1, 1479, 1446, NULL, '2026-09-29 21:14:40', '2026-09-29 21:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_number` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL DEFAULT '00:00:00',
  `type` enum('income','expense','transfer','journal') NOT NULL DEFAULT 'income',
  `contact_id` bigint(20) UNSIGNED DEFAULT NULL,
  `debit_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `credit_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `tag_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tax_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `company_id`, `transaction_number`, `date`, `time`, `type`, `contact_id`, `debit_account_id`, `credit_account_id`, `amount`, `notes`, `tag_id`, `department_id`, `project_id`, `tax_id`, `created_by`, `created_at`, `updated_at`) VALUES
(35, 12, 'TRX/202609/0001', '2026-09-17', '02:21:00', 'transfer', NULL, 1190, 1184, 20000000.00, 'PAK TAJI SETOR UANG   DI BANK BCA', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:22:54', '2026-09-16 19:22:54'),
(36, 12, 'TRX/202609/0002', '2026-09-17', '02:23:00', 'expense', NULL, 1184, 1251, 30000000.00, 'setor lagi ke kas 30jt dari pak taji', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:24:14', '2026-09-16 19:24:14'),
(37, 12, 'TRX/202609/0003', '2026-09-17', '02:25:00', 'expense', NULL, 1214, 1184, 3000000.00, 'utnuk alat kair dan komputer second', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:26:00', '2026-09-16 19:26:00'),
(38, 12, 'TRX/202609/0004', '2026-09-17', '02:27:00', 'expense', NULL, 1279, 1184, 150000.00, 'PEMBAYARAN BIAYA LISTRIK', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:29:02', '2026-09-16 19:29:02'),
(39, 12, 'TRX/202609/0005', '2026-09-17', '02:31:00', 'expense', NULL, 1198, 1184, 3500000.00, 'beras dan minyak goreng 1 karung 100kg dan  20liter', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:32:54', '2026-09-16 19:32:54'),
(40, 12, 'TRX/202609/0006', '2026-09-17', '02:33:00', 'journal', NULL, NULL, NULL, 1250000.00, 'penjualan beras 20kg dan minyak 4 liter', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:36:16', '2026-09-16 19:36:16'),
(41, 12, 'TRX/202609/0007', '2026-09-17', '02:51:00', 'expense', NULL, 1198, 1225, 2300000.00, 'Beli beras lagi 1 karung 10 liter minyak hutang dulu', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:56:41', '2026-09-16 19:56:41'),
(42, 12, 'TRX/202609/0008', '2026-09-17', '02:57:00', 'journal', NULL, NULL, NULL, 500000.00, 'Pelanggan tetap mengambil sembako total senilai Rp300.000 tapi janjinya dibayar minggu depan. Diketahui modal (HPP) barang tersebut adalah Rp200.000.', NULL, NULL, NULL, NULL, 9, '2026-09-16 19:59:30', '2026-09-16 19:59:30'),
(43, 12, 'TRX/202609/0009', '2026-09-17', '03:05:00', 'expense', NULL, 1225, 1184, 2000000.00, 'Toko membayar hutang pembelian minyak goreng tempo hari sebesar Rp2.000.000 menggunakan uang tunai dari kas.', NULL, NULL, NULL, NULL, 9, '2026-09-16 20:06:52', '2026-09-16 20:06:52'),
(44, 12, 'TRX/202609/0010', '2026-09-17', '03:07:00', 'expense', NULL, 1225, 1184, 300000.00, 'pelunasan vendor A', NULL, NULL, NULL, NULL, 9, '2026-09-16 20:08:19', '2026-09-16 20:08:19'),
(46, 12, 'TRX/202609/0011', '2026-09-17', '03:17:00', 'income', NULL, 1184, 1196, 100000.00, 'pelunasan bon pelanggan A', NULL, NULL, NULL, NULL, 9, '2026-09-16 20:18:09', '2026-09-16 20:18:09'),
(47, 12, 'TRX/202609/0012', '2026-09-17', '03:27:00', 'income', NULL, 1184, 1196, 200000.00, 'bayar lunas utang pelanggan', NULL, NULL, NULL, NULL, 9, '2026-09-16 20:27:40', '2026-09-16 20:27:40'),
(48, 12, 'TRX/202609/0013', '2026-09-17', '03:27:00', 'journal', NULL, NULL, NULL, 500000.00, 'JOKO HUTANG LAGI BON KURANG 100 RIBU', NULL, NULL, NULL, NULL, 9, '2026-09-16 20:35:47', '2026-09-16 20:35:47'),
(50, 12, 'TRX/202609/0014', '2026-09-17', '06:13:18', 'expense', NULL, 1279, 1184, 75000.00, 'Beli token listrik toko via API', NULL, NULL, NULL, NULL, NULL, '2026-09-16 23:13:18', '2026-09-16 23:13:18'),
(52, 13, 'TRX/202609/0001', '2026-09-17', '06:36:00', 'income', NULL, 1305, 1366, 5000000.00, 'Pinjam ke bu prapti 5 juta', NULL, NULL, NULL, NULL, 10, '2026-09-16 23:38:52', '2026-09-16 23:38:52'),
(53, 13, 'TRX/202609/0002', '2026-09-17', '06:39:00', 'expense', NULL, 1410, 1305, 100000.00, 'kertas a4 1 rim', NULL, NULL, NULL, NULL, 10, '2026-09-16 23:40:12', '2026-09-16 23:40:12'),
(54, 13, 'TRX/202609/0003', '2026-09-17', '06:40:00', 'expense', NULL, 1400, 1305, 1003500.00, 'bayar listrik token', NULL, NULL, NULL, NULL, 10, '2026-09-16 23:43:01', '2026-09-16 23:43:01'),
(55, 13, 'TRX/202610/0001', '2026-10-01', '07:11:58', 'expense', NULL, 1333, 1305, 10000000.00, 'Perolehan Aset Tetap: Motor beat (kendaraan)', NULL, NULL, NULL, NULL, 10, '2026-09-17 00:11:58', '2026-09-17 00:11:58'),
(56, 13, 'TRX/202609/0004', '2026-09-17', '07:29:00', 'expense', NULL, 1413, 1305, 50000.00, 'JALAN JALAN KE DASTAN', 3, NULL, NULL, NULL, 10, '2026-09-17 00:30:10', '2026-09-17 00:30:10'),
(57, 13, 'TRX/202609/0005', '2026-09-17', '07:30:00', 'expense', NULL, 1413, 1305, 100000.00, 'JALAN KE TJL', 4, NULL, NULL, NULL, 10, '2026-09-17 00:31:04', '2026-09-17 00:31:04'),
(58, 1, 'TRX/202609/0001', '2026-09-18', '06:58:00', 'income', NULL, 4, 50, 1500000.00, 'pendapatan DP DARI kandidat', NULL, 1, 1, NULL, NULL, '2026-09-17 23:59:57', '2026-09-17 23:59:57'),
(59, 1, 'TRX/202609/0002', '2026-09-18', '09:41:00', 'expense', NULL, 1, 50, 2000000.00, 'PENDAPATAN DTG', NULL, 2, NULL, NULL, NULL, '2026-09-18 02:41:52', '2026-09-18 02:41:52'),
(60, 12, 'TRX/202609/0015', '2026-09-01', '05:57:22', 'expense', NULL, 1212, 1184, 21000000.00, 'Perolehan Aset Tetap: SEPEDA MOTOR BEAT 2026 (beat2026)', NULL, NULL, NULL, NULL, 9, '2026-09-20 22:57:22', '2026-09-20 22:57:22'),
(61, 12, 'TRX/202609/0016', '2026-09-30', '23:59:59', 'expense', NULL, 1295, 1219, 437500.00, 'Penyusutan Aset Bulanan (2026-09): SEPEDA MOTOR BEAT 2026 [beat2026]', NULL, NULL, NULL, NULL, 9, '2026-09-20 23:00:28', '2026-09-20 23:00:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `default_company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_superadmin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `avatar`, `address`, `email_verified_at`, `password`, `google_id`, `default_company_id`, `is_superadmin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Priojaval (Admin)', 'admin@dapurgemoy.com', '+6282220073300', NULL, 'Bekasi, Jawa Barat', NULL, '$2y$12$uUeIFtpaKwqllnkhAmcg3OTbmRkgzmY5GXQ20L9ZD6DerbfWjZqVy', NULL, 9, 0, 'TGnaGSx7VewETN0szWFfJ2iSYDzu0sYsLbTzfy6iqV6yEZHEoiiRJuKuUa6z', '2026-09-08 20:00:47', '2026-09-14 21:26:03'),
(2, 'Siti Fatimah (Akuntan)', 'akuntan@dapurgemoy.com', '+6281234567891', NULL, 'Jakarta Timur', NULL, '$2y$12$dXxJyswcg6TQxJdRecRYsOIw1gxXVhqk7k677XAH2LaR38QM8jkoC', NULL, 1, 0, NULL, '2026-09-08 20:00:47', '2026-09-08 20:00:47'),
(3, 'Budi Santoso (Kasir)', 'kasir@dapurgemoy.com', '+6281234567892', NULL, 'Bekasi Selatan', NULL, '$2y$12$JyGMU.k2ohKmFOo8DS8KoenOsnKmViX1xEkvPnkA.1Dc/68ivg6.W', NULL, 1, 0, NULL, '2026-09-08 20:00:47', '2026-09-08 20:00:47'),
(4, 'Super Administrator (SaaS Master)', 'superadmin@dapurgemoy.com', NULL, NULL, NULL, NULL, '$2y$12$DmcxanAe6pxw/FFAmputEuiAJkI153iD.eUkbjz2NLucQ.Bp19Lzm', NULL, 1, 1, NULL, '2026-09-09 01:43:43', '2026-09-27 20:28:44'),
(5, 'Rizal putra', 'admin@raspro.com', '085714680135', NULL, NULL, NULL, '$2y$12$NlP2IlBkHBuwRIy1sXtpUundQZ1V6WEU/6Mp2ekkge6EFyv09fQvu', NULL, 9, 0, NULL, '2026-09-13 20:10:14', '2026-09-14 02:00:24'),
(6, 'supri yanto', 'kanopi@gmail.com', '082220073300', NULL, NULL, NULL, '$2y$12$HJ/PJiv5uBTOiiyvqROtC.wI2ejg6Eb938Yb8ylFfBonBsB8TpslO', NULL, 11, 0, NULL, '2026-09-14 22:37:44', '2026-09-14 22:37:45'),
(7, 'Budi Pratama (Staff)', 'staff@dapurgemoy.com', NULL, NULL, NULL, NULL, '$2y$12$SEDAwCLah2SIkOZR7TQdWuvRrEtU4LlHa23TiqsTHM0e2yaAkucqG', NULL, 1, 0, NULL, '2026-09-14 23:35:16', '2026-09-14 23:35:16'),
(8, 'Hendro Santoso (Auditor)', 'auditor@dapurgemoy.com', NULL, NULL, NULL, NULL, '$2y$12$QgvTMHYsD7kPPMCEe52lqeYe5rp8OzrfEHN6LuTzrL.6ZPD7uV24a', NULL, 1, 0, NULL, '2026-09-15 00:32:45', '2026-09-15 00:32:45'),
(9, 'TAJI', 'taji@gmail.com', '085714680135', NULL, NULL, NULL, '$2y$12$sL8b6MPClVsEtGN73HopPuUT21npkgC71C3Q1YWP1TWiRI2eZW4wq', NULL, 12, 0, NULL, '2026-09-15 01:46:35', '2026-09-15 01:46:35'),
(10, 'EKA', 'priojava4@gmail.com', '082220073301', NULL, NULL, NULL, '$2y$12$A0d5D73Ghet/fUTZgUHhceHMk0bJL5z7o4/bDphvl1/SrawyEausa', NULL, 13, 0, NULL, '2026-09-16 23:27:45', '2026-09-16 23:27:45'),
(11, 'Priojava', 'priojava1@gmail.com', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIB8ur_uL25sTlxXFq2AbkxAHFSkVxYF2VSYbBL7mijnXzuYqE=s96-c', NULL, NULL, '$2y$12$0rEnZJeEKC.4.fwNX2eFUuxAIqHRXiNHZJ8QAu.TF.bgKzJiHhnCG', '117636900708731928539', 14, 0, 'V0HaueskVSh9w5dfFZpJ6kP9Ei8w3vTgYd6DZUNouEiE1UOEiNnaaFrNg8JM', '2026-09-29 21:14:40', '2026-09-29 21:14:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_company_id_code_unique` (`company_id`,`code`);

--
-- Indexes for table `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `assets_company_id_code_unique` (`company_id`,`code`),
  ADD KEY `assets_asset_account_id_foreign` (`asset_account_id`),
  ADD KEY `assets_tax_account_id_foreign` (`tax_account_id`),
  ADD KEY `assets_credited_account_id_foreign` (`credited_account_id`),
  ADD KEY `assets_expense_account_id_foreign` (`expense_account_id`),
  ADD KEY `assets_accumulated_depreciation_account_id_foreign` (`accumulated_depreciation_account_id`),
  ADD KEY `assets_created_by_foreign` (`created_by`),
  ADD KEY `assets_asset_type_id_foreign` (`asset_type_id`);

--
-- Indexes for table `asset_depreciation_logs`
--
ALTER TABLE `asset_depreciation_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asset_depr_unique_company_asset_period` (`company_id`,`asset_id`,`period`),
  ADD KEY `asset_depreciation_logs_asset_id_foreign` (`asset_id`),
  ADD KEY `asset_depreciation_logs_journal_entry_id_foreign` (`journal_entry_id`),
  ADD KEY `asset_depreciation_logs_created_by_foreign` (`created_by`);

--
-- Indexes for table `asset_types`
--
ALTER TABLE `asset_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_types_company_id_foreign` (`company_id`),
  ADD KEY `asset_types_asset_account_id_foreign` (`asset_account_id`),
  ADD KEY `asset_types_expense_account_id_foreign` (`expense_account_id`),
  ADD KEY `asset_types_accumulated_account_id_foreign` (`accumulated_account_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `closing_periods`
--
ALTER TABLE `closing_periods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `closing_periods_company_id_foreign` (`company_id`),
  ADD KEY `closing_periods_tax_expense_account_id_foreign` (`tax_expense_account_id`),
  ADD KEY `closing_periods_tax_payable_account_id_foreign` (`tax_payable_account_id`),
  ADD KEY `closing_periods_retained_earnings_account_id_foreign` (`retained_earnings_account_id`),
  ADD KEY `closing_periods_journal_entry_id_foreign` (`journal_entry_id`),
  ADD KEY `closing_periods_created_by_foreign` (`created_by`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_settings_company_id_foreign` (`company_id`);

--
-- Indexes for table `company_user`
--
ALTER TABLE `company_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_user_company_id_foreign` (`company_id`),
  ADD KEY `company_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_company_id_foreign` (`company_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departments_company_id_is_active_index` (`company_id`,`is_active`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `journal_entries_company_id_entry_number_unique` (`company_id`,`entry_number`),
  ADD KEY `journal_entries_transaction_id_foreign` (`transaction_id`),
  ADD KEY `journal_entries_created_by_foreign` (`created_by`);

--
-- Indexes for table `journal_items`
--
ALTER TABLE `journal_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `journal_items_journal_entry_id_foreign` (`journal_entry_id`),
  ADD KEY `journal_items_account_id_foreign` (`account_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_methods_company_id_foreign` (`company_id`),
  ADD KEY `payment_methods_account_id_foreign` (`account_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_department_id_foreign` (`department_id`),
  ADD KEY `projects_company_id_department_id_status_index` (`company_id`,`department_id`,`status`);

--
-- Indexes for table `saas_payment_settings`
--
ALTER TABLE `saas_payment_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `saas_plans`
--
ALTER TABLE `saas_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `saas_plans_code_unique` (`code`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `subscription_invoices`
--
ALTER TABLE `subscription_invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscription_invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `subscription_invoices_company_id_foreign` (`company_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tags_company_id_foreign` (`company_id`);

--
-- Indexes for table `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `taxes_company_id_foreign` (`company_id`),
  ADD KEY `taxes_account_id_foreign` (`account_id`),
  ADD KEY `taxes_sales_account_id_foreign` (`sales_account_id`),
  ADD KEY `taxes_purchase_account_id_foreign` (`purchase_account_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_company_id_transaction_number_unique` (`company_id`,`transaction_number`),
  ADD KEY `transactions_contact_id_foreign` (`contact_id`),
  ADD KEY `transactions_debit_account_id_foreign` (`debit_account_id`),
  ADD KEY `transactions_credit_account_id_foreign` (`credit_account_id`),
  ADD KEY `transactions_tag_id_foreign` (`tag_id`),
  ADD KEY `transactions_tax_id_foreign` (`tax_id`),
  ADD KEY `transactions_created_by_foreign` (`created_by`),
  ADD KEY `transactions_department_id_foreign` (`department_id`),
  ADD KEY `transactions_project_id_foreign` (`project_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1545;

--
-- AUTO_INCREMENT for table `assets`
--
ALTER TABLE `assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `asset_depreciation_logs`
--
ALTER TABLE `asset_depreciation_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `asset_types`
--
ALTER TABLE `asset_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `closing_periods`
--
ALTER TABLE `closing_periods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `company_settings`
--
ALTER TABLE `company_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `company_user`
--
ALTER TABLE `company_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `journal_entries`
--
ALTER TABLE `journal_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `journal_items`
--
ALTER TABLE `journal_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `saas_payment_settings`
--
ALTER TABLE `saas_payment_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `saas_plans`
--
ALTER TABLE `saas_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subscription_invoices`
--
ALTER TABLE `subscription_invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assets`
--
ALTER TABLE `assets`
  ADD CONSTRAINT `assets_accumulated_depreciation_account_id_foreign` FOREIGN KEY (`accumulated_depreciation_account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `assets_asset_account_id_foreign` FOREIGN KEY (`asset_account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `assets_asset_type_id_foreign` FOREIGN KEY (`asset_type_id`) REFERENCES `asset_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `assets_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assets_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `assets_credited_account_id_foreign` FOREIGN KEY (`credited_account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `assets_expense_account_id_foreign` FOREIGN KEY (`expense_account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `assets_tax_account_id_foreign` FOREIGN KEY (`tax_account_id`) REFERENCES `accounts` (`id`);

--
-- Constraints for table `asset_depreciation_logs`
--
ALTER TABLE `asset_depreciation_logs`
  ADD CONSTRAINT `asset_depreciation_logs_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_depreciation_logs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_depreciation_logs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `asset_depreciation_logs_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `asset_types`
--
ALTER TABLE `asset_types`
  ADD CONSTRAINT `asset_types_accumulated_account_id_foreign` FOREIGN KEY (`accumulated_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `asset_types_asset_account_id_foreign` FOREIGN KEY (`asset_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `asset_types_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_types_expense_account_id_foreign` FOREIGN KEY (`expense_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `closing_periods`
--
ALTER TABLE `closing_periods`
  ADD CONSTRAINT `closing_periods_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `closing_periods_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `closing_periods_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `closing_periods_retained_earnings_account_id_foreign` FOREIGN KEY (`retained_earnings_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `closing_periods_tax_expense_account_id_foreign` FOREIGN KEY (`tax_expense_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `closing_periods_tax_payable_account_id_foreign` FOREIGN KEY (`tax_payable_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD CONSTRAINT `company_settings_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `company_user`
--
ALTER TABLE `company_user`
  ADD CONSTRAINT `company_user_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `company_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD CONSTRAINT `journal_entries_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `journal_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `journal_entries_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `journal_items`
--
ALTER TABLE `journal_items`
  ADD CONSTRAINT `journal_items_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `journal_items_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD CONSTRAINT `payment_methods_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payment_methods_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `projects_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `subscription_invoices`
--
ALTER TABLE `subscription_invoices`
  ADD CONSTRAINT `subscription_invoices_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tags`
--
ALTER TABLE `tags`
  ADD CONSTRAINT `tags_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `taxes`
--
ALTER TABLE `taxes`
  ADD CONSTRAINT `taxes_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `taxes_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `taxes_purchase_account_id_foreign` FOREIGN KEY (`purchase_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `taxes_sales_account_id_foreign` FOREIGN KEY (`sales_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_credit_account_id_foreign` FOREIGN KEY (`credit_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_debit_account_id_foreign` FOREIGN KEY (`debit_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `taxes` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
