-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 05:03 PM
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
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `id_hotel` int(11) NOT NULL,
  `nama_hotel` varchar(250) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(100) NOT NULL,
  `bintang` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`id_hotel`, `nama_hotel`, `alamat`, `kota`, `bintang`, `deskripsi`, `harga`) VALUES
(1, 'Grand Hyatt Jakarta', 'Jl. M.H. Thamrin Kav. 28-30', 'Jakarta', 5, 'Hotel mewah di pusat kota dengan pemandangan Bundaran HI.', 500000.00),
(2, 'The Trans Luxury Hotel', 'Jl. Gatot Subroto No. 289', 'Bandung', 5, 'Hotel terintegrasi dengan Trans Studio Bandung dan mall.', 650000.00),
(3, 'Ayana Midplaza Jakarta', 'Jl. Jenderal Sudirman Kav. 10-11', 'Jakarta', 5, 'Hotel bisnis dan liburan dengan fasilitas premium.', 875000.00),
(4, 'Harris Hotel & Conventions', 'Jl. Raya Kuta No. 10', 'Denpasar', 4, 'Hotel keluarga yang nyaman dekat pusat perbelanjaan.', 400000.00),
(5, 'Artotel Yogyakarta', 'Jl. Kaliurang Km. 5.6 No. 14', 'Yogyakarta', 3, 'Hotel butik dengan desain artistik dan modern.', 1150000.00),
(6, 'Novotel Surabaya', 'Jl. Ngagel No. 173-175', 'Surabaya', 4, 'Hotel dengan lokasi strategis untuk bisnis di Surabaya.', 1350000.00),
(7, 'Four Points by Sheraton', 'Jl. Raya Seminyak', 'Denpasar', 4, 'Akses mudah ke pantai dan pusat Seminyak.', 799000.00),
(8, 'Hotel Santika Premiere Bintaro', 'Jl. Bintaro Raya Utama Sektor 7', 'Tangerang Selatan', 4, 'Pilihan populer untuk akomodasi di area Bintaro.', 550000.00),
(9, 'Aston Bogor Hotel & Resort', 'Jl. Dreded Pahlawan', 'Bogor', 4, 'Resort dengan suasana sejuk dan fasilitas kolam renang besar.', 1600000.00),
(10, 'Mandarin Oriental, Jakarta', 'Jl. M.H. Thamrin', 'Jakarta', 5, 'Pelayanan kelas dunia dan kuliner mewah.', 2250000.00),
(11, 'The Plaza Hotel Jakarta', 'Jl. Jenderal Sudirman Kav. 1-2', 'Jakarta', 5, 'Hotel ikonik dengan layanan kelas dunia di jantung kawasan bisnis.', 525000.00),
(12, 'Ritz-Carlton Jakarta, Mega Kuningan', 'Jl. DR. Ide Anak Agung Gde Agung No.E.4.3 No.1', 'Jakarta', 5, 'Kemewahan dan ketenangan di kawasan Kuningan, dekat pusat perbelanjaan.', 425000.00),
(13, 'Fairmont Jakarta', 'Jl. Asia Afrika No.8', 'Jakarta', 5, 'Pemandangan kota yang menakjubkan dan akses langsung ke pusat perbelanjaan.', 1190000.00),
(14, 'Pullman Jakarta Central Park', 'Jl. Letjen S. Parman Kav. 28', 'Jakarta', 4, 'Desain modern, cocok untuk bisnis dan liburan, terhubung dengan mal.', 675000.00),
(15, 'Novotel Jakarta Mangga Dua Square', 'Jl. Gunung Sahari Raya No.1', 'Jakarta', 4, 'Pilihan yang solid dengan akses mudah ke area hiburan dan perdagangan.', 825000.00),
(16, 'Hotel Mulia Senayan, Jakarta', 'Jl. Asia Afrika Senayan', 'Jakarta', 5, 'Hotel mewah dengan berbagai restoran gourmet dan fasilitas olahraga lengkap.', 1990000.00),
(17, 'Aryaduta Menteng', 'Jl. Prajurit KKO Usman Dan Harun No.44-48', 'Jakarta', 4, 'Pelayanan terbaik dengan nuansa klasik dan kolam renang besar.', 750000.00),
(18, 'Swiss-Belhotel Airport Jakarta', 'Jl. Husein Sastranegara No.9', 'Jakarta', 3, 'Hotel nyaman dekat bandara, cocok untuk transit atau penerbangan pagi.', 380000.00),
(19, 'The Alana Hotel & Conference Center Sentul', 'Jl. Ir. H. Juanda No. 76', 'Bogor', 4, 'Hotel konferensi modern di area Sentul, udara segar dan pemandangan pegunungan.', 980000.00),
(20, 'Aston Bogor Hotel & Resort', 'Jl. Dreded Pahlawan No. 123', 'Bogor', 4, 'Resor keluarga dengan fasilitas rekreasi air dan taman bermain.', 2700000.00),
(21, 'Padma Hotel Bandung', 'Jl. Ranca Bentang 59-61 Ciumbuleuit', 'Bandung', 5, 'Resor bintang lima di perbukitan Bandung dengan pemandangan indah.', 580000.00),
(22, 'GH Universal Hotel Bandung', 'Jl. Setiabudhi No. 376', 'Bandung', 4, 'Hotel bertema kastil Eropa, unik dan populer untuk spot foto.', 710000.00),
(23, 'HARRIS Hotel & Conventions Festival Citylink', 'Jl. Peta No. 241', 'Bandung', 4, 'Hotel cerah dan modern, terhubung langsung dengan mall Festival Citylink.', 1400000.00),
(24, 'Grand Royal Panghegar', 'Jl. Merdeka No. 2', 'Bandung', 3, 'Hotel bersejarah di pusat kota Bandung, dekat alun-alun.', 850000.00),
(25, 'Crowne Plaza Bandung', 'Jl. Lembong No.19', 'Bandung', 5, 'Kemewahan di tengah kota, dekat Braga dan kawasan wisata belanja.', 450000.00),
(26, 'The Trans Luxury Hotel Bandung', 'Jl. Gatot Subroto No. 289', 'Bandung', 5, 'Hotel paling mewah di Bandung, terhubung dengan Trans Studio Mall dan Theme Park.', 750000.00),
(27, 'InterContinental Bandung Dago Pakar', 'Jl. Resor Dago Pakar Raya 2B', 'Bandung', 5, 'Pemandangan spektakuler dari ketinggian Dago, pelayanan prima.', 900000.00),
(28, 'Best Western Premier La Grande', 'Jl. Merdeka No.25-29', 'Bandung', 4, 'Lokasi strategis di pusat keramaian, modern dan nyaman.', 620000.00),
(29, 'Hotel Santika Premiere Bintaro', 'Jl. Prof. Dr. Satrio No. C-4', 'Tangerang', 4, 'Pilihan populer di area Bintaro dengan fasilitas rapat lengkap.', 580000.00),
(30, 'Atria Hotel Gading Serpong', 'Jl. Boulevard Raya Gading Serpong', 'Tangerang', 4, 'Hotel bisnis di pusat Gading Serpong, dekat pusat kuliner.', 650000.00);

-- --------------------------------------------------------

--
-- Table structure for table `ketersediaan`
--

CREATE TABLE `ketersediaan` (
  `id_ketersediaan` bigint(20) NOT NULL,
  `id_tipe_kamar` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jumlah_tersedia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ketersediaan`
--

INSERT INTO `ketersediaan` (`id_ketersediaan`, `id_tipe_kamar`, `tanggal`, `jumlah_tersedia`) VALUES
(21, 101, '2025-11-10', 5),
(22, 101, '2025-11-11', 5),
(23, 101, '2025-11-12', 4),
(24, 101, '2025-11-13', 5),
(25, 101, '2025-11-14', 5),
(26, 201, '2025-11-10', 10),
(27, 201, '2025-11-11', 9),
(28, 201, '2025-11-12', 8),
(29, 201, '2025-11-13', 10),
(30, 201, '2025-11-14', 10),
(31, 501, '2025-11-10', 12),
(32, 501, '2025-11-11', 12),
(33, 501, '2025-11-12', 11),
(34, 501, '2025-11-13', 12),
(35, 501, '2025-11-14', 12),
(36, 1001, '2025-11-10', 3),
(37, 1001, '2025-11-11', 3),
(38, 1001, '2025-11-12', 2),
(39, 1001, '2025-11-13', 3),
(40, 1001, '2025-11-14', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pemesanan` bigint(20) DEFAULT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `status_pembayaran` enum('Berhasil','Gagal','Pending') NOT NULL,
  `tanggal_pembayaran` datetime NOT NULL,
  `kode_transaksi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pemesanan`, `metode_pembayaran`, `jumlah_bayar`, `status_pembayaran`, `tanggal_pembayaran`, `kode_transaksi`) VALUES
(1, 202310001, 'Kartu Kredit', 5000000.00, 'Berhasil', '2025-11-09 23:29:33', 'CC-78901234'),
(2, 202310002, 'E-Wallet (Gopay)', 3600000.00, 'Berhasil', '2025-11-09 23:34:33', 'EW-98765432'),
(3, 202310003, 'Virtual Account', 5200000.00, 'Berhasil', '2025-11-09 23:49:33', 'VA-12345678'),
(4, 202310004, 'E-Wallet (Dana)', 550000.00, 'Berhasil', '2025-11-09 23:24:33', 'EW-34567890'),
(5, 202310005, 'Kartu Kredit', 1900000.00, 'Berhasil', '2025-11-09 23:39:33', 'CC-56789012'),
(6, 202310007, 'Cash', 4400000.00, 'Berhasil', '2025-11-10 01:19:33', 'CASH-90123456'),
(7, 202310008, 'Virtual Account', 2250000.00, 'Berhasil', '2025-11-10 00:04:33', 'VA-78901234'),
(8, 202310009, 'Kartu Kredit', 850000.00, 'Berhasil', '2025-11-10 00:19:33', 'CC-34567890'),
(9, 202310010, 'Virtual Account', 3200000.00, 'Gagal', '2025-11-10 00:19:33', 'VA-00000000'),
(10, 202310006, 'Virtual Account', 7000000.00, 'Pending', '2025-11-09 23:19:43', 'VA-88888888');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` bigint(20) NOT NULL,
  `id_tamu` int(11) DEFAULT NULL,
  `id_tipe_kamar` int(11) DEFAULT NULL,
  `tanggal_check_in` date NOT NULL,
  `tanggal_check_out` date NOT NULL,
  `jumlah_kamar` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status_pemesanan` enum('Menunggu Pembayaran','Terbayar','Selesai','Batal') NOT NULL,
  `tanggal_pemesanan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `id_tamu`, `id_tipe_kamar`, `tanggal_check_in`, `tanggal_check_out`, `jumlah_kamar`, `total_harga`, `status_pemesanan`, `tanggal_pemesanan`) VALUES
(202310001, 2, 101, '2025-11-11', '2025-11-13', 1, 5000000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310002, 3, 201, '2025-11-10', '2025-11-11', 2, 3600000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310003, 4, 701, '2025-11-19', '2025-11-23', 1, 5200000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310004, 5, 501, '2025-11-14', '2025-11-15', 1, 550000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310005, 6, 801, '2025-11-12', '2025-11-14', 1, 1900000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310006, 7, 102, '2025-11-29', '2025-11-30', 1, 7000000.00, 'Menunggu Pembayaran', '2025-11-09 23:05:45'),
(202310007, 8, 301, '2025-11-16', '2025-11-18', 1, 4400000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310008, 9, 401, '2025-11-10', '2025-11-13', 1, 2250000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310009, 10, 601, '2025-11-24', '2025-11-25', 1, 850000.00, 'Terbayar', '2025-11-09 23:05:45'),
(202310010, 2, 1001, '2025-11-11', '2025-11-12', 1, 3200000.00, 'Batal', '2025-11-09 23:05:45');

-- --------------------------------------------------------

--
-- Table structure for table `tamu`
--

CREATE TABLE `tamu` (
  `id_tamu` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(250) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `role` enum('admin','tamu') NOT NULL,
  `dibuat_pada` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tamu`
--

INSERT INTO `tamu` (`id_tamu`, `nama`, `email`, `password`, `no_telepon`, `role`, `dibuat_pada`) VALUES
(1, 'Rizky Ramadhan', 'ikyy@hotelapp.com', 'password123', '081234567003', 'admin', '2025-10-24'),
(2, 'Budi Santoso', 'budi.s@mail.com', 'password123', '081234567002', 'tamu', '2025-10-24'),
(3, 'Citra Dewi', 'citra.d@mail.com', 'password123', '081234567003', 'tamu', '2025-10-24'),
(4, 'Dian Permata', 'dian.p@mail.com', 'password123', '081234567004', 'tamu', '2025-10-24'),
(5, 'Eko Prasetyo', 'eko.p@mail.com', 'password123', '081234567005', 'tamu', '2025-10-24'),
(6, 'Fani Aulia', 'fani.a@mail.com', 'password123', '081234567006', 'tamu', '2025-10-24'),
(7, 'Gatot Subroto', 'gatot.s@mail.com', 'password123', '081234567007', 'tamu', '2025-10-24'),
(8, 'Hera Lestari', 'hera.l@mail.com', 'password123', '081234567008', 'tamu', '2025-10-24'),
(9, 'Irfan Hakim', 'irfan.h@mail.com', 'password123', '081234567009', 'tamu', '2025-10-24'),
(10, 'Joko Susilo', 'joko.s@mail.com', 'password123', '081234567010', 'tamu', '2025-10-24');

-- --------------------------------------------------------

--
-- Table structure for table `tipe_kamar`
--

CREATE TABLE `tipe_kamar` (
  `id_tipe_kamar` int(11) NOT NULL,
  `id_hotel` int(11) DEFAULT NULL,
  `nama_tipe` varchar(100) NOT NULL,
  `harga_per_malam` decimal(10,2) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tipe_kamar`
--

INSERT INTO `tipe_kamar` (`id_tipe_kamar`, `id_hotel`, `nama_tipe`, `harga_per_malam`, `kapasitas`, `deskripsi`) VALUES
(101, 1, 'Deluxe King', 2500000.00, 2, 'Kamar luas dengan kasur King size, pemandangan kota.'),
(102, 1, 'Grand Suite', 7000000.00, 4, 'Suite mewah dengan ruang tamu terpisah dan balkon.'),
(201, 2, 'Premier Room', 1800000.00, 2, 'Kamar nyaman dengan akses langsung ke Trans Studio.'),
(202, 2, 'Family Suite', 3500000.00, 5, 'Kamar besar cocok untuk keluarga dengan 2 kamar tidur.'),
(301, 3, 'Executive Twin', 2200000.00, 2, 'Kamar dengan dua kasur single, cocok untuk rekan kerja.'),
(401, 4, 'Standard Room', 750000.00, 2, 'Kamar dasar yang bersih dan efisien.'),
(501, 5, 'Studio 33', 550000.00, 2, 'Kamar dengan desain seni unik khas Artotel.'),
(601, 6, 'Superior Room', 850000.00, 2, 'Kamar standar Novotel, tenang dan berfasilitas lengkap.'),
(701, 7, 'Junior Suite', 1300000.00, 3, 'Kamar dengan sofa bed tambahan, dekat pantai Seminyak.'),
(801, 8, 'Deluxe Room', 950000.00, 2, 'Kamar nyaman di area Bintaro.'),
(1001, 10, 'Mandarin Room', 3200000.00, 2, 'Kamar premium dengan sentuhan desain elegan.'),
(1002, 1, 'Standard Room A', 1500000.00, 2, 'Kamar standar dengan pemandangan kota.'),
(1003, 1, 'Superior Room B', 2000000.00, 2, 'Kamar superior dengan kasur queen size.'),
(1004, 2, 'Deluxe Room A', 2200000.00, 2, 'Kamar deluxe dengan fasilitas modern.'),
(1005, 2, 'Premier Suite B', 4000000.00, 3, 'Suite premier dengan ruang tamu kecil.'),
(1006, 3, 'Executive Room C', 2500000.00, 2, 'Kamar eksekutif, akses ke lounge.'),
(1007, 3, 'Junior Suite D', 3500000.00, 3, 'Junior Suite dengan pemandangan.'),
(1008, 4, 'Standard Twin E', 600000.00, 2, 'Kamar standar dengan dua kasur single.'),
(1009, 4, 'Family Room F', 1200000.00, 4, 'Kamar keluarga dengan kapasitas besar.'),
(1010, 5, 'Art Deluxe G', 800000.00, 2, 'Kamar deluxe bertema seni.'),
(1011, 5, 'Art Suite H', 1500000.00, 3, 'Suite Artotel dengan desain unik.'),
(1012, 6, 'Business King I', 1000000.00, 2, 'Kamar untuk bisnis dengan meja kerja.'),
(1013, 6, 'Executive Suite J', 2000000.00, 4, 'Suite eksekutif Novotel.'),
(1014, 7, 'Premier King K', 1100000.00, 2, 'Kamar premier dengan kasur King.'),
(1015, 7, 'Ocean View Suite L', 2500000.00, 3, 'Suite dengan pemandangan laut.'),
(1016, 8, 'Standard Bintaro M', 700000.00, 2, 'Kamar standar Santika Bintaro.'),
(1017, 8, 'Deluxe Bintaro N', 1050000.00, 2, 'Kamar deluxe Santika Bintaro.'),
(1018, 9, 'Mountain View O', 1500000.00, 2, 'Kamar dengan pemandangan gunung.'),
(1019, 9, 'Resort Suite P', 3000000.00, 4, 'Suite di area resort Aston Bogor.'),
(1020, 10, 'Mandarin Deluxe Q', 4000000.00, 2, 'Deluxe room di Mandarin Oriental.'),
(1021, 10, 'Oriental Suite R', 8000000.00, 4, 'Suite termewah Mandarin Oriental.'),
(1022, 11, 'Plaza Standard S', 3500000.00, 2, 'Kamar standar The Plaza Hotel.'),
(1023, 11, 'Chairman Suite T', 10000000.00, 4, 'Suite mewah dengan layanan butler.'),
(1024, 12, 'Ritz Deluxe U', 4500000.00, 2, 'Kamar Deluxe Ritz-Carlton.'),
(1025, 12, 'Executive Grand V', 6500000.00, 3, 'Kamar Executive Grand dengan pemandangan.'),
(1026, 13, 'Fairmont Gold W', 5000000.00, 2, 'Kamar Fairmont Gold, akses lounge.'),
(1027, 13, 'Sky Suite X', 9000000.00, 4, 'Suite tertinggi dengan pemandangan spektakuler.'),
(1028, 14, 'Pullman Room Y', 1200000.00, 2, 'Kamar Pullman modern.'),
(1029, 14, 'Central Park Suite Z', 2800000.00, 3, 'Suite dengan akses ke Central Park Mall.'),
(1030, 15, 'Mangga Dua Deluxe AA', 1100000.00, 2, 'Kamar Deluxe Novotel Mangga Dua.'),
(1031, 15, 'Executive MD Suite BB', 2100000.00, 4, 'Suite Eksekutif Novotel.'),
(1032, 16, 'Mulia Deluxe CC', 4500000.00, 2, 'Kamar Deluxe Mulia Senayan.'),
(1033, 16, 'Presidential Suite DD', 25000000.00, 5, 'Suite Presiden Mulia.'),
(1034, 17, 'Aryaduta Classic EE', 900000.00, 2, 'Kamar klasik Aryaduta Menteng.'),
(1035, 17, 'Menteng Suite FF', 1800000.00, 3, 'Suite di Aryaduta Menteng.'),
(1036, 18, 'Transit Room GG', 500000.00, 2, 'Kamar transit dekat bandara.'),
(1037, 18, 'Airport Suite HH', 950000.00, 3, 'Suite untuk singgah di bandara.'),
(1038, 19, 'Alana Deluxe II', 1500000.00, 2, 'Kamar Deluxe Alana Sentul.'),
(1039, 19, 'Conference Suite JJ', 2900000.00, 4, 'Suite untuk keperluan konferensi.'),
(1040, 20, 'Waterpark View KK', 1800000.00, 3, 'Kamar dengan pemandangan waterpark.'),
(1041, 20, 'Family Villa LL', 4500000.00, 6, 'Villa untuk keluarga besar.'),
(1042, 21, 'Padma Deluxe MM', 3000000.00, 2, 'Kamar Deluxe Padma Bandung.'),
(1043, 21, 'Hillside Suite NN', 6000000.00, 4, 'Suite dengan pemandangan perbukitan.'),
(1044, 22, 'Castle Standard OO', 1000000.00, 2, 'Kamar Standard bertema kastil.'),
(1045, 22, 'Royal Suite PP', 2500000.00, 4, 'Royal Suite GH Universal.'),
(1046, 23, 'HARRIS Deluxe QQ', 900000.00, 2, 'Kamar Deluxe HARRIS Citylink.'),
(1047, 23, 'Festival Suite RR', 1700000.00, 3, 'Suite terhubung dengan Festival Citylink.'),
(1048, 24, 'Heritage Room SS', 1200000.00, 2, 'Kamar Heritage Grand Royal Panghegar.'),
(1049, 24, 'Merdeka Suite TT', 3000000.00, 4, 'Suite di pusat kota bersejarah.'),
(1050, 25, 'Crowne Plaza Deluxe UU', 1500000.00, 2, 'Kamar Deluxe Crowne Plaza.'),
(1051, 25, 'City View Suite VV', 3500000.00, 4, 'Suite dengan pemandangan kota Bandung.'),
(1052, 21, 'The Trans Deluxe YY', 3500000.00, 2, 'Kamar Deluxe The Trans Luxury.'),
(1053, 22, 'Presidential T Suite ZZ', 20000000.00, 5, 'Presidential Suite Trans Luxury.'),
(1054, 23, 'InterContinental Room A1', 4000000.00, 2, 'Kamar Standard InterContinental.'),
(1055, 24, 'Dago Pakar Suite B1', 8000000.00, 4, 'Suite dengan pemandangan Dago Pakar.'),
(1056, 25, 'Best Western Standard C1', 950000.00, 2, 'Kamar Standard Best Western.'),
(1057, 26, 'La Grande Suite D1', 2200000.00, 3, 'Suite La Grande.'),
(1058, 27, 'Premier Bintaro E1', 800000.00, 2, 'Kamar Premier Santika Bintaro.'),
(1059, 28, 'Executive Bintaro F1', 1500000.00, 4, 'Kamar Executive Santika Bintaro.'),
(1060, 29, 'Atria Deluxe G1', 700000.00, 2, 'Kamar Deluxe Atria Gading Serpong.'),
(1061, 30, 'Serpong Suite H1', 1400000.00, 3, 'Suite di Atria Gading Serpong.'),
(1062, 1, 'Horizon Standard I1', 500000.00, 2, 'Kamar Standard Horizon Serang.'),
(1063, 2, 'Ratu Serang Suite J1', 1100000.00, 4, 'Suite Ratu Serang.'),
(1064, 3, 'Boutique Deluxe K1', 650000.00, 2, 'Kamar Deluxe Aston Cilegon.'),
(1065, 4, 'Cilegon Suite L1', 1300000.00, 3, 'Suite di Aston Cilegon.'),
(1066, 5, 'Gaia Deluxe M1', 3200000.00, 2, 'Kamar Deluxe The Gaia Hotel.'),
(1067, 6, 'Nature Suite N1', 7500000.00, 4, 'Suite bertema alam The Gaia.'),
(1068, 7, 'Artotel Standard O1', 900000.00, 2, 'Kamar Standard Artotel Mangkuluhur.'),
(1069, 8, 'Mangkuluhur Suite P1', 1800000.00, 3, 'Suite di Artotel Mangkuluhur.'),
(1070, 9, 'Cihampelas Deluxe Q1', 1000000.00, 2, 'Kamar Deluxe Grand Tjokro.'),
(1071, 10, 'Premiere Suite R1', 2000000.00, 4, 'Suite Premiere Grand Tjokro.'),
(1072, 11, 'Casablanca Room S1', 3500000.00, 2, 'Kamar Casablanca Wyndham.'),
(1073, 12, 'Wyndham Suite T1', 7000000.00, 4, 'Suite Wyndham Casablanca.'),
(1074, 13, 'Majapahit Heritage U1', 2000000.00, 2, 'Kamar Heritage Hotel Majapahit.'),
(1075, 14, 'Oranje Suite V1', 5000000.00, 4, 'Suite Oranje Hotel Majapahit.'),
(1076, 15, 'DoubleTree Deluxe W1', 1500000.00, 2, 'Kamar Deluxe DoubleTree Surabaya.'),
(1077, 16, 'Executive DoubleTree X1', 3000000.00, 4, 'Executive Suite DoubleTree.'),
(1078, 17, 'Vasa Premier Y1', 2800000.00, 2, 'Kamar Premier Vasa Hotel.'),
(1079, 18, 'Royal Suite Z1', 6000000.00, 4, 'Royal Suite Vasa Hotel.'),
(1080, 19, 'Mercure Standard A2', 800000.00, 2, 'Kamar Standard Mercure Surabaya.'),
(1081, 20, 'Grand Mirama Suite B2', 1600000.00, 3, 'Suite Grand Mirama.'),
(1082, 21, 'Marriott Deluxe C2', 3800000.00, 2, 'Kamar Deluxe JW Marriott.'),
(1083, 22, 'Executive M Suite D2', 7500000.00, 4, 'Executive Suite JW Marriott.'),
(1084, 23, 'Dafam Standard E2', 600000.00, 2, 'Kamar Standard Hotel Dafam.'),
(1085, 24, 'Imam Bonjol Suite F2', 1200000.00, 3, 'Suite Imam Bonjol.'),
(1086, 25, 'Po Deluxe G2', 1800000.00, 2, 'Kamar Deluxe Po Hotel Semarang.'),
(1087, 26, 'Pemuda Suite H2', 3500000.00, 4, 'Suite Po Hotel Semarang.'),
(1088, 27, 'Crowne Semarang I2', 1500000.00, 2, 'Kamar Crowne Plaza Semarang.'),
(1089, 28, 'Business Suite J2', 2800000.00, 3, 'Business Suite Crowne Plaza.'),
(1090, 29, 'Tentrem Deluxe K2', 4000000.00, 2, 'Kamar Deluxe Hotel Tentrem.'),
(1091, 30, 'Java Heritage Suite L2', 10000000.00, 5, 'Suite dengan nuansa Jawa Hotel Tentrem.'),
(1092, 1, 'Phoenix Heritage M2', 1500000.00, 2, 'Kamar Heritage Phoenix Hotel.'),
(1093, 2, 'Colonial Suite N2', 3200000.00, 4, 'Suite Kolonial Phoenix Hotel.'),
(1094, 3, 'Ambarrukmo Deluxe O2', 2000000.00, 2, 'Kamar Deluxe Royal Ambarrukmo.'),
(1095, 4, 'Royal Suite P2', 5000000.00, 4, 'Royal Suite Ambarrukmo.'),
(1096, 5, 'Greenhost Deluxe Q2', 600000.00, 2, 'Kamar Deluxe Greenhost Boutique.'),
(1097, 6, 'Eco Suite R2', 1200000.00, 3, 'Suite Ramah Lingkungan Greenhost.'),
(1098, 7, 'Hyatt Garden S2', 2500000.00, 2, 'Kamar Hyatt Regency Garden View.'),
(1099, 8, 'Regency Suite T2', 4500000.00, 4, 'Regency Suite Hyatt.'),
(1100, 9, 'Purosani Deluxe U2', 1900000.00, 2, 'Kamar Deluxe Melia Purosani.'),
(1101, 10, 'Malioboro Suite V2', 3800000.00, 4, 'Suite dekat Malioboro.'),
(1102, 11, 'Premier King W2', 4500000.00, 2, 'Kamar Premier dengan pemandangan Bundaran HI.'),
(1103, 12, 'The Trans King X2', 2500000.00, 2, 'Kamar King di The Trans Luxury Hotel.'),
(1104, 13, 'Ayana Deluxe Y2', 3000000.00, 2, 'Kamar Deluxe Ayana Midplaza.'),
(1105, 14, 'Harris Family Z2', 1500000.00, 4, 'Kamar Family Harris Kuta.'),
(1106, 15, 'Artotel View A3', 700000.00, 2, 'Kamar dengan pemandangan terbaik Artotel Yogyakarta.'),
(1107, 16, 'Novotel Executive B3', 1600000.00, 2, 'Kamar Executive Novotel Surabaya.'),
(1108, 17, 'Seminyak Deluxe C3', 1500000.00, 2, 'Kamar Deluxe Four Points Seminyak.'),
(1109, 18, 'Santika Business D3', 900000.00, 2, 'Kamar Bisnis Santika Bintaro.'),
(1110, 19, 'Aston Pool E3', 2000000.00, 3, 'Kamar dengan akses ke kolam renang Aston Bogor.'),
(1111, 20, 'Mandarin King F3', 5000000.00, 2, 'Kamar King di Mandarin Oriental.'),
(1112, 21, 'Plaza Premier G3', 4000000.00, 2, 'Kamar Premier The Plaza Hotel.'),
(1113, 22, 'Ritz Premier H3', 5000000.00, 2, 'Kamar Premier Ritz-Carlton.'),
(1114, 23, 'Fairmont Deluxe I3', 4500000.00, 2, 'Kamar Deluxe Fairmont Jakarta.'),
(1115, 24, 'Pullman Premier J3', 1500000.00, 2, 'Kamar Premier Pullman Central Park.'),
(1116, 25, 'Novotel Superior K3', 900000.00, 2, 'Kamar Superior Novotel Mangga Dua.'),
(1117, 26, 'Mulia Premier L3', 5500000.00, 2, 'Kamar Premier Mulia Senayan.'),
(1118, 27, 'Aryaduta Premier M3', 1200000.00, 2, 'Kamar Premier Aryaduta Menteng.'),
(1119, 28, 'Swiss-Bel Transit N3', 600000.00, 2, 'Kamar Transit Swiss-Belhotel Airport.'),
(1120, 29, 'Alana Premier O3', 1800000.00, 2, 'Kamar Premier Alana Sentul.'),
(1121, 30, 'Aston Deluxe P3', 2500000.00, 2, 'Kamar Deluxe Aston Bogor.'),
(1122, 1, 'Padma Premier Q3', 4000000.00, 2, 'Kamar Premier Padma Bandung.'),
(1123, 2, 'Universal Deluxe R3', 1500000.00, 2, 'Kamar Deluxe GH Universal.'),
(1124, 3, 'HARRIS Premier S3', 1200000.00, 2, 'Kamar Premier HARRIS Citylink.'),
(1125, 4, 'Royal Premier T3', 1500000.00, 2, 'Kamar Premier Grand Royal Panghegar.'),
(1126, 5, 'Crowne Premier U3', 2000000.00, 2, 'Kamar Premier Crowne Plaza.'),
(1127, 6, 'The Trans Premier V3', 4500000.00, 2, 'Kamar Premier The Trans Luxury.'),
(1128, 7, 'Dago Premier W3', 5000000.00, 2, 'Kamar Premier InterContinental Dago Pakar.'),
(1129, 8, 'Best Western Premier X3', 1500000.00, 2, 'Kamar Premier Best Western La Grande.'),
(1130, 9, 'Santika Premier Y3', 1200000.00, 2, 'Kamar Premier Santika Bintaro.'),
(1131, 10, 'Atria Premier Z3', 1000000.00, 2, 'Kamar Premier Atria Gading Serpong.'),
(1132, 11, 'Horizon Premier A4', 800000.00, 2, 'Kamar Premier Hotel Horizon Ultima Ratu Serang.'),
(1133, 12, 'Aston Premier B4', 950000.00, 2, 'Kamar Premier Aston Cilegon.'),
(1134, 13, 'Gaia Premier C4', 4200000.00, 2, 'Kamar Premier The Gaia Hotel.'),
(1135, 14, 'Artotel Premier D4', 1300000.00, 2, 'Kamar Premier Artotel Suites Mangkuluhur.'),
(1136, 15, 'Grand Tjokro Premier E4', 1400000.00, 2, 'Kamar Premier Grand Tjokro Premiere Bandung.'),
(1137, 16, 'Wyndham Premier F4', 4000000.00, 2, 'Kamar Premier Wyndham Casablanca Jakarta.'),
(1138, 17, 'Majapahit Premier G4', 2500000.00, 2, 'Kamar Premier Hotel Majapahit Surabaya.'),
(1139, 18, 'DoubleTree Premier H4', 2000000.00, 2, 'Kamar Premier DoubleTree by Hilton Surabaya.'),
(1140, 19, 'Vasa Premier I4', 3500000.00, 2, 'Kamar Premier Vasa Hotel Surabaya.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`id_hotel`);

--
-- Indexes for table `ketersediaan`
--
ALTER TABLE `ketersediaan`
  ADD PRIMARY KEY (`id_ketersediaan`),
  ADD KEY `id_tipe_kamar` (`id_tipe_kamar`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pemesanan` (`id_pemesanan`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `id_tamu` (`id_tamu`),
  ADD KEY `id_tipe_kamar` (`id_tipe_kamar`);

--
-- Indexes for table `tamu`
--
ALTER TABLE `tamu`
  ADD PRIMARY KEY (`id_tamu`);

--
-- Indexes for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  ADD PRIMARY KEY (`id_tipe_kamar`),
  ADD KEY `id_hotel` (`id_hotel`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hotel`
--
ALTER TABLE `hotel`
  MODIFY `id_hotel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `ketersediaan`
--
ALTER TABLE `ketersediaan`
  MODIFY `id_ketersediaan` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=202310011;

--
-- AUTO_INCREMENT for table `tamu`
--
ALTER TABLE `tamu`
  MODIFY `id_tamu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  MODIFY `id_tipe_kamar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1141;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ketersediaan`
--
ALTER TABLE `ketersediaan`
  ADD CONSTRAINT `ketersediaan_ibfk_1` FOREIGN KEY (`id_tipe_kamar`) REFERENCES `tipe_kamar` (`id_tipe_kamar`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`);

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`id_tamu`) REFERENCES `tamu` (`id_tamu`),
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`id_tipe_kamar`) REFERENCES `tipe_kamar` (`id_tipe_kamar`);

--
-- Constraints for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  ADD CONSTRAINT `tipe_kamar_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hotel` (`id_hotel`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
