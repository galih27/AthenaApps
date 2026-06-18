-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2026 at 04:41 PM
-- Server version: 9.7.0
-- PHP Version: 8.2.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `athena_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `service_calls`
--

CREATE TABLE `service_calls` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `nomor_pendaftaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_service` date DEFAULT NULL,
  `nomor_antrian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_service_call` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_layanan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_garansi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referensi_pembebasan_biaya` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_in` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_confirm_stok` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_demand` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_service_call` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_pending` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_cancel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_stnk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biaya_komponen` decimal(15,2) NOT NULL DEFAULT '0.00',
  `biaya_jasa` decimal(15,2) NOT NULL DEFAULT '0.00',
  `biaya_lain_ppn` decimal(15,2) NOT NULL DEFAULT '0.00',
  `biaya_lain_non_ppn` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_biaya_servis` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_diskon` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_biaya_setelah_diskon` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_biaya_servis_ppn` decimal(15,2) NOT NULL DEFAULT '0.00',
  `mata_uang` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `jaminan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `sisa_yang_harus_dibayar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referensi_jaminan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_seri` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_polisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_customer_penagihan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_customer_penagihan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_ktp` text COLLATE utf8mb4_unicode_ci,
  `kelurahan_desa_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provinsi_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_npwp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_npwp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_npwp` text COLLATE utf8mb4_unicode_ci,
  `kota_npwp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_toko_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_pemilik` text COLLATE utf8mb4_unicode_ci,
  `kelurahan_desa_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provinsi_pemilik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelengkapan_produk` text COLLATE utf8mb4_unicode_ci,
  `deskripsi_keluhan` text COLLATE utf8mb4_unicode_ci,
  `kondisi_fisik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `nomor_invoice` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_invoice` date DEFAULT NULL,
  `status_pengerjaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik_teknisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_teknisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `produk_pengganti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_seri_pengganti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` datetime DEFAULT NULL,
  `diubah_oleh` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diubah_pada` datetime DEFAULT NULL,
  `tanggal_serah_terima` datetime DEFAULT NULL,
  `alasan_diskon` text COLLATE utf8mb4_unicode_ci,
  `total_persentase_diskon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_persetujuan_diskon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_ke_hit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `usia_lso` int DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `photos` json DEFAULT NULL,
  `template_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `service_calls`
--
ALTER TABLE `service_calls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_calls_nomor_service_call_index` (`nomor_service_call`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `service_calls`
--
ALTER TABLE `service_calls`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
