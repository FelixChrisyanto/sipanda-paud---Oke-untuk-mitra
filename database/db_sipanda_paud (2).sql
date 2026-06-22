-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 13 Bulan Mei 2026 pada 06.13
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_sipanda_paud`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_agenda`
--

CREATE TABLE `tb_agenda` (
  `id_agenda` int NOT NULL,
  `id_rppm` int DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `fokus` varchar(255) DEFAULT NULL,
  `nama_kegiatan` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `bahan_alat` text,
  `kalimat_pemantik` text,
  `id_kelas` int DEFAULT NULL,
  `id_guru` int DEFAULT NULL,
  `warna` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_agenda`
--

INSERT INTO `tb_agenda` (`id_agenda`, `id_rppm`, `tanggal`, `fokus`, `nama_kegiatan`, `deskripsi`, `bahan_alat`, `kalimat_pemantik`, `id_kelas`, `id_guru`, `warna`) VALUES
(157, 38, '2026-04-13', NULL, 'Membuat mobil dari kardus\r\nEksperimen roda berputar\r\nMenulis nama kendaraan\r\n\r\n', NULL, 'Kardus, tutup botol, lem', '“Kenapa roda bisa berputar?”', 2, 42, NULL),
(158, 38, '2026-04-14', NULL, 'Bermain peran naik bus\r\nMenghitung jumlah kendaraan\r\nMewarnai gambar', NULL, 'Kardus, lem', '“Siapa yang jadi sopir hari ini?”', 2, 42, NULL),
(159, 38, '2026-04-15', NULL, 'Membuat pesawat kertas\r\nSimulasi bandara\r\nBermain tiket', NULL, 'pesawat, kertas', '“Pesawat terbang di mana?”', 2, 42, NULL),
(160, 38, '2026-04-16', NULL, 'Roleplay terminal\r\nBernyanyi lagu kendaraan\r\nSimulasi perjalanan', NULL, 'kardus', '“Kalau mau naik kendaraan harus apa dulu?”', 2, 42, NULL),
(161, 38, '2026-04-17', NULL, 'Sholat', NULL, 'bawa peci', 'Sholat 5 waktu', 2, 42, NULL),
(162, 40, '2026-03-30', NULL, 'vss', NULL, 'svcs', 'svd', 2, 42, NULL),
(163, 40, '2026-03-31', NULL, 'vsdvs', NULL, 'vsd', 'vsd', 2, 42, NULL),
(164, 40, '2026-04-01', NULL, 'vsdv', NULL, 'vsd', 'vsd', 2, 42, NULL),
(165, 40, '2026-04-02', NULL, 'dsv', NULL, 'svd', 'vsd', 2, 42, NULL),
(166, 40, '2026-04-03', NULL, 'sdvd', NULL, 'sdvvds', 'vdsvs', 2, 42, NULL),
(167, 41, '2026-04-27', NULL, 'aw dawd', NULL, '', '', 5, 43, NULL),
(168, 41, '2026-04-28', NULL, 'ad wdawd', NULL, '', '', 5, 43, NULL),
(169, 41, '2026-04-29', NULL, 'd wda', NULL, '', '', 5, 43, NULL),
(170, 41, '2026-04-30', NULL, ' awdwad', NULL, '', '', 5, 43, NULL),
(171, 41, '2026-05-01', NULL, 'sd awd', NULL, '', '', 5, 43, NULL),
(172, 42, '2026-04-27', NULL, '1.	Membuat Stetoskop “dengar Jantung”1.	\r\n2. Eksperimen “Kuman di tangan” ', NULL, '•	Kawat bulu\r\n•	Tali pita\r\n•	Tutup botol bekas\r\n•	Lem \r\n', '•	Lihat benda-benda ini ! ada yang tahu kenapa dokter selalu membawa benda yang bisa mendengar detak jantung ? ', 2, 42, NULL),
(173, 42, '2026-04-28', NULL, '1. Membuat tas dokter  \r\n2. Menulis angka sesuai jumlahnya ', NULL, '•	Mini market\r\n•	Alat kasir \r\n•	Uang mainan ', '•	Apa yang terjadi ketika jari di celupkan \r\n•	Bagaimana cara menjaga kebersihan?\r\n', 2, 42, NULL),
(174, 42, '2026-04-29', NULL, '1. Misi belanja sehat ( berbelanja di supermareket restu 2\r\n2. Satlantas Cilik (pembuatan SIM)\r\n', NULL, '•	Paper bag putih \r\n•	Kertas origami\r\n•	Lem \r\n•	Stiker \r\n•	Kertas \r\n•	Spidol ', '•	Apa saja alat-alat kedokteran \r\n•	Apa fungsinya\r\n', 2, 42, NULL),
(175, 42, '2026-04-30', NULL, '1. Meronce perhiasan dengan manik manik   \r\n2. Hospital Roleplay ', NULL, '•	Alat - alat kedokteran\r\n•	Tempat tidur \r\n•	Matras \r\n•	Jas putih\r\n', '•	Apa nama bilangannya \r\n•	Ada berapa jumlahnya \r\n•	Kinik sahabat sudah dibuka ! siapa yang sudah siap memakai jas dokternya \r\n•	Siapa yang mau menolong teman teman yang sedih karena sakit ?\r\n', 2, 42, NULL),
(176, 43, '2026-04-27', NULL, 'ada', NULL, 'ada', 'ada', 12, 36, NULL),
(177, 43, '2026-04-28', NULL, 'ada', NULL, 'ada', 'ada', 12, 36, NULL),
(178, 43, '2026-04-29', NULL, 'ada', NULL, 'ada', 'ada', 12, 36, NULL),
(179, 43, '2026-04-30', NULL, 'ada', NULL, 'ada', 'ada', 12, 36, NULL),
(180, 43, '2026-05-01', NULL, 'ada', NULL, 'ada', 'ada', 12, 36, NULL),
(181, 44, '2026-04-27', NULL, '1.	Membuat Stetoskop “dengar Jantung”', NULL, '•	Kawat bulu\r\n•	Tali pita\r\n•	Tutup botol bekas\r\n•	Lem \r\n', '•	Lihat benda-benda ini ! ada yang tahu kenapa dokter selalu membawa benda yang bisa mendengar detak jantung ? ', 10, 33, NULL),
(182, 44, '2026-04-28', NULL, '1.	Membuat tas dokter  ', NULL, '•	Paper bag putih \r\n•	Kertas origami\r\n•	Lem \r\n•	Stiker ', '•	Ada simbol apa ?\r\n•	Apa saja isi dalam tasnya \r\n', 10, 33, NULL),
(183, 44, '2026-04-29', NULL, '1.	Misi belanja sehat ( berbelanja di supermareket restu 2\r\n2.	 Satlantas Cilik (pembuatan SIM)', NULL, '•	Meja pendaftaran\r\n•	Poster rambu lalu lintas\r\n•	Kartu SIM \r\n', '•	Ada warna apa saja pada rambu rambu lalu lintas\r\n•	Apakah SIM itu\r\n•	Mengapa harus membuat SIM\r\n', 10, 33, NULL),
(184, 44, '2026-04-30', NULL, '1.	Hospital Roleplay ', NULL, '•	Alat - alat kedokteran\r\n•	Tempat tidur \r\n•	Matras \r\n•	Jas putih\r\n', '•	Alat apa yang digunakan \r\n•	Pasien sedang sakit apa\r\n•	Setelah diperiksa pasien diberi apa \r\n', 10, 33, NULL),
(185, 45, '2026-04-27', NULL, 'Menggambar buku', NULL, 'alat warna, spidol, buku gambar', 'apa yang di gambar di buku ini', 6, 41, NULL),
(186, 45, '2026-04-28', NULL, 'Menari Tari saman', NULL, 'Baju Adat', 'tari ini berasal dari mana', 6, 41, NULL),
(187, 45, '2026-04-29', NULL, 'Bermain Peran', NULL, 'Baju profesi', 'apa saja jenis jenis profesi', 6, 41, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_guru`
--

CREATE TABLE `tb_guru` (
  `id_guru_profile` int NOT NULL,
  `id_user` int NOT NULL,
  `nama_guru` varchar(100) DEFAULT NULL,
  `email_guru` varchar(100) DEFAULT NULL,
  `nuptk` varchar(16) DEFAULT NULL,
  `gelar` varchar(50) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `alamat` text,
  `status` enum('Aktif','Non-Aktif','Cuti') DEFAULT 'Aktif',
  `foto` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_guru`
--

INSERT INTO `tb_guru` (`id_guru_profile`, `id_user`, `nama_guru`, `email_guru`, `nuptk`, `gelar`, `no_telp`, `alamat`, `status`, `foto`) VALUES
(11, 33, 'Siti Orbaniyah Suhartati', 'sitiorbaniyahsuhartati@gmail.com', '6647745648300052', ', S. Psi', '08175402754', 'Perum Garden Palma AU. 3A    Malang', 'Aktif', 'default.jpg'),
(12, 34, 'Dra. Siti Asiyah', 'sasiyah@gmail.com', '6641745648300032', '', '081334146226', 'Jl. Tirtomulyo 5B No 15 Landungsari, Dau Malang', 'Aktif', 'default.jpg'),
(13, 35, 'Siti Mas’ul Shofiyah', 'shofie.masul@gmail.com', '6757754656300022', 'S. Pd ', '081234532451', 'Villa Bukit Tidar A1-207 Malang ', 'Aktif', 'default.jpg'),
(14, 36, 'Aida Ahmad', 'aidazil2023@gmail.com', '7561757659300013', 'S. Pd ', '081249666900', 'Jl Kedawung Gang X/6   Malang', 'Aktif', 'default.jpg'),
(15, 37, 'Eny Sri Rahayu, S. Pd', 'eny.srirahayu83@gmail.com', '5858761662300012', 'S. Pd', '082143105009', 'Perum Buring Indah Regency I Blok B-8  Malang', 'Aktif', 'default.jpg'),
(16, 38, 'Siti Asiyah', 'sitiasiyah16081972@gmail.com', '2149750650300003', 'S. Pd ', '085732377778', 'Jl Kemantren Gg Wahidin No 3 Malang ', 'Aktif', 'default.jpg'),
(17, 39, 'Suryati', 'surya.najwa77@gmail.com', '3573044401770007', 'S. Pd ', '089658947741', 'Perumahan Bukit Cemara Tidar Blok L1/2 ', 'Aktif', 'default.jpg'),
(18, 40, 'Mega Shinta Oktavia. S. Pd', 'megashinta85@gmail.com', '5338763664300073', 'S. Pd ', '081938082698', 'jl.Kemantren II no.19B. Gang Salam 6. Malang', 'Aktif', 'default.jpg'),
(19, 41, 'Moch. Ilham Al R', 'ilhamcaching83@gmail.com', '3546761663200013', 'S. Pd ', '085895855681', 'Perum Puri Cempaka Putih Blok X No 2 Malang', 'Aktif', 'default.jpg'),
(20, 42, 'Nikmatul Kharima', 'firdanabqary@gmail.com', '9343764666300063', 'S. PdI, M.Pd', '081233770280', 'Jl K H Syamsul Arifin Gondanglegi ', 'Aktif', 'default.jpg'),
(21, 43, 'Ratna Yuliati', 'deenaa84@gmail.com', '8057762663300033', 'S. Pd', ' 085649700201', 'Jl. Joyosuko Agung RT.09 RW. 06 Karang Besuki', 'Aktif', 'default.jpg'),
(23, 46, 'Mina Fadhilah Ustadzah ', 'felixchrisyanto1@gmail.com', '3573045205800011', 'S.Psi', '08975782200', 'Jl Terusan sigura-gura D/166 Malang', 'Aktif', 'default.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kelas`
--

CREATE TABLE `tb_kelas` (
  `id_kelas` int NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `id_guru` int DEFAULT NULL,
  `wali_kelas` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_kelas`
--

INSERT INTO `tb_kelas` (`id_kelas`, `nama_kelas`, `id_guru`, `wali_kelas`) VALUES
(1, 'KB Melati', 46, 'Siti Aminah, S.Pd'),
(2, 'KB Mawar', 42, 'Rina Mulyani, S.Pd.I'),
(3, 'BA A1', 37, 'Desi Ratnasari, S.Pd.AUD'),
(4, 'BA A2', 38, 'Nurul Hidayah, S.Pd'),
(5, 'KB Sakura', 43, NULL),
(6, 'KB Teratai', 41, NULL),
(7, 'BA A3', 39, NULL),
(8, 'BA A4', 40, NULL),
(9, 'BA B1', 34, NULL),
(10, 'BA B2', 33, NULL),
(11, 'BA B3', 35, NULL),
(12, 'BA B4', 36, NULL),
(14, 'Kelas AB2', 36, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_master_nilai_cinta`
--

CREATE TABLE `tb_master_nilai_cinta` (
  `id` int NOT NULL,
  `konten` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_master_nilai_cinta`
--

INSERT INTO `tb_master_nilai_cinta` (`id`, `konten`, `created_at`) VALUES
(5, 'Cinta Allah Swt. dan Rasul-Nya: Menjadikan nilai ketuhanan sebagai pilar tertinggi.', '2026-05-13 05:32:59'),
(6, 'Cinta Ilmu: Motivasi belajar dan mencintai ilmu pengetahuan.', '2026-05-13 05:33:07'),
(7, 'Cinta Diri dan Sesama Manusia: Pengembangan empati, akhlak mulia, dan penghargaan terhadap sesama.', '2026-05-13 05:33:15'),
(8, 'Cinta Lingkungan: Kesadaran menjaga alam sekitar.', '2026-05-13 05:33:22'),
(9, 'Cinta Tanah Air: Nasionalisme dan kepedulian terhadap bangsa.', '2026-05-13 05:33:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_master_profil`
--

CREATE TABLE `tb_master_profil` (
  `id` int NOT NULL,
  `konten` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_master_profil`
--

INSERT INTO `tb_master_profil` (`id`, `konten`, `created_at`) VALUES
(5, 'Keimanan dan Ketakwaan terhadap Tuhan YME: Keyakinan teguh dan penghayatan spiritual.', '2026-05-13 05:30:37'),
(6, 'Kewargaan: Kesadaran sebagai warga negara yang bertanggung jawab secara sosial.', '2026-05-13 05:30:50'),
(7, 'Penalaran Kritis: Kemampuan menganalisis dan memproses informasi secara mendalam.', '2026-05-13 05:31:08'),
(8, 'Kreativitas: Kemampuan menghasilkan ide inovatif dan orisinal.', '2026-05-13 05:31:24'),
(9, 'Kolaborasi: Kemampuan bekerja sama dan gotong royong.', '2026-05-13 05:32:09'),
(10, 'Kemandirian: Bertanggung jawab atas proses dan hasil belajar pribadi.', '2026-05-13 05:32:17'),
(11, 'Kesehatan: Kesadaran menjaga kesehatan fisik dan mental.', '2026-05-13 05:32:24'),
(12, 'Komunikasi: Keterampilan menyampaikan gagasan dengan efektif.', '2026-05-13 05:32:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pengajuan_profil`
--

CREATE TABLE `tb_pengajuan_profil` (
  `id` int NOT NULL,
  `id_siswa` int NOT NULL,
  `nama_siswa` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nama_ortu` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status_pengajuan` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `catatan_admin` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_pengajuan_profil`
--

INSERT INTO `tb_pengajuan_profil` (`id`, `id_siswa`, `nama_siswa`, `tanggal_lahir`, `nama_ortu`, `foto`, `status_pengajuan`, `catatan_admin`, `created_at`) VALUES
(1, 6, 'David Augusto', '2005-08-06', 'Sugandi1', 'adj_6_1775967170.jpg', 'Disetujui', NULL, '2026-04-12 04:12:50'),
(2, 25, 'Alanna Gumaisha Alyoona', '2021-03-18', 'Hesna Pradikdya Utama', 'adj_25_1776244849.jpg', 'Disetujui', NULL, '2026-04-15 09:20:49'),
(3, 25, 'Alanna Gumaisha Alyoona', '2021-03-18', 'Hesna Pradikdya Utama', NULL, 'Disetujui', NULL, '2026-04-20 12:15:11'),
(4, 25, 'Alanna Gumaisha Alyoona1', '2021-03-18', 'Hesna Pradikdya Utama', NULL, 'Disetujui', NULL, '2026-04-20 12:22:08'),
(5, 25, 'Alanna Gumaisha Alyoona', '2021-03-18', 'Hesna Pradikdya Utama', NULL, 'Disetujui', NULL, '2026-04-27 05:44:39'),
(6, 1, 'Annira Tasbiha Hayya Wijaya', '2021-04-21', 'Handika Setya Wijaya', 'adj_1_1777997618.jpeg', 'Disetujui', NULL, '2026-05-05 16:13:38'),
(7, 1, 'Annira Tasbiha Hayya Wijaya1', '2021-04-21', 'Handika Setya Wijaya', NULL, 'Ditolak', 'sds', '2026-05-05 16:13:58'),
(8, 1, 'Annira Tasbiha Hayya Wijaya', '2021-04-21', '', 'adj_foto_1_1778062513.jpg', 'Disetujui', NULL, '2026-05-06 10:15:13'),
(9, 13, 'Alzata Giandra Saira', '2022-04-04', 'Faizal Liestyandhi', 'adj_13_1778205077.jpg', 'Disetujui', NULL, '2026-05-08 01:51:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT 'default.jpg',
  `google_id` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('kepsek','guru','tu','ortu','admin') NOT NULL,
  `id_siswa` int DEFAULT NULL,
  `status_akun` varchar(20) DEFAULT 'active',
  `otp_code` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_pengguna`
--

INSERT INTO `tb_pengguna` (`id`, `nama_lengkap`, `email`, `foto`, `google_id`, `password`, `role`, `id_siswa`, `status_akun`, `otp_code`, `otp_expiry`, `reset_token`, `reset_expiry`, `created_at`) VALUES
(1, 'Administrator', 'admin@sipanda.com', 'default.jpg', NULL, 'admin123', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, '2026-03-27 03:56:05'),
(5, 'Felix', 'gantengskuyy123@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'ortu', 100, 'active', NULL, NULL, NULL, NULL, '2026-03-27 04:19:21'),
(21, 'Febby Yohanna', 'febyyohaana@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'ortu', NULL, 'active', NULL, NULL, NULL, NULL, '2026-03-30 04:04:57'),
(26, 'Michael Cimeng', 'danthesteam@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'ortu', NULL, 'active', NULL, NULL, NULL, NULL, '2026-03-30 08:39:33'),
(30, 'Redy Widyanto', 'felixchrisyanto01@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'ortu', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-06 05:35:08'),
(32, 'Maslichah Hartatik, S. S', 'hartatikguardian234@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'kepsek', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:28:46'),
(33, 'Siti Orbaniyah Suhartati', 'sitiorbaniyahsuhartati@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:30:29'),
(34, 'Dra. Siti Asiyah', 'sasiyah@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:31:19'),
(35, 'Siti Mas’ul Shofiyah', 'shofie.masul@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:34:27'),
(36, 'Aida Ahmad', 'aidazil2023@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:35:59'),
(37, 'Eny Sri Rahayu, S. Pd', 'eny.srirahayu83@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:37:05'),
(38, 'Siti Asiyah', 'sitiasiyah16081972@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:38:33'),
(39, 'Suryati', 'surya.najwa77@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:39:57'),
(40, 'Mega Shinta Oktavia. S. Pd', 'megashinta85@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:40:40'),
(41, 'Moch. Ilham Al R', 'ilhamcaching83@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:42:13'),
(42, 'Nikmatul Kharima', 'firdanabqary@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:45:37'),
(43, 'Ratna Yuliati', 'deenaa84@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:49:13'),
(45, 'Dhea Amanda Sitha Indraswari, A.Md', 'dheaamanda665@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'tu', NULL, 'active', NULL, NULL, NULL, NULL, '2026-04-14 07:53:34'),
(46, 'Mina Fadhilah Ustadzah ', 'felixchrisyanto1@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'guru', NULL, 'active', NULL, NULL, '710452', '2026-04-27 06:25:43', '2026-04-14 13:33:58'),
(47, 'Angelica Nilamtari', 'angelicanilamtari@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'ortu', 13, 'active', NULL, NULL, NULL, NULL, '2026-04-26 11:19:15'),
(48, 'Coba', 'cobacoba12077@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'ortu', 1, 'active', NULL, NULL, NULL, NULL, '2026-05-05 15:11:52'),
(50, 'Steven', 'stvnh.89@gmail.com', 'default.jpg', NULL, 'Felixc.120705', 'ortu', 174, 'active', NULL, NULL, NULL, NULL, '2026-05-09 12:22:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pengumuman`
--

CREATE TABLE `tb_pengumuman` (
  `id_pengumuman` int NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `kategori` enum('Penting','Informasi','Kegiatan') DEFAULT 'Informasi',
  `id_pengguna` int DEFAULT NULL,
  `target_tipe` enum('semua','guru','kelas','siswa') DEFAULT 'semua',
  `id_kelas` int DEFAULT NULL,
  `id_siswa` int DEFAULT NULL,
  `tgl_post` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Aktif','Arsip') DEFAULT 'Aktif',
  `file_lampiran` varchar(255) DEFAULT NULL,
  `is_revisi` tinyint(1) DEFAULT '0',
  `revisi_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_pengumuman`
--

INSERT INTO `tb_pengumuman` (`id_pengumuman`, `judul`, `konten`, `kategori`, `id_pengguna`, `target_tipe`, `id_kelas`, `id_siswa`, `tgl_post`, `status`, `file_lampiran`, `is_revisi`, `revisi_at`) VALUES
(3, 'Penerimaan Siswa Baru (PPDB) 2026/2027', 'Pendaftaran telah dibuka untuk calon peserta didik baru.', 'Informasi', 1, 'semua', NULL, NULL, '2026-04-14 14:31:52', 'Aktif', NULL, 0, NULL),
(4, 'Peringatan Hari Kartini di Sekolah', 'Diharapkan siswa memakai pakaian adat pada 21 April.', 'Kegiatan', 1, 'semua', NULL, NULL, '2026-04-14 14:31:52', 'Aktif', NULL, 0, NULL),
(5, 'Persiapan Libur Idul Fitri', 'Sekolah diliburkan mulai 20 April.', 'Penting', 1, 'semua', NULL, NULL, '2026-04-14 14:31:52', 'Aktif', NULL, 0, NULL),
(6, 'Penerimaan Siswa Baru (PPDB) 2026/2027', 'Mari bergabung bersama kami. Pendaftaran dibuka sampai Mei 2026.', 'Informasi', 1, 'semua', NULL, NULL, '2026-04-14 14:57:57', 'Aktif', NULL, 0, NULL),
(7, 'Peringatan Hari Kartini di Sekolah', 'Gunakan baju adat pada 21 April mendatang.', 'Kegiatan', 1, 'semua', NULL, NULL, '2026-04-14 14:57:57', 'Aktif', NULL, 0, NULL),
(8, 'Persiapan Libur Idul Fitri', 'Libur sekolah dimulai 20 April.', 'Penting', 1, 'semua', NULL, NULL, '2026-04-14 14:57:57', 'Aktif', NULL, 0, NULL),
(9, 'Penerimaan Siswa Baru (PPDB) 2026/2027', 'Mari bergabung bersama kami. Pendaftaran dibuka sampai Mei 2026.', 'Informasi', 1, 'semua', NULL, NULL, '2026-04-14 14:57:58', 'Aktif', '1776243350_118.docx', 0, NULL),
(10, 'Peringatan Hari Kartini di Sekolah', 'Gunakan baju adat pada 21 April mendatang.', 'Kegiatan', 1, 'semua', NULL, NULL, '2026-04-14 14:57:58', 'Aktif', NULL, 0, NULL),
(11, 'Persiapan Libur Idul Fitri', 'Libur sekolah dimulai 20 April.', 'Penting', 1, 'semua', NULL, NULL, '2026-04-14 14:57:58', 'Aktif', NULL, 0, NULL),
(12, 'Penerimaan Siswa Didik Baru telah Dibuka part 1', 'PENGUMUMAN\r\nPENERIMAAN PESERTA DIDIK BARU (PPDB)\r\n\r\nDengan hormat,\r\n\r\nDiberitahukan kepada seluruh orang tua/wali dan calon peserta didik bahwa Penerimaan Peserta Didik Baru (PPDB) untuk tahun ajaran baru telah resmi dibuka.\r\n\r\nSehubungan dengan hal tersebut, kami mengundang calon peserta didik untuk segera melakukan pendaftaran dengan ketentuan sebagai berikut:\r\n\r\n1. Waktu Pendaftaran\r\n   Pendaftaran dibuka mulai tanggal [isi tanggal mulai] sampai dengan [isi tanggal akhir], setiap hari kerja pukul [jam buka] – [jam tutup].\r\n\r\n2. Syarat Pendaftaran\r\n\r\n   * Mengisi formulir pendaftaran yang telah disediakan\r\n   * Fotokopi akta kelahiran\r\n   * Fotokopi kartu keluarga\r\n   * Pas foto terbaru ukuran 3x4 sebanyak 2 lembar\r\n   * Mengisi data administrasi lainnya sesuai ketentuan\r\n\r\n3. Cara Pendaftaran\r\n\r\n   * Datang langsung ke lokasi sekolah\r\n   * Atau melalui pendaftaran online (jika tersedia) di [link/website]\r\n\r\n4. Tahapan Seleksi\r\n\r\n   * Pengisian formulir pendaftaran\r\n   * Verifikasi berkas\r\n   * Wawancara/orientasi (jika diperlukan)\r\n   * Pengumuman hasil seleksi\r\n\r\n5. Biaya Pendaftaran\r\n   Informasi mengenai biaya pendaftaran dapat diperoleh langsung di bagian administrasi atau melalui kontak yang tersedia.\r\n\r\nKami berharap informasi ini dapat menjadi perhatian dan segera ditindaklanjuti. Jangan lewatkan kesempatan untuk menjadi bagian dari lingkungan pendidikan kami yang berkualitas.\r\n\r\nDemikian pengumuman ini disampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.', 'Informasi', 1, 'semua', NULL, NULL, '2026-04-15 08:58:34', 'Aktif', '1776243926_742.pdf', 1, '2026-04-19 06:44:37'),
(14, 'Libur hari raya idul adha', 'libur 3 hari', 'Penting', 1, 'kelas', 12, NULL, '2026-05-06 10:45:26', 'Aktif', '1778064326_977.pdf', 0, NULL),
(15, 'Besok Renang', 'Membawa baju renang dan juga peralatan makan', 'Informasi', 41, 'kelas', 6, NULL, '2026-05-08 01:48:24', 'Aktif', '1778204904_544.docx', 0, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_penilaian`
--

CREATE TABLE `tb_penilaian` (
  `id_penilaian` int NOT NULL,
  `id_siswa` int NOT NULL,
  `id_rppm` int NOT NULL,
  `iktp_index` smallint NOT NULL DEFAULT '0' COMMENT 'Row index of the IKTP indicator (0-based)',
  `muncul` tinyint(1) DEFAULT NULL COMMENT 'NULL=belum dinilai, 1=muncul, 0=tidak muncul',
  `catatan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `nama_iktp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_penilaian`
--

INSERT INTO `tb_penilaian` (`id_penilaian`, `id_siswa`, `id_rppm`, `iktp_index`, `muncul`, `catatan`, `created_at`, `updated_at`, `nama_iktp`) VALUES
(1, 1, 41, 0, 0, 'Kurang perhitungan 10', '2026-05-05 15:57:05', '2026-05-05 15:57:05', 'Apakah sudah bisa berhitung'),
(2, 1, 41, 0, 1, '', '2026-05-05 15:57:05', '2026-05-05 15:57:05', 'Apakah sudah bisa membaca'),
(3, 1, 41, 0, 1, '', '2026-05-05 15:57:05', '2026-05-05 15:57:05', 'Apakah ananda sudah bisa doa makan'),
(4, 186, 41, 0, 1, 'ada', '2026-05-06 10:40:34', '2026-05-06 10:40:34', 'Apakah sudah bisa berhitung'),
(5, 186, 41, 0, 1, 'ada', '2026-05-06 10:40:34', '2026-05-06 10:40:34', 'Apakah sudah bisa membaca'),
(6, 186, 41, 0, 1, 'ada', '2026-05-06 10:40:34', '2026-05-06 10:40:34', 'Apakah ananda sudah bisa doa makan'),
(7, 186, 41, 0, 1, 'ada', '2026-05-06 10:40:34', '2026-05-06 10:40:34', 'Apakah ananda sudah bisa cebok sendiri'),
(8, 138, 41, 0, 1, '', '2026-05-07 07:15:48', '2026-05-07 07:15:48', 'Apakah sudah bisa berhitung'),
(9, 138, 41, 0, 0, 'tapi tidak bisa membca', '2026-05-07 07:15:48', '2026-05-07 07:15:48', 'Apakah sudah bisa membaca'),
(10, 138, 41, 0, 1, '', '2026-05-07 07:15:48', '2026-05-07 07:15:48', 'Apakah ananda sudah bisa doa makan'),
(11, 138, 41, 0, 1, '', '2026-05-07 07:15:48', '2026-05-07 07:15:48', 'Apakah ananda sudah bisa cebok sendiri'),
(12, 13, 41, 0, 1, 'sudah bisa berhitung 1 sampai 10', '2026-05-08 01:46:15', '2026-05-08 02:13:06', 'Apakah sudah bisa berhitung'),
(13, 13, 41, 0, 1, 'sudah bisa membaca', '2026-05-08 01:46:15', '2026-05-08 02:13:06', 'Apakah sudah bisa membaca'),
(14, 13, 41, 0, 0, 'karena masih belum hafal doanya', '2026-05-08 01:46:15', '2026-05-08 01:46:15', 'Apakah ananda sudah bisa doa makan'),
(15, 13, 41, 0, 1, 'sudah bisa bersih bersih sendiri', '2026-05-08 01:46:15', '2026-05-08 02:13:06', 'Apakah ananda sudah bisa cebok sendiri'),
(20, 1, 41, 0, 0, 'masih malu dalam berdoa', '2026-05-13 05:58:00', '2026-05-13 05:58:00', 'Apakah anak sudah terbiasa mengucapkan doa sebelum memulai kegiatan?');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_perkembangan`
--

CREATE TABLE `tb_perkembangan` (
  `id_perkembangan` int NOT NULL,
  `id_siswa` int NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `minggu` int DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `catatan_umum` text,
  `foto_dokumentasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_perkembangan`
--

INSERT INTO `tb_perkembangan` (`id_perkembangan`, `id_siswa`, `bulan`, `minggu`, `tanggal`, `catatan_umum`, `foto_dokumentasi`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mei', 1, NULL, 'dsada', '1777996938_303_0.jpg,1777996938_490_1.jpg', '2026-05-05 15:57:50', '2026-05-05 16:02:27'),
(4, 186, 'Mei', 1, NULL, 'ananda nadira sudah dapat berhitung dengan bahasa inggris', '1778064098_994_0.jpg', '2026-05-06 10:41:38', '2026-05-06 10:41:38'),
(5, 138, 'Mei', 1, NULL, 'Ananda Adam habis bertengkar ', '1778138235_134_0.jpg', '2026-05-07 07:17:15', '2026-05-07 07:17:15'),
(6, 1, 'Mei', 1, NULL, 'Hallo', '1777996938_303_0.jpg,1777996938_490_1.jpg', '2026-05-07 12:32:28', '2026-05-07 12:32:28'),
(7, 1, 'Mei', 1, NULL, 'Hallo 1', '1777996938_303_0.jpg,1777996938_490_1.jpg', '2026-05-07 12:32:38', '2026-05-07 12:32:38'),
(8, 1, 'Mei', 1, NULL, 'gas', NULL, '2026-05-07 12:38:43', '2026-05-07 12:38:43'),
(9, 1, 'Mei', 2, NULL, 'gas', NULL, '2026-05-07 12:40:49', '2026-05-07 12:40:49'),
(10, 13, 'Mei', 1, NULL, 'Habis bertengkar dengan temannya', '1778204826_412_0.jpg', '2026-05-08 01:47:06', '2026-05-08 01:47:06'),
(11, 13, 'Mei', 1, NULL, 'Ananda Alzata sudah berhasil menggambar di buku menggunakan bolpoin', NULL, '2026-05-08 02:04:17', '2026-05-08 02:04:17'),
(12, 13, 'Mei', 1, NULL, 'Selasa:\r\nAnanda sudah berhasil berenang', '1778205907_933_0.jpg', '2026-05-08 02:05:07', '2026-05-08 02:05:07'),
(13, 13, 'Mei', 1, NULL, 'Rabu: \r\nAnanda sudah berhasil makan sendiri', '1778205931_429_0.jpg', '2026-05-08 02:05:31', '2026-05-08 02:05:31'),
(14, 13, 'Mei', 1, NULL, 'Kamis: \r\nAnanda sudah berhasil doa sebelum makan ', '1778205957_569_0.jpg', '2026-05-08 02:05:57', '2026-05-08 02:05:57'),
(15, 13, 'Mei', 1, NULL, 'Jumat:\r\nAnanda sudah berhasil bermain peran roleplay menjadi dokter', '1778205974_746_0.jpg', '2026-05-08 02:06:14', '2026-05-08 02:06:14'),
(16, 2, 'Mei', 1, NULL, 'Ananda Atharrazka Saqee Putra Sonatha menunjukkan perkembangan yang sangat membanggakan pada minggu pertama di bulan Mei ini. Ia kini sudah mampu melafalkan doa sebelum makan dengan lancar dan penuh khidmat sebelum menikmati bekalnya bersama teman-teman. Pembiasaan positif ini mencerminkan rasa syukur dan kesiapan spiritual yang semakin baik dalam diri Ananda. Guru sangat mengapresiasi semangatnya dalam menerapkan nilai-nilai kebaikan di sekolah setiap hari.', NULL, '2026-05-09 13:29:44', '2026-05-09 13:29:44'),
(17, 1, 'Mei', 1, '2026-05-06', 'Pada hari Rabu, 06 Mei 2026, Annira Tasbiha Hayya Wijaya menunjukkan kemajuan yang luar biasa saat waktu makan siang tiba di kelas. Annira terlihat sangat bersemangat karena ia sudah bisa makan sendiri dengan rapi menggunakan sendoknya tanpa perlu dibantu lagi. Ia tampak tenang dan penuh konsentrasi saat menyuap makanannya hingga piringnya bersih. Kemandirian yang ditunjukkan Annira hari ini sungguh membanggakan dan menjadi langkah awal yang sangat baik bagi perkembangan dirinya.', NULL, '2026-05-09 13:34:22', '2026-05-09 13:34:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_rppm`
--

CREATE TABLE `tb_rppm` (
  `id_rppm` int NOT NULL,
  `bulan` varchar(255) DEFAULT NULL,
  `minggu` int DEFAULT NULL,
  `id_kelas` int DEFAULT NULL,
  `tema` varchar(255) DEFAULT NULL,
  `instansi` varchar(255) DEFAULT 'BA Restu 2',
  `fase_kelompok` varchar(100) DEFAULT 'Fondasi usia 4 - 5 tahun',
  `sentra` varchar(100) DEFAULT 'Bermain Peran',
  `topik` varchar(255) DEFAULT NULL,
  `sub_topik` varchar(255) DEFAULT NULL,
  `estimasi_waktu` varchar(100) DEFAULT '4 hari',
  `profil_lulusan` text,
  `nilai_cinta` text,
  `materi_insersi` text,
  `iktp` text,
  `tujuan_pembelajaran` text,
  `status` enum('draft','menunggu','disetujui','revisi') NOT NULL DEFAULT 'menunggu',
  `catatan_kepsek` text,
  `balasan_guru` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_rppm`
--

INSERT INTO `tb_rppm` (`id_rppm`, `bulan`, `minggu`, `id_kelas`, `tema`, `instansi`, `fase_kelompok`, `sentra`, `topik`, `sub_topik`, `estimasi_waktu`, `profil_lulusan`, `nilai_cinta`, `materi_insersi`, `iktp`, `tujuan_pembelajaran`, `status`, `catatan_kepsek`, `balasan_guru`) VALUES
(38, 'April', 3, 2, 'Transportasi', 'BA Restu 2', 'Fondasi usia 4 - 5 tahun', 'Transportasi / Kendaraan Darat, Laut, Udara', 'Transportasi', 'Transportasi Darat', '4 Hari', 'Anak dapat menirukan Surah Al-Falaq\r\nAnak mengenal jenis transportasi\r\nAnak memahami fungsi kendaraan\r\nAnak mampu bermain peran transportasi\r\nAnak mampu membuat karya kendaraan\r\nAnak mampu bekerja sama', 'Cinta Allah: bersyukur atas kemudahan perjalanan\r\nCinta diri: menjaga keselamatan\r\nCinta lingkungan: tertib di jalan\r\nCinta ilmu: mengenal transportasi', 'Insersi Nilai Keimanan: bersyukur atas kemudahan transportasi\r\nInsersi Sosial: tertib dan disiplin saat menggunakan kendaraan\r\nInsersi Kerjasama: bermain peran bersama', 'Anak mampu mengucapkan doa sebelum dan sesudah kegiatan\nAnak menunjukkan sikap tertib saat bermain peran\nAnak mampu menyebutkan minimal 3 jenis kendaraan\nAnak mampu memerankan sopir/penumpang\nAnak mampu membuat karya kendaraan\nAnak mampu bekerja sama\nAnak mampu menjawab pertanyaan sederhana', 'Anak dapat menirukan Surah Al-Falaq\r\nAnak mengenal jenis transportasi\r\nAnak memahami fungsi kendaraan\r\nAnak mampu bermain peran transportasi\r\nAnak mampu membuat karya kendaraan\r\nAnak mampu bekerja sama ', 'disetujui', '', NULL),
(39, 'April', 1, NULL, NULL, 'BA Restu 2', 'Fondasi usia 4 - 5 tahun', 'Bermain Peran', NULL, NULL, '4 hari', NULL, NULL, NULL, 'Apakah anak sudah terbiasa mengucapkan doa sebelum memulai kegiatan?\nApakah anak mengucapkan kata-kata baik kepada temannya?\nApakah anak mau menunggu giliran saat bermain peran?\nApakah anak berani memerankan tokoh dokter atau pasien?\nApakah anak mengikuti instruksi dari guru dengan baik?', NULL, 'menunggu', NULL, NULL),
(40, 'April', 1, 2, 'Pekerjaan Ibdahaku', 'KB-BA-TPA Restu 2 Malang', 'Fondasi usia 4 - 5 tahun', 'Bermain Peran', 'Pekerjaan Ibdahaku', 'Aku Cinta Profesi', '4 Hari', 'kokosjcsd', 'sfdsfs', 'vsvssvs', 'sdv', 'vdsv', 'disetujui', 'ewjewo', 'sudah di revisi'),
(41, 'Mei', 1, 5, ' awdw', 'KB-BA-TPA Restu 2 Malang', 'Fondasi usia 4 - 5 tahun', 'asdsad', ' awdw', 'a wdwad', '4 Hari', 'asdad awd', 'sa dad qw', '', 'Apakah anak sudah terbiasa mengucapkan doa sebelum memulai kegiatan?', ' adadw', 'menunggu', NULL, NULL),
(42, 'Mei', 1, 2, 'Pekerjaaan Ibadahku ', 'KB-BA-TPA Restu 2 Malang', 'Fondasi usia 4 - 5 tahun', 'Bermain Peranq', 'Pekerjaaan Ibadahku ', 'Aku Cita Profesiku', '4 Hari', '1.	DPL Keimanan dan Ketakwaan Terhadap Tuhan Yang Maha Esa: Dasar religiusitas.\r\n2.	DPL Kewargaan: Kesadaran sebagai bagian dari komunitas dan bangsa.\r\n3.	DPL Penalaran Kritis: Kemampuan berpikir mendalam.\r\n4.	DPL Kreativitas: Inovasi dalam pemecahan masalah\r\n5.	DPL Kolaborasi: Kemampuan bekerja sama.\r\n6.	DPL Kemandirian: Kemampuan belajar dan bertindak sendiri.\r\n7.	DPL Kesehatan: Kesehatan fisik dan mental.\r\n8.	DPL Komunikasi: Kemampuan berinteraksi secara efektif. \r\n', '1.	Cinta Allah dan Rasulnya \r\n2.	Cinta Sesama Manusia\r\n3.	Cinta Sesama Manusia \r\n4.	Cinta Ilmu \r\n5.	Cinta Tanah Air \r\n', '1.  Insersi Nilai Keimanan : keimanan kepada Rasul dikembangkan melalui keteladanan sikap dan perilaku Nabi Muhammad SAW dalam bekerja dan bermuamalah.\r\n2.  Insersia Nilai Kemanusiaan dan sosial : anak belajar merasakan perasaan orang lain dengan merawat “pasien” saat bermain dokter dokteran\r\n3.Insersi Kerjasama dan berkolaborasi, mampu bekerjasama saat bermain peran dalam kelompok \r\n', '', '1.	 Anak dapat menirukan bacaan Surah AL-Kafirun \r\n2.	Anak Anak dapat menunjukkan sikap empati dan kasih sayang kepada sesama (teman yang berperan jadi pasien) sebagai wujud syukur atas ciptaan Tuhan\r\n3.	Anak Anak memahami pentingnya membantu orang lain yang sedang mengalami kesulitan atau sakit.\r\n4.	Anak Anak dapat mengenal fungsi alat-alat kesehatan sederhana (stetoskop, termometer, plester).\r\n5.	Anak nak mampu menggunakan jemarinya untuk menempel plester, menggunting kertas, atau merakit alat dokter buatan.\r\n6.	Anak Anak dapat mengekspresikan imajinasinya melalui pembuatan karya kreatif (Tas Dokter atau Foto Rontgen).\r\n7.	Anak Anak mampu menghias dan mewarnai media kreatif sesuai dengan preferensi estetikanya sendiri.\r\n8.	Anak mampu bekerja sama dan berinteraksi dalam kegiatan bermain peran (roleplay) dokter-pasien.', 'menunggu', 'indikator masih belum terisi semuanya', NULL),
(43, 'Mei', 1, 12, 'Pekerjaan Ibadahku', 'KB-BA-TPA Restu 2 Malang', 'Fondasi usia 4 - 5 tahun', 'Bermain Peran', 'Pekerjaan Ibadahku', 'Aku Cinta Profesiku', '4 Hari', 'ada', 'ada', 'ada', 'ada', 'ada', 'disetujui', 'revisi', 'sudah'),
(44, 'Mei', 1, 10, 'Pekerjaaan Ibadahku', 'KB-BA-TPA Restu 2 Malang', 'Fondasi usia 4 - 5 tahun', 'Bermain Peran', 'Pekerjaaan Ibadahku', 'Aku Cita Profesiku', '4 Hari', '1.	DPL Keimanan dan Ketakwaan Terhadap Tuhan Yang Maha Esa: Dasar religiusitas.\r\n2.	DPL Kewargaan: Kesadaran sebagai bagian dari komunitas dan bangsa.\r\n3.	DPL Penalaran Kritis: Kemampuan berpikir mendalam.\r\n4.	DPL Kreativitas: Inovasi dalam pemecahan masalah\r\n5.	DPL Kolaborasi: Kemampuan bekerja sama.\r\n6.	DPL Kemandirian: Kemampuan belajar dan bertindak sendiri.\r\n7.	DPL Kesehatan: Kesehatan fisik dan mental.\r\n8.	DPL Komunikasi: Kemampuan berinteraksi secara efektif. ', '1.	Cinta Allah dan Rasulnya \r\n2.	Cinta Sesama Manusia\r\n3.	Cinta Sesama Manusia \r\n4.	Cinta Ilmu \r\n5.	Cinta Tanah Air \r\n', '1.  Insersi Nilai Keimanan : keimanan kepada Rasul dikembangkan melalui keteladanan sikap dan perilaku Nabi Muhammad SAW dalam bekerja dan bermuamalah.\r\n2.  Insersia Nilai Kemanusiaan dan sosial : anak belajar merasakan perasaan orang lain dengan merawat “pasien” saat bermain dokter dokteran\r\n3.Insersi Kerjasama dan berkolaborasi, mampu bekerjasama saat bermain peran dalam kelompok \r\n', '', '1.	 Anak dapat menirukan bacaan Surah AL-Kafirun \r\n2.	Anak Anak dapat menunjukkan sikap empati dan kasih sayang kepada sesama (teman yang berperan jadi pasien) sebagai wujud syukur atas ciptaan Tuhan\r\n3.	Anak Anak memahami pentingnya membantu orang lain yang sedang mengalami kesulitan atau sakit.\r\n4.	Anak Anak dapat mengenal fungsi alat-alat kesehatan sederhana (stetoskop, termometer, plester).\r\n5.	Anak nak mampu menggunakan jemarinya untuk menempel plester, menggunting kertas, atau merakit alat dokter buatan.\r\n6.	Anak Anak dapat mengekspresikan imajinasinya melalui pembuatan karya kreatif (Tas Dokter atau Foto Rontgen).\r\n7.	Anak Anak mampu menghias dan mewarnai media kreatif sesuai dengan preferensi estetikanya sendiri.\r\n8.	Anak mampu bekerja sama dan berinteraksi dalam kegiatan bermain peran (roleplay) dokter-pasien.\r\n', 'disetujui', 'masih ada yang kurang', NULL),
(45, 'Mei', 1, 6, 'Pekerjaan Ibadahku', 'KB-BA-TPA Restu 2 Malang', 'Fondasi usia 4 - 5 tahun', 'Bermain Peran ', 'Pekerjaan Ibadahku', 'Aku Cita Profesiku', '4 Hari', 'DPL Keimanan dan Ketaqwaan', 'Cinta Ilmu\r\nCinta Allah', 'Nilai Kemanusiaan dan Sosial', '', 'Menirukan bacaan Surat Al Taqwa', 'disetujui', 'masih ada kesalahan kata', 'sudah saya revisi bu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_rppm_kirim`
--

CREATE TABLE `tb_rppm_kirim` (
  `id_kirim` int NOT NULL,
  `id_rppm` int NOT NULL,
  `id_siswa` int NOT NULL,
  `sent_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_rppm_kirim`
--

INSERT INTO `tb_rppm_kirim` (`id_kirim`, `id_rppm`, `id_siswa`, `sent_at`) VALUES
(6, 38, 23, '2026-04-15 07:57:29'),
(7, 38, 24, '2026-04-15 07:57:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_siswa`
--

CREATE TABLE `tb_siswa` (
  `id` int NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `nama_panggilan` varchar(50) DEFAULT NULL,
  `nis` varchar(20) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date NOT NULL,
  `id_kelas` int DEFAULT NULL,
  `id_tahun_ajaran` int DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `nama_ayah` varchar(100) DEFAULT NULL,
  `strata_ayah` varchar(50) DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) DEFAULT NULL,
  `no_telp_ayah` varchar(20) DEFAULT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `strata_ibu` varchar(50) DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) DEFAULT NULL,
  `no_telp_ibu` varchar(20) DEFAULT NULL,
  `alamat` text,
  `status` enum('Aktif','Cuti','Lulus','Keluar') DEFAULT 'Aktif',
  `foto` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_siswa`
--

INSERT INTO `tb_siswa` (`id`, `nama_siswa`, `nama_panggilan`, `nis`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `id_kelas`, `id_tahun_ajaran`, `tahun_ajaran`, `nama_ayah`, `strata_ayah`, `pekerjaan_ayah`, `no_telp_ayah`, `nama_ibu`, `strata_ibu`, `pekerjaan_ibu`, `no_telp_ibu`, `alamat`, `status`, `foto`, `created_at`) VALUES
(1, 'Annira Tasbiha Hayya Wijaya', 'Nira', '1250016', 'Perempuan', 'Malang', '2021-04-21', 2, 1, '2023/2024', '', 'S2', 'Dosen', '087827274441', 'Luthfi Indana', 'S2', 'Dosen', '087870686414', 'Jl. Imam Sujono RT 02 RW 04', 'Aktif', 'adj_foto_1_1778062513.jpg', '2026-04-27 13:41:37'),
(2, 'Atharrazka Saqee Putra Sonatha', 'Azka', '1240002', 'Laki-laki', 'Malang', '2022-04-21', 2, 1, '2023/2024', 'Hendra Angga Sonatha', 'S1', 'Wiraswasta', '081231868424', 'Elly Mayangsari', 'S1', 'Wiraswasta', '081233438896', 'Green Orchid Residence Grande B-6', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(3, 'Eiliya Fauziah Rahmawati', 'Ei', '1240054', 'Perempuan', 'Malang', '2021-10-16', 2, 1, '2023/2024', 'Endy Sri Hartatnto', 'S1', 'PNS', '082233606644', 'Denik Ardinawati', 'S1', 'PNS', '082142927986', 'Perum Griya Sejahtera Permain B5', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(4, 'Fathan Athallah Shaquile Hadika', 'Fathan', '1250017', 'Laki-laki', 'Malang', '2022-02-02', 2, 1, '2023/2024', 'Muhammad Hadi', 'S1', 'Wiraswasta', '085234880200', 'Eni Pusdika Rahayu', 'S1', 'Wiraswasta', '085234880172', 'Jl. Kepiting No 14', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(5, 'Firantya Putri Hamizah', 'Ranty', '1250018', 'Perempuan', 'Ngawi', '2021-07-07', 2, 1, '2023/2024', 'Firdian Hamzah', 'S1', 'Pegawai Swasta', '085749612000', 'Devianty Intan  Perwitasari', 'S1', 'Pegawai Swasta', '085649152634', 'Perum. Graha Damar Kahuripan Blok G-06, Wagir', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(6, 'Galazeya Omera Nobelta', 'Lala', '1240007', 'Perempuan', 'Malang', '2021-09-09', 2, 1, '2023/2024', 'Okky Verizky Nobelta', 'S1', 'PNS', '085258442813', 'Calista Fredlina Irma Thahirah', 'S1', 'PNS', '082245489981', 'Jl. Bantaran Indah Blok H Kav 4', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(7, 'Gavin Arzanka Akhmad', 'Gavin', '1250019', 'Laki-laki', 'Malang', '2022-04-11', 2, 1, '2023/2024', 'Zabrang Akhmad Hamzah', 'SMA', 'Pegawai Swasta', '085337991099', 'Ulfi Nabila Aulinissa', 'SMA', 'Pegawai Swasta', '085337991099', 'Jl. Jombang 7 Malang', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(8, 'Hanna Almahira', 'Hanna', '1250020', 'Perempuan', 'Malang', '2022-02-08', 2, 1, '2023/2024', 'Muhammad Kholifatulloh', 'S1', 'Supervisor', '082232838181', 'Dea Melinda Putri', 'S1', 'Supervisor', '081259991427', 'Jl. Danau Tondano F4 - A12', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(9, 'Kalief Arkatama Hamdani', 'Kalief', '1250021', 'Laki-laki', 'Malang', '2021-11-21', 2, 1, '2023/2024', 'Hamdan Abyadhi', 'S1', 'Pegawai Swasta', '085755133422', 'Atika Permati Sari', 'S1', 'Pegawai Swasta', '085736085369', 'Jl. Sunan Muria VII No 18', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(10, 'Muhammad Arka Nazhief Al-Azmi', 'Arka', '1250022', 'Laki-laki', 'Malang', '2021-11-01', 2, 1, '2023/2024', 'Ahmad Ulul Azmi', 'S1', 'Pegawai Swasta', '081336837052', 'Desinta Fatia Rosyida', 'S1', 'Pegawai Swasta', '081283863492', 'Perum New Puri Kartika Asri F1-12', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(11, 'Raiqa Shareeza Yumna Mahiswara', 'Rara', '1250023', 'Perempuan', 'Malang', '2021-11-21', 2, 1, '2023/2024', 'Hidayat Adi Nugroho', 'S1', '', '081280004071', 'Reva Aulia Almira', 'S1', '', '081336712087', 'Jl. Sulfat Agung VII No 15', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(12, 'Rajendra Ziggy Ibrahim', 'Ziggy', '1250024', 'Laki-laki', 'Malang', '2021-04-02', 2, 1, '2023/2024', 'Robianto', 'D3', 'Wiraswasta', '081233566972', 'Cici Dwi Ayuningtyas', 'D3', 'Wiraswasta', '081233673736', 'The Oz HF 16, Dau', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(13, 'Alzata Giandra Saira', 'Alza', '1250026', 'Perempuan', 'Kutai Timur', '2022-04-04', 6, 1, '2023/2024', 'Faizal Liestyandhi', 'S1', 'Dokter gigi', '085732996536', 'Diah Paramitha Wahyuningtyas', 'S1', 'Dokter gigi', '085330703209', 'Tidar Villa Estate Blok AE-8', 'Aktif', 'adj_13_1778205077.jpg', '2026-04-27 13:41:37'),
(14, 'Damar Nailul Kafi', 'Kafi', '1250027', 'Laki-laki', 'Malang', '2021-04-16', 6, 1, '2023/2024', 'Gita Adi Tamtama', 'S1', 'Wiraswasta', '081999647416', 'Wifka Rahma Syauki', 'S1', 'Wiraswasta', '08121728869', 'Griya Shanta E-210', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(15, 'Elmerenver Radanka Junelyond', 'EL', '1250028', 'Laki-laki', 'Malang', '2022-06-18', 6, 1, '2023/2024', 'Ryan Febrianto Sofyana Hidayat', 'S1', 'PNS', '082144599408', 'Firsthiyana Kharismatika Adie Jelita', 'S1', 'PNS', '081234579739', 'Perum Pesona Bukirsari D No. 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(16, 'Elzio Ibramsyah Muhammad', 'Jio', '1250029', 'Laki-laki', 'Malang', '2021-05-05', 6, 1, '2023/2024', 'Hudan Eka Rosyadi', 'S2', 'Dosen', '081392389995', 'Karina Fedela Putri', 'S2', 'Dosen', '081336285775', 'Jl. Danau Bratan Timur VII/G-15', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(17, 'Faeyza Gaffy Mukminin', 'Eyza', '1240005', 'Laki-laki', 'Madiun', '2021-09-05', 6, 1, '2023/2024', 'Az Zumar Mukminin', 'S1', 'Pegawai wasta', '082142410406', 'Yunita Deby Indrawaty', 'S1', 'Pegawai wasta', '082210234640', 'Perum Grand Aleena J-9', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(18, 'Farla Ghania Farvasha', 'Farla', '1240006', 'Perempuan', 'Malang', '2022-01-01', 6, 1, '2023/2024', 'Fajar Maulana Raharjo', 'S1', 'Dokter', '085655591011', 'Vashti Talitha Chairissy', 'S1', 'Dokter', '085655509948', 'Jl. Bendungan Sigura-gura V No 12C', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(19, 'Haizan Kenzo Farezel Nugraha', 'Farezel', '1250030', 'Laki-laki', 'Malang', '2022-01-02', 6, 1, '2023/2024', 'Setya Sukma Nugraha', 'S1', 'Wiraswasta', '081331857054', 'Dewi Nofiyanti', 'S1', 'Wiraswasta', '082143161686', 'Jl. Ulil Abshok No 2, Dau', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(20, 'Lakshararas Noura Bestari', 'Nora', '1250031', 'Perempuan', 'Malang', '2021-09-23', 6, 1, '2023/2024', 'Ragil Sulistya', 'S1', 'Pegawai Swasta', '085655655362', 'Novita Wulaning Ari', 'S1', 'Pegawai Swasta', '085749155711', 'Perum Teluk Bayur Utama Residence Kav-E3', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(21, 'Muhammad Fabian Akbar', 'Bian', '1240009', 'Laki-laki', 'Malang', '2021-03-04', 6, 1, '2023/2024', 'Muhamad Akbar Hisnantio', 'S1', 'Pegawai Swasta', '081333186411', 'Anandini Fatma Arfiyanti', 'S1', 'Pegawai Swasta', '08113646435', 'Graha Merjosari Asri Cluster Melati Kav 27', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(22, 'Naufal Alfarizqi Prasetyo', 'Naufal', '1250032', 'Laki-laki', 'Malang', '2021-12-19', 6, 1, '2023/2024', 'Esti Teguh Prasetyo', 'D3', 'Wiraswasta', '085648484712', 'Nungky Kusumaningtyas', 'D3', 'Wiraswasta', '085649506868', 'Jl. Puri Bantaran Barat 4 Kav 13', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(23, 'Nuroini Balqis Ufaira', 'Rani', '1250033', 'Perempuan', 'Malang', '2021-06-01', 6, 1, '2023/2024', 'Nurul Fahmi Faris', 'S1', 'Wiraswasta', '085733324775', 'Nurul Hasanah', 'S1', 'Wiraswasta', '085733324773', 'Jl. Raya Klampok Kucur No 4', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(24, 'Shakayla Asheeqa Kurniawan', 'Kayla', '1250034', 'Perempuan', 'Malang', '2021-12-11', 6, 1, '2023/2024', 'Aditya Eka Kurniawan', 'SMA', 'Pegawai Swasta', '087756280663', 'Nur Isyana Rizkiarti', 'SMA', 'Pegawai Swasta', '082231999902', 'Jl. Tanjung Putra Yudah V No 21', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(25, 'Sheza Almahyra Shanum', 'Sheza', '1250035', 'Perempuan', 'Malang', '2021-10-13', 6, 1, '2023/2024', 'Taufik Prasetyo Hidayat', 'S1', 'Wirausaha', '082331206300', 'Fatmawati', 'S1', 'Wirausaha', '082234172462', 'Jl. Tirtagangga No 22A', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(26, 'Anindya Chariva Elmedina', 'Anin', '1250037', 'Perempuan', 'Malang', '2022-02-22', 5, 1, '2023/2024', 'Rifqi Priambodo Nugroho', 'SMK', 'Karyawan Swasta', '08122253357', 'Wahyuningtyas', 'SMK', 'Karyawan Swasta', '081233477277', 'Villa Bukit Tidar C1 No 306', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(27, 'Arcellio Althaf Nurdhani', 'Arcel', '1250038', 'Laki-laki', 'Malang', '2022-02-02', 5, 1, '2023/2024', 'Abdul Wahhab Nurdhani', 'D3', 'Pegawai Swasta', '081333800688', 'Ajeng Cahyaning Wahyundari', 'D3', 'Pegawai Swasta', '081334822677', 'Jl. Candi Sari IV No 9', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(28, 'Arsyfa Rizky Nadhira Putri', 'Cipa', '1240001', 'Perempuan', 'Malang', '2021-08-14', 5, 1, '2023/2024', 'Aris Srinoto', 'SMA', 'TNI', '082143095881', 'Nungky Widya Damayanti', 'SMA', 'TNI', '082143186017', 'Springhill Garden Jl. Gerbera No 8', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(29, 'Baiq Arlula Nadhira Syaquila', 'Arlula', '1250039', 'Perempuan', 'Mataram', '2022-01-22', 5, 1, '2023/2024', 'Lalu Gilang Priatna', 'S1', 'BUMN', '082340043388', 'Artadrinia Zikrul Laeli', 'S1', 'BUMN', '081907369344', 'Perum Grand Mahsyur City No 14. Jl. Pelabuhan Bakahuni', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(30, 'Daira Alma Talesha', 'Alma', '1240055', 'Perempuan', 'Surabaya', '2022-06-14', 5, 1, '2023/2024', 'Muhammad Insan Tarigan', 'S2', 'Dosen', '081273116200', 'Raisha Hafandi', 'S2', 'Dosen', '081232648162', 'Perum. Green Orchid Cluster Venosa Blok B-30', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(31, 'Eshan Altair Rayyan Putra Nico', 'Eshan', '1240004', 'Laki-laki', 'Malang', '2021-05-17', 5, 1, '2023/2024', 'Nico Arista Nanda', 'S1', 'Teller', '', 'Krisdiyana', 'S1', 'Teller', '081335000087', 'Jl. Simp. Candi panggung No 62', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(32, 'Galenia Humaira Wibisono', 'Galen', '1250040', 'Perempuan', 'Malang', '2022-01-24', 5, 1, '2023/2024', 'Donny Septian Wibisono', 'S2', 'Dokter Perusahaan', '081132007575', 'Ayu Pradita Imansari', 'S2', 'Dokter Perusahaan', '082245493797', 'Jl. Candi Mendut Selatan II No 18', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(33, 'Ganendra Cakrawangsa Kusuma Wijaya', 'Aga', '1250041', 'Laki-laki', 'Malang', '2022-05-01', 5, 1, '2023/2024', 'Endra Purnama Wijaya', 'D3', 'Wiraswasta', '081330729464', 'Florentina Indun Indriana', 'D3', 'Wiraswasta', '081330539625', 'Jl. Danau Puso I G2/D 17', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(34, 'Garwita Shanum Mahiswari', 'Shanum', '1250042', 'Perempuan', 'Malang', '2022-01-08', 5, 1, '2023/2024', 'Bryyan Adityanto Pratama', 'D4', 'PNS', '085749599917', 'Lita Aristianti', 'D4', 'PNS', '082245497847', 'Arumba Indah Residence Kav 10', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(35, 'Griffin Cavero Putra Dearangga', 'Vero', '1240008', 'Laki-laki', 'Jombang', '2022-01-12', 5, 1, '2023/2024', 'Thomas Angga Ishartanto', 'S1', 'TNI', '082242055436', 'Dearlis Dwi Kusumaningtias', 'S1', 'TNI', '087776666674', 'Jl. Untung Suropati Selatan No 1', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(36, 'Haziq Abian Shaquille Laksana', 'Haziq', '1250043', 'Laki-laki', 'Tuban', '2021-05-28', 5, 1, '2023/2024', 'Nanang Slamet Laksono', 'SMK', 'Satpam', '085704603080', 'Puspita Dewi', 'SMK', 'Satpam', '082264350063', 'Bunut, Tunjungtirto No 53', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(37, 'Mohammad Fawwaz Al Faraby', 'Fawwaz', '1250044', 'Laki-laki', 'Banyuwangi', '2022-03-27', 5, 1, '2023/2024', 'Mohammad Alif Azizi', 'S1', 'Dokter', '085749745911', 'Yulanda Fitriana', 'S1', 'Dokter', '081934647085', 'Villa Bukit Tidar Blok E3 No 202', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(38, 'Muhammad Zafran Arrahman', 'Zafran', '1250045', 'Laki-laki', 'Malang', '2022-04-20', 5, 1, '2023/2024', 'Reyhan Andika Firdausi', 'S2', 'Dosen', '085711866748', 'Rakhmawati Diyana', 'S2', 'Dosen', '085736018117', 'Jl. Kembang Kertas No 25', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(39, 'Namira Ariadevanya', 'Namnam', '1250046', 'Perempuan', 'Ponorogo', '2022-07-05', 5, 1, '2023/2024', 'Pangestu Ari Wibowo', 'D3', 'BUMN', '085735808387', 'Kurnia Fidyastria', 'D3', 'BUMN', '085646643736', 'Jawaraland A-60, Karangploso', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(40, 'Aisyah Nayla Adeera', 'Adeera', '250001', 'Perempuan', 'Malang', '2020-09-20', 3, 1, '2023/2024', 'Affan Gaffar Hartama', 'S1', 'Karyawan Swasta', '085646962065', 'Kurnia Puji Rahayu', 'S1', 'Karyawan Swasta', '082245773560', 'Jl. Hamid Rusdi K-144', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(41, 'Anaya Arinda Ayunindia', 'Anaya', '250002', 'Perempuan', 'Malang', '2021-03-28', 3, 1, '2023/2024', 'Arieffianto', 'SMA', 'Pegawai Swasta', '08113030230', 'Ananda Ema Trisiwi', 'SMA', 'Pegawai Swasta', '08123327001', 'Jl. Simpang Sulfat Utara 9 No 37', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(42, 'Aquila Hana Asshafura', 'Aura', '250003', 'Perempuan', 'Mataram', '2021-01-05', 3, 1, '2023/2024', 'Ahmad Hamzah', 'D3', 'PNS', '082245111026', 'Bunga Kartika Rakhmawati', 'D3', 'PNS', '082218388816', 'Jl. Candi Mendut Selatan V No 6', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(43, 'Arkana Rashid Rizqillah', 'Rashid', '250004', 'Laki-laki', 'Malang', '2021-05-20', 3, 1, '2023/2024', 'Totok Candra Dianto', 'SMA', 'TNI', '08121734599', 'Yuni Fajarwati', 'SMA', 'TNI', '082141792998', 'Jl. Cianjur No 2A', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(44, 'Arshaka Aqmar Arrasyid', 'Shaka', '250005', 'Laki-laki', 'Malang', '2020-11-26', 3, 1, '2023/2024', 'Yuniar Ardy Santoso', 'S1', 'Dokter PNS', '085655655324', 'Vony Safitri Yusmarina', 'S1', 'Dokter PNS', '085940976246', 'Jalan Mawar I No 5', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(45, 'Arya Munif Wahyu Agung', 'Arya', '250006', 'Laki-laki', 'Malang', '2021-05-04', 3, 1, '2023/2024', 'Agung Nugroho Luthfi Imam Fahrudi', 'S3', 'Dosen', '082151024473', 'Nanik Wahyuningtiyas', 'S3', 'Dosen', '081359228747', 'Jl. Kurmo No. 12', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(46, 'Azka Azkiya Nisa', 'Azka', '250007', 'Perempuan', 'Malang', '2021-01-08', 3, 1, '2023/2024', 'Mochamad Aswin Bahry', 'SMA', 'Wiraswasta', '085258483838', 'Metta Dwi Nurandarani', 'SMA', 'Wiraswasta', '081331210083', 'Jl. Taman Wilis No 5', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(47, 'Azkairo Reiga Hariso', 'Kairo', '250008', 'Laki-laki', 'Malang', '2020-11-24', 3, 1, '2023/2024', 'Rendy Putra Setyawan', 'S2', 'Wiraswasta', '08117027027', 'Dita Aprilyana Wangling', 'S2', 'Wiraswasta', '085179936003', 'Jl. Kaliurang No 42', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(48, 'Azzahra Gantari Priadmaja', 'Ara', '250009', 'Perempuan', 'Malang', '2020-10-24', 3, 1, '2023/2024', 'Achmad Arief Priadmaja', 'SMA', 'Wiraswasta', '082232399762', 'Audina Resitasari', 'SMA', 'Wiraswasta', '085233497373', 'Jl. Mayjen Panjaitan V No 69', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(49, 'Ceisya Elvina Azzahra Ikhsan', 'Ceisya', '250010', 'Perempuan', 'Pasuruan', '2021-07-14', 3, 1, '2023/2024', 'Ikhsan Maksum', 'S2', 'Dosen', '085729112629', 'Nur Laili Fikriah', 'S2', 'Dosen', '085736176033', 'Perum VBT Blok A1-157', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(50, 'Deirya Ruby Alfananda', 'Dei', '250011', 'Perempuan', 'Palembang', '2021-01-07', 3, 1, '2023/2024', 'Ahmad Falah Alfananda', 'S1', 'BUMN', '085852379356', 'Rahma Lytfiana Yaktiani', 'S1', 'BUMN', '082112689211', 'Jl. Rawisari Gang 4 No 15', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(51, 'Evano Brilliant Hamonangan', 'Vano', '250012', 'Laki-laki', 'Malang', '2020-07-19', 3, 1, '2023/2024', 'Iwan Roelyanto', 'S1', 'Guru', '081252474685', 'Kurniawati', 'S1', 'Guru', '085259827263', 'Jl. Brigjen Slamet Riadi IX No 220', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(52, 'Fairel Arka Rizaldi', 'EL', '250013', 'Laki-laki', 'Malang', '2021-03-14', 3, 1, '2023/2024', 'Yoga Tririzaldi', 'S2', 'Karyawan Swasta', '08127871507', 'Devvy Alifia Putri', 'S2', 'Karyawan Swasta', '081216006514', 'Jl. Taman Sulfat XIII No 5', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(53, 'Fatma Zahira Naura Ramadhani', 'Farah', '250014', 'Perempuan', 'Probolinggo', '2020-04-28', 3, 1, '2023/2024', 'Saka Rizky Bharata', 'D3', 'Pegawai BUMN', '08113784222', 'Nururs Sa\'adah Fitriyah', 'D3', 'Pegawai BUMN', '082139414691', 'Perum Grand Arumba Blok A No 11', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(54, 'Kayana Stradivari Naladhipa', 'Nana', '240044', 'Perempuan', 'Tulungagung', '2020-05-27', 3, 1, '2023/2024', 'Mahardika Septyo Aji Putra Garini', 'S1', 'Pegawai Swasta', '', 'Nerissa Prastika Febri Kayanti', 'S1', 'Pegawai Swasta', '082234626360', 'Perum. Puri Kencana Wagir', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(55, 'Lintang Almira Nayya', 'Lintang', '250015', 'Perempuan', 'Malang', '2020-11-25', 3, 1, '2023/2024', 'Andika Widiarsa', 'S1', 'BUMN', '081217561654', 'Rizki Sukmawardani', 'S1', 'BUMN', '08170510098', 'Rajasa Residance D/ 1', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(56, 'Muhammad Arkana Arsyanendra', 'Arkana', '250016', 'Laki-laki', 'Malang', '2020-09-24', 3, 1, '2023/2024', 'Mochammad Syahrul Mubarok', 'S1', 'Karyawan', '081332207147', 'Adinda Galuh Angkitalaksmi', 'S1', 'Karyawan', '081333153923', 'Jl. Megamendung No 26', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(57, 'Rania Nadhira Sulistyono', 'Rania', '250017', 'Perempuan', 'Malang', '2021-05-16', 3, 1, '2023/2024', 'Setyo Wahyu Sulistyono', 'S2', 'Dosen', '085234116578', 'Rima Ayu Anggraini', 'S2', 'Dosen', '081336488341', 'Pondok Blimbing Indah Blok K6 No 6-7', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(58, 'Sikha Hafidzah Khinurisa', 'Hafidzah', '250018', 'Perempuan', 'Kediri', '2021-05-16', 3, 1, '2023/2024', 'Mukhammad Solikhin', 'S2', 'Dosen', '082228277662', 'Dilla Aprinurisa', 'S2', 'Dosen', '081233360442', 'Citra Kayane Residence D-20, Jl. Angkawijaya', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(59, 'Tisha Kirana Mahardhika', 'Tisha', '250019', 'Perempuan', 'Malang', '2020-11-15', 3, 1, '2023/2024', 'Chandra Mahardhika', 'S2', 'Pegawai Swasta', '081233993341', 'Febriana Putri Asih Valentine', 'S2', 'Pegawai Swasta', '081231261488', 'Jl. Ranakah Q-9 Tidar Permai', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(60, 'Abqura Cheryl Andinata Aileen', 'Aileen', '250020', 'Perempuan', 'Malang', '2020-11-30', 4, 1, '2023/2024', 'Andika Bagus Nur Rahma Putra', 'S2', 'Dosen', '085200004743', 'Anita Dwi Rahmawati', 'S2', 'Dosen', '085235367411', 'Perum Tidar View Kav 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(61, 'Ahilla Sakhiyya Irfan', 'Ahilla', '250021', 'Perempuan', 'Malang', '2020-09-10', 4, 1, '2023/2024', 'M. Irfan Khoiru Na\'im', 'S2', 'Karyawan', '085855005707', 'Maslihatul Bisriyah', 'S2', 'Karyawan', '085736373779', 'Puri Wana Lestari Blok B9/5', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(62, 'Aisyah Maulidya Putri Megantara', 'Aisyah', '250022', 'Perempuan', 'Malang', '2020-11-04', 4, 1, '2023/2024', 'Doni Kuntoro', 'D3', 'Pegawai Swasta', '081803848515', 'Mega Shinta Oktavia', 'D3', 'Pegawai Swasta', '081938082698', 'Jl. Kemantren II No 19B Gang salam 6', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(63, 'Albirru Syazani', 'Birru', '250023', 'Perempuan', 'Malang', '2020-10-10', 4, 1, '2023/2024', 'Ardianto Rully Pratama', 'S1', 'Pegawai Swasta', '082132179370', 'Sachchara Mundzir', 'S1', 'Pegawai Swasta', '08113219831', 'Jl. Raya Candi III/468', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(64, 'Aleena Nareswari Hartono', 'Aleena', '250024', 'Perempuan', 'Surabaya', '2020-01-22', 4, 1, '2023/2024', 'Miliardi Ardianto Hartono', 'S1', 'Swasta', '08974731611', 'Eko Kurniawati', 'S1', 'Swasta', '085101723707', 'Perum Citra Garden 6H 11 No 16', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(65, 'Almahyra Fauzia Rizqillah', 'Almahyra', '250025', 'Perempuan', 'Malang', '2021-05-20', 4, 1, '2023/2024', 'Totok Candra Dianto', 'SMA', 'TNI', '08121734599', 'Yuni Fajarwati', 'SMA', 'TNI', '082141792998', 'Jl. Cianjur No 2A', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(66, 'Bastna Anahita Faranisa', 'Bastna', '240061', 'Perempuan', 'Tulungagung', '2020-07-17', 4, 1, '2023/2024', 'Mustahar Ali Wardana', 'S3', 'Guru', '08563216431', 'Hastuti Indasari', 'S3', 'Guru', '085746592500', 'Jl. Bandung No 7', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(67, 'Delia Alisha Mecca Paundra', 'Delia', '250026', 'Perempuan', 'Malang', '2020-12-26', 4, 1, '2023/2024', 'Redha Paundra Laksono Putro', 'S1', 'Wiraswasta', '081333421481', 'Desi Aprilia Haniati', 'S1', 'Wiraswasta', '081336656891', 'Perum Citra Raya Blok C71', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(68, 'Guinandra Abqary Refkytama', 'Guin', '250027', 'Laki-laki', 'Malang', '2020-03-19', 4, 1, '2023/2024', 'Galih Styo Refangga', 'S2', 'Dosen', '081217391796', 'Lucky Nur Rosida', 'S2', 'Dosen', '081334714514', 'Graha Dewata Blok Kota M5-C', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(69, 'Jevier Oshe Adxaja', 'Jeje', '250028', 'Laki-laki', 'Malang', '2021-05-05', 4, 1, '2023/2024', 'Danny Iswahyudi', 'S1', 'PNS', '08113777321', 'Rr. Ayu Dewayani', 'S1', 'PNS', '08113333384', 'Jl. Arut No 3', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(70, 'Luqman Farid Nahdi', 'Luqman', '250029', 'Laki-laki', 'Malang', '2020-10-28', 4, 1, '2023/2024', 'Farid', 'D3', 'Karyawan Swasta', '081333473211', 'Apriliyah Sari', 'D3', 'Karyawan Swasta', '082234192060', 'Jl. MT Haryono XVII No 22', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(71, 'Michayla Maeswara Putri Pamungkas', 'Michi', '250030', 'Perempuan', 'Malang', '2021-05-03', 4, 1, '2023/2024', 'Dimas Andika Pamungkas', 'S1', 'Wiraswasta', '085330150800', 'Shellina Margi Rahayu', 'S1', 'Wiraswasta', '085161485584', 'Simp. Sulfat Selatan Gg. Kolam Renang No. 1-AX', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(72, 'Nahrasiyah Ayana Argatsani', 'Nahra', '250031', 'Perempuan', 'Malang.', '2020-02-08', 4, 1, '2023/2024', 'Risa Ekadita', 'SMA', 'Swasta', '085604908658', 'Berta Darinawati Pramitari', 'SMA', 'Swasta', '081348010268', 'Jl. Klampok Kasri II C 5-26', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(73, 'Narendra Byakta Azka Girdhan', 'Girdhan', '250032', 'Laki-laki', 'Malang', '2020-12-24', 4, 1, '2023/2024', 'Iim Firgiawan Listianto', 'D4', 'Pegawai Swasta', '081234670695', 'Mariana Romadhani', 'D4', 'Pegawai Swasta', '081233947811', 'Jl. Kaluta No 28', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(74, 'Praksaghani Mateen Ashkan Sasongko', 'Praksa', '250033', 'Laki-laki', 'Malang', '2020-09-06', 4, 1, '2023/2024', 'Muhammad Gagas Sasongko', 'S1', 'Dokter', '081249686878', 'Prajnamita Manindhya El Farah', 'S1', 'Dokter', '081216501450', 'Jl. Bogenvile No 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(75, 'Qaireen Ghania Alesha', 'Qaireen', '250034', 'Perempuan', 'Malang', '2020-10-01', 4, 1, '2023/2024', 'Rendy Krisnanto Pratama', 'S1', 'Karyawan Swasta', '081331889987', 'Quina Asrin Muslimah', 'S1', 'Karyawan Swasta', '081232239099', 'Perum. Baiti Jannati Kav B3, Dau', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(76, 'Rafidan Qiyas Calixto', 'Calixto', '250035', 'Laki-laki', 'Malang', '2020-04-03', 4, 1, '2023/2024', 'Nanang Aji Hermanto', 'S1', 'BUMN', '085117087771', 'Cici Ulandari', 'S1', 'BUMN', '081386428616', 'Jl. Raya Candi VI C', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(77, 'Rayhana Naura Jannata', 'Rena', '250036', 'Perempuan', 'Malang', '2020-12-25', 4, 1, '2023/2024', 'Randy Cahya Wihandika', 'S2', 'Dosen', '082131251122', 'Kartika Dian Lestari', 'S2', 'Dosen', '081217993149', 'Jl. Titan Asri VII/E-36', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(78, 'Sudais Ahmad Al Jaber Sajidin', 'Sudais', '250037', 'Laki-laki', 'Malang', '2021-06-14', 4, 1, '2023/2024', 'Syahrul Sajidin', 'S2', 'Dosen', '08113660608', 'Shinta Puspita Sari', 'S2', 'Dosen', '082237232499', 'Perum Graha Mulia Blok N 11', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(79, 'Zea Ceffky Shaqueena', 'Zea', '250038', 'Perempuan', 'Malang', '2020-11-18', 4, 1, '2023/2024', 'Fathoni Aros Tanceffa', 'S1', 'Pegawai Swasta', '', 'Lucky Novarina Putri Subandi', 'S1', 'Pegawai Swasta', '087855008381', 'Jl. Bend. Sutami No 7', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(80, 'Abubakr Syafiq Kasyafani', 'Abu', '250039', 'Laki-laki', 'Malang', '2021-04-12', 7, 1, '2023/2024', 'Mochammad Zainal Arifin', 'S1', 'Swasta', '082257298049', 'Natasa Talina Mahmud', 'S1', 'Swasta', '081259978557', 'Jl. Hamid Rusdi IIB No 86', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(81, 'Ainaya Qaireen Pinasthika', 'Naya', '250040', 'Perempuan', 'Malang', '2020-11-08', 7, 1, '2023/2024', 'Rifqi Ryandi Dwi Ananto', 'S2', 'Pegawai', '0895348000300', 'Avit Vidya Ningsih', 'S2', 'Pegawai', '082264070500', 'Perum Graha Swarna Residence A12', 'Aktif', 'default.jpg', '2026-04-27 13:41:37'),
(82, 'Aisyah Gistara Azkadina Kurniawan', 'Aisyah', '250041', 'Perempuan', 'Malang', '2020-06-24', 7, 1, '2023/2024', 'Meigi Kurniawan Isnaini', 'S1', 'Pegawai  Swasta', '081841775696', 'Reny Oktavia Sutrisno', 'S1', 'Pegawai  Swasta', '082139732661', 'Perum VBT Blok A5 No 65', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(83, 'Alisha Kirana Mahestri Bestari', 'Alisha', '250042', 'Perempuan', 'Malang', '2021-05-07', 7, 1, '2023/2024', 'Didit Agus Setiawan', 'S1', 'TNI AD', '081230119095', 'Verawati Nurviana Sutrisno', 'S1', 'TNI AD', '082232998202', 'Jl. Hamid Rusdi 40 Dsn. Madyorenggo', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(84, 'Almira Sakhiya Andriyansyah', 'Sakhiya', '250043', 'Perempuan', 'Malang', '2020-12-03', 7, 1, '2023/2024', 'M. Fahrudin Andriyansyah', 'S2', 'Dosen', '081554633373', 'Dwi Endah Lestari', 'S2', 'Dosen', '081332201365', 'Jl. Watugilang 17A', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(85, 'Calluella Ariana Maha Putrie', 'Iyya', '250044', 'Perempuan', 'Malang', '2020-05-02', 7, 1, '2023/2024', 'Rovi', 'SMA', 'Wiraswasta', '081393393375', 'Fitria Amalia Dewi', 'SMA', 'Wiraswasta', '085234000212', 'Perum Alam Sari . Jl. Joyoagung C-14', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(86, 'Fathian Malik Al Zhafran', 'Zhafran', '250045', 'Laki-laki', 'Malang', '2021-02-09', 7, 1, '2023/2024', 'Iful Arifin', 'S1', 'Pegawai Swasta', '087859526326', 'Vivien Fadilla Srierliyono Putri', 'S1', 'Pegawai Swasta', '081233661897', 'Jl. Lembayung VII Perum Margasip Indah No 36', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(87, 'Ghiyyaatsun Gamila Ghauts', 'Ghiyyaa', '250046', 'Perempuan', 'Bondowoso', '2020-09-25', 7, 1, '2023/2024', 'Muhammad Juliansyah', 'S2', 'Wiraswasta', '085791288447', 'Endah Kamila Mas\'udah', 'S2', 'Wiraswasta', '085746857344', 'Jl. Bendungan Sigura-gura Barat IV No 6C', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(88, 'Ibrahim Arshad Kafabih', 'Baim', '250047', 'Laki-laki', 'Blitar', '2021-03-26', 7, 1, '2023/2024', 'Firdaus Kafabih', 'S2', 'Notaris', '081233228173', 'Sovi Savira Miftah', 'S2', 'Notaris', '085259846060', 'Jl. Tirtasari Raya III No 16', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(89, 'Irsyad Albifardzan Ergiono', 'Irsyad', '250048', 'Laki-laki', 'Indiana', '2020-11-14', 7, 1, '2023/2024', 'Muhammad Nurwegiono', 'S2', 'Pegawai Swasta', '08113622023', 'Ummu Ditya Ergiono', 'S2', 'Pegawai Swasta', '08125555525', 'Perum Grand Permata Jingga 5th Avenue No 46', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(90, 'Muhammad Sirojuddin Mukti', 'Siroj', '250049', 'Laki-laki', 'Malang', '2021-01-07', 7, 1, '2023/2024', 'Bayu Tri Prasetio Mukti', 'S2', 'PNS', '082155670979', 'Yurdhika Insia', 'S2', 'PNS', '082155671656', 'Pondok Blimbing Indah D5 No 23', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(91, 'Nafisha Azkiya Budi Satriana', 'Nafisha', '250050', 'Perempuan', 'Malang', '2020-11-11', 7, 1, '2023/2024', 'Tahta Juang Budi Satriana', 'SMA', 'Polri', '082257360777', 'Rohma Widowati', 'SMA', 'Polri', '082232377677', 'Riverside Blok D-328 Blimbing', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(92, 'Naura Azkadina Putri Yanuar', 'Naura', '250051', 'Perempuan', 'Malang', '2020-01-15', 7, 1, '2023/2024', 'Moch Yanuar Noor Khalik', 'D4', 'Wiraswasta', '081230761576', 'Ajeng Handayani', 'D4', 'Wiraswasta', '081231354022', 'Jl. Cianjur I No 25', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(93, 'Ryo Ammar Setyawan', 'Ryo', '250052', 'Laki-laki', 'Malang', '2021-04-22', 7, 1, '2023/2024', 'Ryan Robby Setyawan', 'S1', 'Wiraswasta', '081234620920', 'Rose Melanie', 'S1', 'Wiraswasta', '081282702302', 'Jl. Sunan Muria 6 No 24', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(94, 'Saqeenarava Celia Aara', 'Aara', '250053', 'Perempuan', 'Malang', '2021-02-21', 7, 1, '2023/2024', 'Anggoro Nayu Krisnowo', 'S1', 'Perawat', '085815351469', 'Rachmadea Ajeng Tresnani', 'S1', 'Perawat', '081931528699', 'Jl. Mayjen Panjaitan No. 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(95, 'Shireen Maheera Afsha', 'Shireen', '250054', 'Perempuan', 'Malang', '2021-02-08', 7, 1, '2023/2024', 'Achmad Zulkifli', 'S1', 'Pegawai Swasta', '', 'Anita Abdillah', 'S1', 'Pegawai Swasta', '081333319435', 'Perum The Oz Blok HA-34', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(96, 'Talia Marsha Yudhistira', 'Aca', '250055', 'Perempuan', 'Malang', '2021-05-29', 7, 1, '2023/2024', 'Rheza Varianto Yudhistira', 'S1', 'Wiraswasta', '08113662212', 'Maisari', 'S1', 'Wiraswasta', '081235361507', 'Green Living Residence 1F Blok masjid Muhiddin', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(97, 'Tanaya Rumaisha', 'Rumi', '250056', 'Perempuan', 'Malang', '2021-04-07', 7, 1, '2023/2024', 'Zakaria Saxon Kurnia', 'S1', 'BUMN', '081357676506', 'Sanita Dhakirah', 'S1', 'BUMN', '081292817477', 'Perum Tiara Garden C7', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(98, 'Tazkia Aqilah Febriana', 'Azki', '250057', 'Perempuan', 'Malang', '2021-02-01', 7, 1, '2023/2024', 'Eko Yuniar Wijiatmoko', 'S1', 'BUMN', '082231116565', 'Fitri Annisa', 'S1', 'BUMN', '081945311175', 'Jl. Mertojoyo P 20', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(99, 'Viona Mahardika', 'Viona', '250058', 'Perempuan', 'Malang', '2020-06-15', 7, 1, '2023/2024', 'Mahardika', 'D3', 'Pegawai Swasta', '085645146069', 'Uswatun Khasanah', 'D3', 'Pegawai Swasta', '085815252203', 'Jl. Gempol No 10', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(100, 'Aghnia Alesha Azis', 'Aghnia', '250059', 'Perempuan', 'Malang', '2021-03-18', 8, 1, '2023/2024', 'Ghufron Abdul Azis', 'S1', 'Pegawai Swasta', '', 'Rizky Fitri Fauzia', 'S1', 'Pegawai Swasta', '082230535125', 'Perum Riverside Blok E-381', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(101, 'Almahyra Chyara Nafeeza', 'Hyra', '250060', 'Perempuan', 'Malang', '2020-09-18', 8, 1, '2023/2024', 'Arghya Wicaksana', 'S1', 'Dokter', '082234257023', 'An Nisaa\' Novrizka Sari', 'S1', 'Dokter', '08128861989', 'Jl. Bunga Truli No 15A', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(102, 'Arka Zayn Lazuardi Asadel', 'Arka', '250061', 'Laki-laki', 'Malang', '2020-09-21', 8, 1, '2023/2024', 'Mujianto', 'S1', 'Polisi', '081333104555', 'Amalia Dwi Arfiani', 'S1', 'Polisi', '085655618838', 'Jl. Kebon Jeruk V No 9', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(103, 'Ashilah Keiva Salama', 'Ashilah', '250062', 'Perempuan', 'Malang', '2020-08-18', 8, 1, '2023/2024', 'Rusydi Salam', 'S1', 'Guru', '082330047168', 'Cynthia Ramadhani', 'S1', 'Guru', '081259029486', 'Jl. Pandowo No 126', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(104, 'Azqilla Laiba Sezen', 'Asqi', '250063', 'Perempuan', 'Ponorogo', '2020-11-14', 8, 1, '2023/2024', 'Hedi Pamungkas', 'D3', 'Pegawai Swasta', '085892881220', 'Widya Multisari', 'D3', 'Pegawai Swasta', '081913418141', 'Perum Grand Samawa A20', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(105, 'Barra Assyauqi Ellandra', 'Barra', '250064', 'Laki-laki', 'Batu', '2020-09-03', 8, 1, '2023/2024', 'Candra Rahma Wijaya Putra', 'S2', 'Dosen', '081332764856', 'Ellya Evy Tyaswati', 'S2', 'Dosen', '', 'Panorama Garden R26, Wagir', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(106, 'Eunoia Zayyana Serein Yudha Permana', 'Serein', '250065', 'Perempuan', 'Malang', '2021-02-16', 8, 1, '2023/2024', 'Reza Mahendra Yudha Permana', 'S2', 'PPPK', '085648482286', 'Zilly Zenianti Zandriana', 'S2', 'PPPK', '085655506621', 'Jl. Yos Sudarso 31 Lawang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(107, 'Fayzel Mudzaffar Yusda', 'Azel', '250066', 'Laki-laki', 'Malang', '2020-01-30', 8, 1, '2023/2024', 'M. Yusda Asmorokondi', 'S2', 'Wiraswasta', '', 'Linda Seprillina', 'S2', 'Wiraswasta', '081331708811', 'Jl. Joyo Suko Timur Gang II No 42B', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(108, 'Felixia Ceysa Frianta Quinn', 'Cici', '250067', 'Perempuan', 'Malang', '2020-10-02', 8, 1, '2023/2024', 'Fridi Tri Kerto', 'SMK', 'Owner', '082228440008', 'Cyntia Amanta Arief Riyanto', 'SMK', 'Owner', '081217008102', 'Perum Vila Bukit Tidar Cluster Astera Blok E4-074', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(109, 'Hanindya Gayatri Maheswari', 'Hanin', '250068', 'Perempuan', 'Purbalingga', '2020-08-16', 8, 1, '2023/2024', 'Pandu Rizki Darmawan', 'S1', 'PNS', '081331744539', 'Sari Indah Murwani', 'S1', 'PNS', '085896400359', 'Griyo Muslim C7', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(110, 'Marcelio Cakra Seiya', 'Marcel', '250069', 'Laki-laki', 'Malang', '2021-03-25', 8, 1, '2023/2024', 'Qadrian Marga', 'S1', 'Pegawai Swasta', '081274000328', 'Dea Puspita', 'S1', 'Pegawai Swasta', '081232322822', 'Jl. Mayjen Panjaitan XI No 19', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(111, 'Muhammad Seyhan Prasetyo', 'Seyhan', '250070', 'Laki-laki', 'Malang', '2020-08-17', 8, 1, '2023/2024', 'Dimas Faris Prasetiyo', 'S2', 'Wiraswasta', '081805145000', 'Hidli Salma', 'S2', 'Wiraswasta', '0818531351', 'Jl. Ranakah No 1', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(112, 'Nahla Isad Kaleela', 'Nahla', '250071', 'Perempuan', 'Malang', '2021-03-10', 8, 1, '2023/2024', 'Ahmad Faisal Dahlan', 'S2', 'Dosen', '081234492016', 'Gladis Aros Safitri', 'S2', 'Dosen', '087855008316', 'Jl. Bendungan Sutami No 7', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(113, 'Nayyara Magistricia Husniah El Cahyo', 'Ara', '250072', 'Perempuan', 'Malang', '2020-10-02', 8, 1, '2023/2024', 'Johan Nur Cahyo', 'S2', 'Guru', '085655958030', 'Diyah Kurniawati', 'S2', 'Guru', '081336828260', 'Jl. HJ. Alwi', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(114, 'Radeva Jaya Wardana', 'Deva', '250073', 'Laki-laki', 'Malang', '2020-10-16', 8, 1, '2023/2024', 'Yogi Jayasaputra', 'D3', 'Pegawai Swasta', '082244728822', 'Hanah Rista Sariyya', 'D3', 'Pegawai Swasta', '082294436848', 'Jl. Brigjen Slamet Riadi I/834', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(115, 'Rayyan Pradana Al Ghifari', 'Rayyan', '250074', 'Laki-laki', 'Malang', '2020-10-13', 8, 1, '2023/2024', 'Ade Permana Putra', 'S1', 'Seniman', '081390150660', 'Alfiyatush Sholihah', 'S1', 'Seniman', '081252474417', 'Jl. Bunga Sakura No 9', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(116, 'Sakura Alesha Komaria', 'Sakura', '250075', 'Perempuan', 'Malang', '2020-07-07', 8, 1, '2023/2024', 'Yan Suryansyah', 'S1', 'Pegawai Swasta', '085649891470', 'Sepriana Ulva Rizky', 'S1', 'Pegawai Swasta', '08990300075', 'Jl. Batujajar No 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(117, 'Syahra Saiqa Bahira', 'Syahra', '250076', 'Perempuan', 'Malang', '2021-05-26', 8, 1, '2023/2024', 'M. Nurcholis', 'S1', 'PNS', '081333388841', 'Vidya Fitriyana', 'S1', 'PNS', '081333388842', 'Green Orchid Esmeralda A-15', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(118, 'Zahra Putri Ramadhani', 'Zahra', '250077', 'Perempuan', 'Malang', '2020-05-16', 8, 1, '2023/2024', 'Suyadi', 'S2', 'Dosen', '085755643554', 'Ummi Halimatun Ni\'mah', 'S2', 'Dosen', '085755642884', 'Jl. Gotong Royong I No 63, Dau', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(119, 'Zarco Ganendra Ralana', 'Jeco', '250078', 'Laki-laki', 'Malang', '2020-04-21', 8, 1, '2023/2024', 'Ristendy Arfan Maulana', 'D3', 'Wiraswasta', '081132099888', 'Rahma Miladiana Triasiwi', 'D3', 'Wiraswasta', '081333948219', 'Garden Residence Blok Krisan No 22', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(120, 'Adreena Sanza Nabeela', 'Adreena', '240021', 'Perempuan', 'Malang', '2019-09-17', 9, 1, '2023/2024', 'Aldy Sanza Nasukha', 'S1', 'Wiraswasta', '087759966009', 'Tatik Budiarti', 'S1', 'Wiraswasta', '082332270150', 'Jl. Bunga Cengkeh No 60 Kav 4', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(121, 'Aisha Elmeera Qariru', 'Aisha', '240057', 'Perempuan', 'Malang', '2019-12-03', 9, 1, '2023/2024', 'Fahmi Zakaria', 'S1', 'Pegawai Swasta', '0816934669', 'Hanjar Ikrima Nanda', 'S1', 'Pegawai Swasta', '081252699626', 'Perum Taman Mulyorejo Kav 28', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(122, 'Arsenio Kiandra Harmidika', 'Kiandra', '240040', 'Laki-laki', 'Malang', '2019-12-08', 9, 1, '2023/2024', 'Adhi Harmidika', 'S1', 'Karyawan Swasta', '081803852067', 'Adhiarni Rachmita Sari', 'S1', 'Karyawan Swasta', '081233553937', 'Jl. Dewandaru No 74', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(123, 'Belinda Khayra Mintaito Hasibuan', 'Belinda', '240062', 'Perempuan', 'Gorontalo', '2020-05-27', 9, 1, '2023/2024', 'Hoiruddin Hasibuan', 'S3', 'Polisi', '081283139338', 'Lusiana Margareth Tijow', 'S3', 'Polisi', '08114333691', 'Jl. Cengger Ayam I A No 23', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(124, 'Cendekia Damar Wicaksana', 'Damar', '240003', 'Laki-laki', 'Malang', '2019-10-19', 9, 1, '2023/2024', 'Ahmad Arif Widianto', 'S2', 'Dosen', '085867238138', 'Rose Fitria Lutfiana', 'S2', 'Dosen', '085646622646', 'Perum Pondok Cempaka Indah Blok C1 No 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(125, 'Chafaz Shaquille Alfariezq', 'Shaquille', '240026', 'Laki-laki', 'Malang', '2019-07-05', 9, 1, '2023/2024', 'AH. Fauzi Qusyairi', 'S1', 'PNS', '08133442285', 'Charirun Nisak', 'S1', 'PNS', '', 'Jl. IR Rais Gang 12 No 6', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(126, 'Dyandra Mahasti Humaira', 'Asti', '240004', 'Perempuan', 'Malang', '2019-06-23', 9, 1, '2023/2024', 'Zikrie Pramudia Alfarhisi', 'S2', 'Dosen', '081217144402', 'Aylinda Wahyuni Putri', 'S2', 'Dosen', '082231005793', 'Jl Ikan Kakap, Perum Graha Swarna C-42 Malang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(127, 'Faiqah Natsubah Zhafirah Efendi', 'Faiqah', '240042', 'Perempuan', 'Malang', '2019-09-20', 9, 1, '2023/2024', 'M. Mahrus Effendi', 'S1', 'Pengacara', '085232401743', 'Ovi Aulia Marsanti', 'S1', 'Pengacara', '082334871651', 'Perum Griya Sampoerna Sejahtera 62/8', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(128, 'Fathia Alanna Radhifta', 'Lana', '240027', 'Perempuan', 'Malang', '2020-06-30', 9, 1, '2023/2024', 'Rodhiyan Rakhmatiar', 'S2', 'Dosen', '08123305011', 'Dhany Prafita Ekasari', 'S2', 'Dosen', '089698304679', 'Istana Gajayana B-16 Kav C-22', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(129, 'Kanadeya Lashira Nobelta', 'Kana', '240066', 'Perempuan', 'Malang', '2020-05-20', 9, 1, '2023/2024', 'Okky Verizky Nobelta', 'S1', 'PNS', '', 'Calista Freslina Irma Thahirah', 'S1', 'PNS', '082245489981', 'Jl. Bantaran Indah Blok H Kav 4', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(130, 'Keenan Zhafran Athallah', 'Keenan', '240008', 'Laki-laki', 'Malang', '2020-04-01', 9, 1, '2023/2024', 'Alfan Bogik Habibi', 'D3', 'Pegawai Swasta', '', 'Pambayun Wulan Utami', 'D3', 'Pegawai Swasta', '081233996376', 'Jl. Klayatan Gang I No 14', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(131, 'Muhammad Emran Rahman', 'Emran', '240033', 'Laki-laki', 'Malang', '2020-04-21', 9, 1, '2023/2024', 'Muh. Sirojuddin', 'S2', 'Dosen', '087859599556', 'Irma Afifa', 'S2', 'Dosen', '081234426402', 'Perum Grand Family, Kendal payak, Pakisaji', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(132, 'Muhammad Razka Tirta', 'Razka', '240071', 'Laki-laki', 'Malang', '2020-02-25', 9, 1, '2023/2024', 'Muhammad Aldo', 'S1', 'Karyawan Swasta', '081385436160', 'Yenny Wulansari', 'S1', 'Karyawan Swasta', '081336083091', 'Puri Bantaran Barat IV No 39', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(133, 'Muhammad Sulthan Bona Al Habibie Mubarak', 'Sulthan', '250079', 'Laki-laki', 'Jakarta', '2020-01-08', 9, 1, '2023/2024', 'Syahrul Mubarak Yamang', 'S2', 'PNS', '', 'Nelly Anggina Sirait', 'S2', 'PNS', '081290928897', 'Jl. Simpang Kiayi H. Yusuf E-12', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(134, 'Muhammad Zidan Ramadhan', 'Zidan', '240051', 'Laki-laki', 'Malang', '2019-05-06', 9, 1, '2023/2024', 'Dimas Wahyu Artimangi', 'S1', 'Wiraswasta', '081335240231', 'Karisma Indra Permata Sari', 'S1', 'Wiraswasta', '085882780373', 'Jl. Cucak Rawun 7/8c/22', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(135, 'Raihana Izzati Yumna', 'Hana', '240035', 'Perempuan', 'Malang', '2019-07-23', 9, 1, '2023/2024', 'Samsul Arifin', '', '', '', 'Farida', '', '', '087759782007 (wali)', 'Jl. Ki Ageng Gribig No 50', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(136, 'Sambara Banyubiru Putradharma', 'Wawa', '240072', 'Laki-laki', 'Malang', '2019-07-27', 9, 1, '2023/2024', 'Aditya Nugraha Putra', 'S2', 'Dosen', '085655541383', 'Istika Nita', 'S2', 'Dosen', '', 'Perum Greenland Tidar Blok S-01', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(137, 'Zalfa Arumi Fauziah', 'Rumi', '240037', 'Perempuan', 'Malang', '2020-03-29', 9, 1, '2023/2024', 'Danuaji Sapta Wijaya', 'SMA', 'Polri', '081231199030', 'Fera Sulistianah', 'SMA', 'Polri', '082132324030', 'Jl. Karyatimur 4 No 51', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(138, 'Adam Khairan Arsalan', 'Adam', '240020', 'Laki-laki', 'Malang', '2019-09-19', 10, 1, '2023/2024', 'Whida Wisnu Wardana', 'S1', 'Pegawai Swasta', '', 'Nadia Maharani Rudi', 'S1', 'Pegawai Swasta', '08113775677', 'Perum Bulan Terang Utama UJ 29 No 26', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(139, 'Alesha Shana Kamila Atthiya', 'Shana', '240039', 'Perempuan', 'Malang', '2020-03-28', 10, 1, '2023/2024', 'Buce Trias Hanggara', 'S2', 'PNS (Dosen UB)', '085655504433', 'Hananun Qurrotun Ain', 'S2', 'PNS (Dosen UB)', '', 'Perum Dwiga Regency Blok A8/7', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(140, 'Aliya Zea Azkadina', 'Aliya', '240024', 'Perempuan', 'Malang', '2019-06-24', 10, 1, '2023/2024', 'Dimas Femy Sasongko', 'S2', 'Dosen', '', 'Itzaniyah Umie Murniatie', 'S2', 'Dosen', '087865507989', 'Perum PNS E-04', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(141, 'Alkindi Saverio Abel', 'Abel', '240058', 'Laki-laki', 'Malang', '2019-08-27', 10, 1, '2023/2024', 'Brilian Tri Wicaksono', 'S2', 'Wiraswasta', '', 'Dwi Yuli Puspitasari', 'S2', 'Wiraswasta', '081231840029', 'Jl. Bandulan VIII K1-11', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(142, 'Arsakha Alvarendra Manggala Wijaya', 'Arsa', '250080', 'Laki-laki', 'Madiun', '2019-05-26', 10, 1, '2023/2024', 'Endra Purnama Wijaya', 'D3', 'Wiraswasta', '081330729464', 'Florentina Indun Indriana', 'D3', 'Wiraswasta', '081330539625', 'Jl. Danau Poso I G-2 D17 Malang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(143, 'Assyabiya Hanifa Jasmine', 'Biya', '240002', 'Perempuan', 'Malang', '2020-08-08', 10, 1, '2023/2024', 'Doby Indrawan', 'S2', 'Dosen', '085259506000', 'Catur Kurnia Wardhani', 'S2', 'Dosen', '', 'Jl. Terusan Sigura-gura D 168C', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(144, 'Ezzahra Nafha Iqna', 'Zahra', '240063', 'Perempuan', 'Malang', '2020-03-21', 10, 1, '2023/2024', 'Muhammad Iqbal Arys Agustavian', 'S1', 'PNS', '081336988628', 'Dian Tri Ananda Putri', 'S1', 'PNS', '082188385212', 'Perum Sengkaling Indah 2 Kemuning V No 5', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(145, 'Lanika Shakayla Humaira', 'Lanika', '240067', 'Perempuan', 'Blitar', '2020-03-01', 10, 1, '2023/2024', 'Wildan Subarkah', 'S1', 'PNS (Kanwil DJP Jatim III)', '', 'Vina Aulia Rohmah', 'S1', 'PNS (Kanwil DJP Jatim III)', '085791091091', 'Jl. Sidoarjo No 9 Malang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(146, 'Larasati Ardiana Hazimah', 'Laras', '240045', 'Perempuan', 'Boyolali', '2019-07-11', 10, 1, '2023/2024', 'Muhamad Amin Kuncoro', 'S2', 'Karyawan BUMN', '081335286175', 'Herlin Marlinda', 'S2', 'Karyawan BUMN', '081310037156', 'Grand Permata Jingga Cluster Andalusia 4th Avenue No 19,mangliawan kec.pakis kab.malang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(147, 'Muhammad Ahsani Taqwim', 'Ahsan', '240047', 'Laki-laki', 'Malang', '2019-09-10', 10, 1, '2023/2024', 'Muhammad Fauzy Emqi', 'S2', 'Dosen', '085791464667', 'Erda Shofiyanti', 'S2', 'Dosen', '', 'Jl. Telaga Warna No. 82, Tlogomas, Lowokwaru, Malang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(148, 'Muhammad Al-Isra Ryshaka Sutyoso', 'Ray', '240010', 'Laki-laki', 'Malang', '2019-04-14', 10, 1, '2023/2024', 'Agus Sutyoso', 'D1', 'Pegawai Swasta', '083807058228', 'Sunarsih', 'D1', 'Pegawai Swasta', '082134047438', 'Jl. Pulau Seram No 10', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(149, 'Muhammad Nizam Alfarizi', 'Nizam', '240070', 'Laki-laki', 'Malang', '2019-10-14', 10, 1, '2023/2024', 'Setiyo Saifudin', 'S1', 'Pegawai Swasta', '', 'Ucik Khusniawati', 'S1', 'Pegawai Swasta', '081232749266', 'Jl. Jombang Gang I No 22', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(150, 'Muhammad Zafran Rasya Syazani', 'Zafran', '240050', 'Laki-laki', 'Malang', '2019-10-28', 10, 1, '2023/2024', 'Siyamta', 'S3', 'PNS', '082132857578', 'Ratna Yulistiarini', 'S3', 'PNS', '', 'J. Teluk Pelabuhan Ratu 107-C', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(151, 'Radja Radjinamal', 'Arad', '240015', 'Laki-laki', 'Malang', '2019-04-07', 10, 1, '2023/2024', 'Dendi Wijayanto', 'D1', 'Swasta', '081334519502', 'Khoirul Maya Fatmawati', 'D1', 'Swasta', '081333034979', 'Jl. Raya Candi 3 No 494', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(152, 'Rakabumi Sabrang Damar Wijaya', 'Damar', '240036', 'Laki-laki', 'Tulungagung', '2019-08-09', 10, 1, '2023/2024', 'Handika Setya Wijaya', 'S2', 'Dosen', '087827274441', 'Luthfi Indana', 'S2', 'Dosen', '087870686414', 'Jl. Imam Sujono', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(153, 'Rihidan Shaquille Arghani', 'Hidan', '240016', 'Laki-laki', 'Malang', '2020-03-23', 10, 1, '2023/2024', 'Gannystya Rama Wirananda', 'S1', 'Wiraswasta', '', 'Wahyuni Nur Hidayati', 'S1', 'Wiraswasta', '081213018841', 'Jl. Batujajar No 1', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(154, 'Shaquita Humaira Ramadhantya', 'Maira', '240019', 'Perempuan', 'Malang', '2019-05-30', 10, 1, '2023/2024', 'Yuadistira Mahantara', 'S2', 'Wiraswasta', '', 'Rayie Tariaranie', 'S2', 'Wiraswasta', '082231410573', 'Jl. Puncak Jaya No 8', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(155, 'Siti Zulaikha Jamalia', 'Lia', '240056', 'Perempuan', 'Malang', '2020-07-10', 10, 1, '2023/2024', 'Badrul Jamal', 'S2', 'Dosen', '', 'Satia Justitia', 'S2', 'Dosen', '085934740942', 'Jl. Bendungan Bening 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(156, 'Aisha Sekar Arum Cordova', 'Icut', '240023', 'Perempuan', 'Malang', '2019-12-27', 11, 1, '2023/2024', 'Muhammad Hamdan Nurman Fitrianto', 'D3', 'Pegawai Swasta', '085655599944', 'Indah Komalasari Wulandari', 'D3', 'Pegawai Swasta', '', 'Jl. Simpang Raya Candi VI Perum De Cluster Sigura-gura A7', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(157, 'Aisyah', 'Aisyah', '240038', 'Perempuan', 'Alexandria Awwal Al Montazah', '2019-06-02', 11, 1, '2023/2024', 'Muhammad Irsyadul Ibad', 'S1', 'Guru', '081359521025', 'Nurul Aini Azizah', 'S1', 'Guru', '085607374813', 'Perum Citramas Raya Blok J12 Desa Karangwidoro Kec. Dau', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(158, 'Azam Hamizan Athafariz', 'Azam', '240025', 'Laki-laki', 'Malang', '2019-09-19', 11, 1, '2023/2024', 'Achmad Arif Kurniawan', 'S2', 'Notaris', '081249675485', 'Dewi Nasitah', 'S2', 'Notaris', '082234641003', 'perum Riverfront E-74, rt 03, rw 19, kelurahan madyopuro, kec kedungkandang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(159, 'Azfar Kaza Annawawi', 'Awi', '230043', 'Laki-laki', 'Mataram', '2019-04-06', 11, 1, '2023/2024', 'Ahmad Hamzah', 'D3', 'Karyawan BUMN (PNS)', '082245111026', 'Bunga Kartika Rakhmawati', 'D3', 'Karyawan BUMN (PNS)', '082218388816', 'Jl. MT Haryono 199 Malang', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(160, 'Grizelle Jovanka', 'Grizel', '240029', 'Perempuan', 'Malang', '2020-02-23', 11, 1, '2023/2024', 'Wendi Wiranata', 'D3', 'Pegawai Swasta', '081232324645', 'Febria Utami', 'D3', 'Pegawai Swasta', '', 'Jl. Letjen Sutoyo Gg III No 38', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(161, 'Hana Sakhiy', 'Hana', '240006', 'Perempuan', 'Malang', '2020-04-03', 11, 1, '2023/2024', 'Alvin Nouval', 'S2', 'Dosen', '081617572757', 'Prima Beauty Kartikasari', 'S2', 'Dosen', '088230532443', 'Perum Griyashanta Blok L-216', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(162, 'Hayyin Muhammad Yuzuru', 'Hayyin', '240007', 'Laki-laki', 'Malang', '2020-01-26', 11, 1, '2023/2024', 'Suryo Hadi Saputro', 'S1', 'Guru', '085648499668', 'Zahratul Mufidah', 'S1', 'Guru', '', 'Jl. Memberamo VIIB No 6', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(163, 'Humaira Arsyla Mehrunisa', 'Yiyi', '240064', 'Perempuan', 'Malang', '2019-12-04', 11, 1, '2023/2024', 'Ainnur Adi Dhuhary', 'S2', 'Dosen', '085655972935', 'Nora Ria Retnasih', 'S2', 'Dosen', '081252196113', 'Jl. Kerto Asri No 77', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(164, 'Ibrahim Akmal Mahardhika', 'Ibrahim', '240043', 'Laki-laki', 'Malang', '2019-08-21', 11, 1, '2023/2024', 'Chandra Mahardhika', 'S2', 'Pegawai Swasta', '', 'Febriana Putri Asih Valentine', 'S2', 'Pegawai Swasta', '081231261488', 'Jl. Simpang Lowokdoro Kav 1 No 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(165, 'Kafha Emeraldy Yusuf Harza', 'Kafha', '240031', 'Laki-laki', 'Madiun', '2019-12-25', 11, 1, '2023/2024', 'Brilian Dwi Harthanto', 'S1', 'Konsultan', '085100142745', 'Intan Suryaningtyas Zakiah', 'S1', 'Konsultan', '085259448418', 'VBT Blok E4 No 76', 'Aktif', 'default.jpg', '2026-04-27 13:41:38');
INSERT INTO `tb_siswa` (`id`, `nama_siswa`, `nama_panggilan`, `nis`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `id_kelas`, `id_tahun_ajaran`, `tahun_ajaran`, `nama_ayah`, `strata_ayah`, `pekerjaan_ayah`, `no_telp_ayah`, `nama_ibu`, `strata_ibu`, `pekerjaan_ibu`, `no_telp_ibu`, `alamat`, `status`, `foto`, `created_at`) VALUES
(166, 'Kalyan Bhagawan Pravan', 'Kalyan', '240065', 'Laki-laki', 'Malang', '2019-11-11', 11, 1, '2023/2024', 'Arif Subekti', 'S2', 'Dosen', '', 'Rika Inggit Asmawati', 'S2', 'Dosen', '085728324234', 'Perum Safe Garden Blok C5. Jl. Tebo Selatan', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(167, 'Kayla Avishka Wahyu Permadi', 'Kayla', '240030', 'Perempuan', 'Malang', '2020-03-12', 11, 1, '2023/2024', 'Gerry Permadi', 'S2', 'Dokter', '081294981988', 'Nuri Rahma Wahyuniasri', 'S2', 'Dokter', '085755200054', 'Riverfront Urban Resort Blok A-23. Jl. Kyai Ageng Gribig', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(168, 'Leonor Afiyah Khadijah', 'Leonor', '240068', 'Perempuan', 'Malang', '2020-05-08', 11, 1, '2023/2024', 'Leonardo Hari Murti', 'S2', 'Pengacar', '081289555279', 'Kartika Laras Panduhati', 'S2', 'Pengacar', '', 'Jl. Dago Golf 1 No 2', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(169, 'Muhammad Eshaal Deen Pasha', 'Eshaal', '240069', 'Laki-laki', 'Malang', '2020-05-17', 11, 1, '2023/2024', 'Panjinudin', 'SMK', 'Swasta', '081258327607', 'Eryana Puspitasari', 'SMK', 'Swasta', '081231294385', 'Jl. Puntodewo IV/7', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(170, 'Nadia Ersya Kalila', 'Nadia', '240013', 'Perempuan', 'Malang', '2020-02-19', 11, 1, '2023/2024', 'Sigit Adinugroho', 'S2', 'Dosen', '085227897882', 'Yuita Arum Sari', 'S2', 'Dosen', '081330618820', 'Perum Polowijen Garden D-21', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(171, 'Queensha Almahyra Medina Ardiansyah', 'Queen', '240014', 'Perempuan', 'Malang', '2020-03-17', 11, 1, '2023/2024', 'Mochamad Rifki Ardhiansyah', 'S1', 'Wiraswasta', '081233132213', 'Galih Oktavita', 'S1', 'Wiraswasta', '085790857908', 'Jl. Kaliurang No 34', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(172, 'Raffasya Mika Yonandre', 'Raffasya', '240055', 'Laki-laki', 'Malang', '2020-05-22', 11, 1, '2023/2024', 'Berna Vricca Yonandre', 'S1', 'Pegawai swasta', '081231840055', 'Nidya paramita', 'S1', 'Pegawai swasta', '081249063826', 'Perumahan Permata jingga blok east no 21', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(173, 'Sakha Rafisqy Wicaksono', 'Sakha', '240018', 'Laki-laki', 'Malang', '2020-01-22', 11, 1, '2023/2024', 'Helmi Wicaksono', 'S2', 'Dosen', '082131779975', 'Roikhatul Jannah', 'S2', 'Dosen', '085775200003', 'Perum Andalan Barcelona No 23', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(174, 'Ahmad Barlian Liv Laukhi', 'Lian', '240022', 'Laki-laki', 'Malang', '2019-10-24', 12, 1, '2023/2024', 'Ahmad Laukhi', 'D3', 'Pegawai Swasta', '', 'Intan Martha Wulansari', 'D3', 'Pegawai Swasta', '085606855990', 'Villa Bukit Tidar E4 No 57', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(175, 'Althafunnisa Sya\'ban Falisya', 'Althaf', '240059', 'Perempuan', 'Malang', '2019-04-21', 12, 1, '2023/2024', 'M. Abd. Wahid Ato\'illah', 'S1', 'Video Creator', '082337770254', 'Ruri Hindaya Batita', 'S1', 'Video Creator', '085855341891', 'Jl. Bandulan Baru', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(176, 'Alyssa Deena Bahar', 'Caca', '240001', 'Perempuan', 'Blitar', '2020-06-06', 12, 1, '2023/2024', 'Mokhamad Aswin Bahar', 'S1', 'TNI/Dokter', '081333299927', 'Wahyu Dwirima Kartika Sari', 'S1', 'TNI/Dokter', '082335389074', 'Jl. Bunga Merak 49A', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(177, 'Arsyanendra Satria Nirankara', 'Yaya', '240060', 'Laki-laki', 'Blitar', '2019-05-29', 12, 1, '2023/2024', 'Avicenna Syaiful Hidayat', 'S2', 'Dosen', '085649322404', 'Desinta Dwi Rapita', 'S2', 'Dosen', '', 'Jl. Pandean No 3', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(178, 'Falisha Clemira Akhmad', 'Falisha', '240005', 'Perempuan', 'Malang', '2020-02-19', 12, 1, '2023/2024', 'Zabrang Akhmad Hamzah', 'SMA', 'Pegawai Swasta', '', 'Ulfi Nabila Aulinissa', 'SMA', 'Pegawai Swasta', '085337991099', 'jl. Raung No 4', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(179, 'Ghaniya Zea Putri Meina', 'Zea', '240028', 'Perempuan', 'Malang', '2019-12-17', 12, 1, '2023/2024', 'Zaenal Muttaqin', 'S1', 'Wiraswasta', '08125222822', 'Melissa Svetiang', 'S1', 'Wiraswasta', '', 'Jl. Ters. Bendungan Sigura-gura Blok F No 70', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(180, 'Latisha Afsheena Mazr', 'Latisha', '240046', 'Perempuan', 'Malang', '2019-09-18', 12, 1, '2023/2024', 'Ade Reza Kurniawan', 'S1', 'Swasta', '081336577738', 'Maya Cholifa', 'S1', 'Swasta', '085755533383', 'Jl. Batu Amaril No 11A', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(181, 'Mahesa Rafka Alvian', 'Hesa', '240032', 'Laki-laki', 'Malang', '2019-09-02', 12, 1, '2023/2024', 'Andy Alvian Indratama', 'S2', 'Pegawai Swasta', '081315293953', 'Yunita Nurfitri Kumalasari', 'S2', 'Pegawai Swasta', '081352274481', 'Jl. Kertoasri No 124', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(182, 'Muhammad Azlan Maulana Ibrahim', 'Azlan', '230048', 'Laki-laki', 'Malang', '2019-01-05', 12, 1, '2023/2024', 'Viros Ananta', 'S2', 'Pegawai Swasta', '081333475575', 'Sartika Dwi Kusuma Wardhani', 'S2', 'Pegawai Swasta', '', 'Jl. Simpang Janti Barat II No 101', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(183, 'Muhammad Hakim Iman Koesrahardian', 'Hakim', '240011', 'Laki-laki', 'Malang', '2020-04-11', 12, 1, '2023/2024', 'Arditya Eka Hardanu', 'D3', 'Swasta', '085730345113', 'Rohmanita Duanaputri', 'D3', 'Swasta', '085746644695', 'Jl. Candi Agung IV No 20 L', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(184, 'Muhammad Keanu Atharrazka Putra Viancha', 'Razka', '240012', 'Laki-laki', 'Malang', '2020-05-13', 12, 1, '2023/2024', 'Iwan Setyawan', 'D3', 'Wiraswasta', '081336789289', 'Dwi Nurwulan Pravitasari', 'D3', 'Wiraswasta', '08123086679', 'Jl. Watu Gong 17A', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(185, 'Muhammad Luffy Ramadhan Al Malik', 'Luffy', '240048', 'Laki-laki', 'Surabaya', '2019-05-30', 12, 1, '2023/2024', 'Dega Widya Adicandra', 'S1', 'Pegawai Swasta', '082132581300', 'Astridpramudya Anuggrah Putri Pratama', 'S1', 'Pegawai Swasta', '081230131991', 'Jl. Patimura No 11', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(186, 'Nadira Azkadina Ashsyarofi', 'Dera', '240052', 'Perempuan', 'Malang', '2019-03-02', 12, 1, '2023/2024', 'Hisbul Luthfi Ashsyarofi', 'S2', 'Dosen', '08123433044', 'Ivatul Mardiyah', 'S2', 'Dosen', '081334173892', 'Perum Amany Regency Blok AA 10', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(187, 'Nayaka Damar Purwanto', 'Naka', '240054', 'Laki-laki', 'Malang', '2020-02-27', 12, 1, '2023/2024', 'Dedy Purwanto', 'S1', 'Polri', '082231046360', 'Siska Retno A', 'S1', 'Polri', '081333280965', 'Perum Golden Park Regency', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(188, 'Nayyara Noushafarin Hafizah Al Islam', 'Ara', '240034', 'Perempuan', 'Malang', '2020-02-15', 12, 1, '2023/2024', 'Miftachul Al Islam', 'S1', 'Guru', '', 'Inayatul Rofiah', 'S1', 'Guru', '081231129421', 'Jl. Mayjen Panjaitan 17A No 92', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(189, 'Samira Olivia Mecca', 'Olivia', '240017', 'Perempuan', 'Malang', '2020-05-04', 12, 1, '2023/2024', 'Wahyu Aditama', 'S1', 'Wiraswasta', '', 'Rizka Oktaviani', 'S1', 'Wiraswasta', '089516227604', 'Jl. Semeru 62', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(190, 'Shamala Nadda Azzahra', 'Mala', '240073', 'Perempuan', 'Sidoarjo', '2020-04-10', 12, 1, '2023/2024', 'Rizal Alvia Zuhri', 'SMK', 'Wiraswasta', '081249342484', 'Astrina Rachmawati Budiono', 'SMK', 'Wiraswasta', '08977220822', 'Jl. Candi Panggung No 48', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(191, 'Zayyan Sakha Kajawan', 'Zayyan', '240074', 'Laki-laki', 'Malang', '2019-10-01', 12, 1, '2023/2024', 'Ruli Diyan Aprianoto', 'S2', 'Guru', '08179612291', 'Retna Wulandari', 'S2', 'Guru', '087759635811', 'Jl. Janti Barat Blok A Perum UP II Kav 39', 'Aktif', 'default.jpg', '2026-04-27 13:41:38'),
(192, 'Ahmad Kholil Alfarizi', 'Ahmad', '1250001', 'Laki-laki', 'Malang', '2022-09-09', 1, 1, '2023/2024', 'Fariadi', 'SD', 'Wiraswasta', '081216787884', 'Dinda Widyaningrum', 'SD', 'Wiraswasta', '08983479996', 'Jl. Kelapa Sawit No 51', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(193, 'Aleefa Hafshah Hauda', 'Hafshah', '1250002', 'Perempuan', 'Malang', '2022-06-25', 1, 1, '2023/2024', 'Yudha Yaslam TSLY', 'D3', 'Owner', '081805147370', 'Khrisma Ristoro Putri', 'D3', 'Owner', '081259305661', 'Jl. Manggar II No 6', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(194, 'Elmedina Ghania Prabowo', 'EL', '1250003', 'Perempuan', 'Malang', '2022-11-10', 1, 1, '2023/2024', 'Dony Trio Prabowo', 'S1', 'Pegawai Swasta', '08125298465', 'Fatma', 'S1', 'Pegawai Swasta', '081252149404', 'Jl. Terusan Sigura-gura Poharin BlokD/ 171E', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(195, 'Fahrisya Maryam Azzahra', 'Fahrisya', '1250004', 'Perempuan', 'Malang', '2022-08-26', 1, 1, '2023/2024', 'Fahrul Abrori', 'S2', 'Pegawai Swasta', '08125298465', 'Isdiyana Kusuma Ayu', 'S2', 'Pegawai Swasta', '082232985065', 'Perum Taman Kusuma 2', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(196, 'Faiha Aisha Nafisa', 'Aisha', '1250005', 'Perempuan', 'Malang', '2023-01-30', 1, 1, '2023/2024', 'Rahmad', 'S2', 'Dosen & Dokter', '087859706539', 'Bethasiwi Purbasari', 'S2', 'Dosen & Dokter', '081805005725', 'Jl. Candi Mendut Selatan VIII No 2', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(197, 'Ghifari Saffaras Rawindra', 'Ghifari', '1250006', 'Laki-laki', 'Malang', '2022-09-17', 1, 1, '2023/2024', 'Eko Indyartono', 'S1', 'BUMN', '0811367846', 'Maulfi Candra Kasih', 'S1', 'BUMN', '089667348784', 'Jl. Anila II Blok 9C-16', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(198, 'Husein Albarra Lutfi', 'Husein', '1250007', 'Laki-laki', 'Lamongan', '2022-10-01', 1, 1, '2023/2024', 'Eric Ja\'far Lutfi', 'S1', 'Guru', '081217228420', 'Hilda Hanum', 'S1', 'Guru', '085257291488', 'Perum New Puri Kartika Asri B-3', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(199, 'Jason Abizar Maulana', 'Jason', '1250008', 'Laki-laki', 'Semarang', '2022-03-23', 1, 1, '2023/2024', 'Maulana Pandhu Wicaksana', 'S1', 'Karyawan Swasta', '', 'Jasminasya Chairani Permanda', 'S1', 'Karyawan Swasta', '081132206111', 'Jl. Bunga Songgolangit No 10A', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(200, 'Maulana Hasya Alvian', 'Hasya', '1250009', 'Laki-laki', 'Malang', '2022-05-28', 1, 1, '2023/2024', 'Andy Alvian Indratama', 'S2', 'Pegawai Swasta', '081315293953', 'Yunita Nurfitri Kumalasari', 'S2', 'Pegawai Swasta', '081352274481', 'Jl. Kertoasri No 124', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(201, 'Muhammad Hamizan Khairullah', 'Izan', '1250010', 'Laki-laki', 'Malang', '2021-10-02', 1, 1, '2023/2024', 'Slamet Riyadi', 'S1', 'Guru', '087859816929', 'Yanuarita Tri Harini', 'S1', 'Guru', '081805134759', 'Jl. Batujajar No 22', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(202, 'Rameza Barra Al Ghani', 'Eca', '1250011', 'Laki-laki', 'Malang', '2022-08-18', 1, 1, '2023/2024', 'Rendy Krisnanto Pratama', 'S1', 'Karyawan Swasta', '081331889987', 'Quina Asrin Muslimah', 'S1', 'Karyawan Swasta', '081232239099', 'Perum. Baiti Jannati Kav B3, Dau', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(203, 'Reyno Ahmed Setyawan', 'Reyno', '1250012', 'Laki-laki', 'Malang', '2022-08-07', 1, 1, '2023/2024', 'Ryan Robby Setyawan', 'S1', 'Pegawai Swasta', '081234620920', 'Rose Melanie', 'S1', 'Pegawai Swasta', '081282702302', 'Jl. Sunan Muria VI No 24', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(204, 'Sainala Embun Alfananda', 'Nala', '1250013', 'Perempuan', 'Palembang', '2022-09-26', 1, 1, '2023/2024', 'Ahmad Falah Alfananda', 'S1', 'BUMN', '085852379356', 'Rahma Lutfiana Yaktiani', 'S1', 'BUMN', '082112689211', 'Jl. Rawisari Gang 4 No 15', 'Aktif', 'default.jpg', '2026-04-27 13:47:14'),
(205, 'Felix Chrisyanto ganteng', 'Felix', '2600014', 'Perempuan', 'Malang', '2024-07-12', 8, 1, '2023/2024', 'Budi', 'D1/D2/D3', 'Karyawan Swasta', '085778780727', 'Isdiyana Kusuma Ayu', 'Tidak Sekolah', 'Dokter Gigi', '0868989482984', 'Jl Pesona Mutiara Tidar', 'Aktif', 'default.jpg', '2026-05-05 15:15:33'),
(206, 'Carlo Immanuel', 'Trevin', '120705', 'Laki-laki', 'Malang', '2005-07-12', 14, 1, '2023/2024', 'Supardi', 'S1', 'BUMN', '85778780727', 'Angelina', 'S1', 'BUMN', '85778780726', 'Perumahan Villa Bukit Tidar Blok Ba4', 'Aktif', 'default.jpg', '2026-05-06 12:48:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tahun_ajaran`
--

CREATE TABLE `tb_tahun_ajaran` (
  `id_tahun_ajaran` int NOT NULL,
  `tahun_ajaran` varchar(20) NOT NULL,
  `status` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tb_tahun_ajaran`
--

INSERT INTO `tb_tahun_ajaran` (`id_tahun_ajaran`, `tahun_ajaran`, `status`, `created_at`) VALUES
(1, '2023/2024', 'Aktif', '2026-05-11 03:23:40'),
(2, '2026/2027', 'Aktif', '2026-05-11 03:23:40'),
(3, '2022/2023', 'Aktif', '2026-05-11 03:40:49'),
(4, '2021/2022', 'Aktif', '2026-05-13 02:52:51'),
(5, '2027/2028', 'Aktif', '2026-05-13 02:53:25');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `tb_agenda`
--
ALTER TABLE `tb_agenda`
  ADD PRIMARY KEY (`id_agenda`),
  ADD KEY `id_rppm` (`id_rppm`);

--
-- Indeks untuk tabel `tb_guru`
--
ALTER TABLE `tb_guru`
  ADD PRIMARY KEY (`id_guru_profile`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `tb_kelas`
--
ALTER TABLE `tb_kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indeks untuk tabel `tb_master_nilai_cinta`
--
ALTER TABLE `tb_master_nilai_cinta`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_master_profil`
--
ALTER TABLE `tb_master_profil`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_pengajuan_profil`
--
ALTER TABLE `tb_pengajuan_profil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indeks untuk tabel `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `tb_pengumuman`
--
ALTER TABLE `tb_pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`),
  ADD KEY `fk_pengumuman_kelas` (`id_kelas`);

--
-- Indeks untuk tabel `tb_penilaian`
--
ALTER TABLE `tb_penilaian`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD UNIQUE KEY `uq_siswa_rppm_iktp` (`id_siswa`,`id_rppm`,`iktp_index`,`nama_iktp`);

--
-- Indeks untuk tabel `tb_perkembangan`
--
ALTER TABLE `tb_perkembangan`
  ADD PRIMARY KEY (`id_perkembangan`),
  ADD KEY `idx_siswa_bulan` (`id_siswa`,`bulan`);

--
-- Indeks untuk tabel `tb_rppm`
--
ALTER TABLE `tb_rppm`
  ADD PRIMARY KEY (`id_rppm`);

--
-- Indeks untuk tabel `tb_rppm_kirim`
--
ALTER TABLE `tb_rppm_kirim`
  ADD PRIMARY KEY (`id_kirim`),
  ADD UNIQUE KEY `uq_rppm_siswa` (`id_rppm`,`id_siswa`);

--
-- Indeks untuk tabel `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indeks untuk tabel `tb_tahun_ajaran`
--
ALTER TABLE `tb_tahun_ajaran`
  ADD PRIMARY KEY (`id_tahun_ajaran`),
  ADD UNIQUE KEY `tahun_ajaran` (`tahun_ajaran`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_agenda`
--
ALTER TABLE `tb_agenda`
  MODIFY `id_agenda` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=188;

--
-- AUTO_INCREMENT untuk tabel `tb_guru`
--
ALTER TABLE `tb_guru`
  MODIFY `id_guru_profile` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `tb_kelas`
--
ALTER TABLE `tb_kelas`
  MODIFY `id_kelas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `tb_master_nilai_cinta`
--
ALTER TABLE `tb_master_nilai_cinta`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tb_master_profil`
--
ALTER TABLE `tb_master_profil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tb_pengajuan_profil`
--
ALTER TABLE `tb_pengajuan_profil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `tb_pengumuman`
--
ALTER TABLE `tb_pengumuman`
  MODIFY `id_pengumuman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `tb_penilaian`
--
ALTER TABLE `tb_penilaian`
  MODIFY `id_penilaian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tb_perkembangan`
--
ALTER TABLE `tb_perkembangan`
  MODIFY `id_perkembangan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `tb_rppm`
--
ALTER TABLE `tb_rppm`
  MODIFY `id_rppm` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `tb_rppm_kirim`
--
ALTER TABLE `tb_rppm_kirim`
  MODIFY `id_kirim` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT untuk tabel `tb_siswa`
--
ALTER TABLE `tb_siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=207;

--
-- AUTO_INCREMENT untuk tabel `tb_tahun_ajaran`
--
ALTER TABLE `tb_tahun_ajaran`
  MODIFY `id_tahun_ajaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_agenda`
--
ALTER TABLE `tb_agenda`
  ADD CONSTRAINT `tb_agenda_ibfk_1` FOREIGN KEY (`id_rppm`) REFERENCES `tb_rppm` (`id_rppm`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tb_guru`
--
ALTER TABLE `tb_guru`
  ADD CONSTRAINT `tb_guru_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_pengguna` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tb_pengajuan_profil`
--
ALTER TABLE `tb_pengajuan_profil`
  ADD CONSTRAINT `tb_pengajuan_profil_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `tb_siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tb_pengumuman`
--
ALTER TABLE `tb_pengumuman`
  ADD CONSTRAINT `fk_pengumuman_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `tb_kelas` (`id_kelas`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD CONSTRAINT `tb_siswa_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `tb_kelas` (`id_kelas`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
