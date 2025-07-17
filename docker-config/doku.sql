-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: mysql_server:3306
-- Generation Time: Jul 17, 2025 at 12:21 AM
-- Server version: 8.0.42
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `doku_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `berkas_pegawai`
--

CREATE TABLE `berkas_pegawai` (
  `id` int NOT NULL,
  `pegawai_id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis_berkas` varchar(50) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `divisi_komisioner`
--

CREATE TABLE `divisi_komisioner` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `singkatan_divisi` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `divisi_komisioner`
--

INSERT INTO `divisi_komisioner` (`id`, `nama`, `singkatan_divisi`, `created_at`, `updated_at`) VALUES
(1, 'Divisi Keuangan, Logistik', 'Divisi KUL LOG', '2025-07-14 04:06:31', '2025-07-14 04:06:31'),
(2, 'Dvisi Hukum dan Teknis', 'TP', '2025-07-14 04:06:53', '2025-07-14 04:06:53');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan_komisioner`
--

CREATE TABLE `jabatan_komisioner` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jabatan_komisioner`
--

INSERT INTO `jabatan_komisioner` (`id`, `nama`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Ketua', 1, '2025-07-14 04:13:03', '2025-07-14 04:13:03'),
(2, 'Anggota', 2, '2025-07-14 04:13:09', '2025-07-14 04:13:09');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan_sekretariat`
--

CREATE TABLE `jabatan_sekretariat` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jabatan_sekretariat`
--

INSERT INTO `jabatan_sekretariat` (`id`, `nama`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Sekretaris', 1, '2025-07-14 04:15:43', '2025-07-14 04:15:43'),
(2, 'Kasubbag', 2, '2025-07-14 04:15:55', '2025-07-14 04:15:55'),
(3, 'Fungsional Umum', 5, '2025-07-14 04:16:01', '2025-07-15 01:39:01'),
(4, 'Fungsional Tertentu', 3, '2025-07-15 01:39:24', '2025-07-15 01:39:24');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL,
  `tags` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `user_id`, `judul`, `tanggal`, `tags`, `catatan`, `created_at`, `updated_at`) VALUES
(42, 1, 'lawas bgt h', '2024-04-09', 'h', '<p>&nbsp;hbb</p>', '2025-07-10 04:24:38', '2025-07-10 04:24:52'),
(43, 1, 'kEGIATAN BARU ', '2025-10-01', '', NULL, '2025-07-10 06:01:33', '2025-07-10 06:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan_lampiran`
--

CREATE TABLE `kegiatan_lampiran` (
  `id` int NOT NULL,
  `kegiatan_id` int NOT NULL,
  `nama_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tipe` enum('dokumen','gambar','audio','video') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `transkrip` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `uploaded_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan_lampiran`
--

INSERT INTO `kegiatan_lampiran` (`id`, `kegiatan_id`, `nama_file`, `tipe`, `transkrip`, `uploaded_at`, `created_at`, `updated_at`) VALUES
(32, 43, 'gambar/2025/screenshot_from_2025-06-15_11-39-08_1752371953.png', 'gambar', NULL, '2025-07-13 01:59:13', '2025-07-13 01:59:13', '2025-07-13 01:59:13'),
(33, 43, 'gambar/2025/screenshot_from_2025-06-15_21-55-15_1752371953.png', 'gambar', NULL, '2025-07-13 01:59:13', '2025-07-13 01:59:13', '2025-07-13 01:59:13'),
(34, 43, 'gambar/2025/screenshot_from_2025-06-19_07-08-19_1752371953.png', 'gambar', NULL, '2025-07-13 01:59:13', '2025-07-13 01:59:13', '2025-07-13 01:59:13'),
(35, 43, 'gambar/2025/screenshot_from_2025-06-23_20-01-27_1752371953.png', 'gambar', NULL, '2025-07-13 01:59:13', '2025-07-13 01:59:13', '2025-07-13 01:59:13'),
(36, 43, 'gambar/2025/screenshot_from_2025-06-23_20-04-28_1752371953.png', 'gambar', NULL, '2025-07-13 01:59:13', '2025-07-13 01:59:13', '2025-07-13 01:59:13'),
(37, 43, 'gambar/2025/screenshot_from_2025-06-23_22-28-13_1752371953.png', 'gambar', NULL, '2025-07-13 01:59:13', '2025-07-13 01:59:13', '2025-07-13 01:59:13'),
(40, 43, 'audio/2025/kegiatan_baru__1752464434.ogg', 'audio', '<p><em>Sumber: kegiatan_baru__1752464434.ogg</em></p><p><strong>[00:00]</strong> Tahun 2002, Kernel Linux, inti dari sistem operasi Linux,</p><p><strong>[00:07]</strong> pakai sistem kontrol versi bernema bitkeeper,</p><p><strong>[00:10]</strong> tapi di tahun 2005, bitkeeper tiba-tiba mencabut licensi gratis untuk Linux, siap yang marah.</p><p><strong>[00:16]</strong> Linux Torfals bapaknya Linux dianggak mau Linux tergantung sama software propriety.</p><p><strong>[00:22]</strong> Akhirnya, dari pada cari alternatif, Linux mutusin bikin sistem kontrol versi sendiri.</p><p><strong>[00:39]</strong> Pernah kebayang gak gimana caranya ribuan programmer dari seluruh dunia bisa ngoding barang?</p><p><strong>[00:44]</strong> Padahal mereka gak pernah ketemu sama sekali.</p><p><strong>[00:47]</strong> Banyak lagi aplikasi yang kalian pakai tiap hari mulai dari game favorite,</p><p><strong>[00:52]</strong> aplikasi edit foto, sampai sistem operasi,</p><p><strong>[00:56]</strong> lahir dari satu tempat misterius, pernama GitHub.</p><p><strong>[01:00]</strong> Tapi, di balik logo kucing alian imut pernama Octo-Cat,</p><p><strong>[01:04]</strong> ternyata tersimpan cerita penuh amara.</p><p><strong>[01:06]</strong> Pohiyanatan, drama internal,</p><p><strong>[01:09]</strong> sampai akhirnya dijual ke Microsoft, seharga 7,5 miliar dollar.</p><p><strong>[01:14]</strong> Ini bukan sekedar website.</p><p><strong>[01:16]</strong> Ini adalah arena pertempuran para programmer,</p><p><strong>[01:19]</strong> tempat kelahiran jutaan ide gila dan saksibisu drama yang jarang banget di ceritain.</p><p><strong>[01:25]</strong> Gimana kisah lengkapnya?</p><p><strong>[01:27]</strong> Yuh kita mulai.</p><p><strong>[01:32]</strong> Sebelum kita ngomongin GitHub,</p><p><strong>[01:34]</strong> kita harus mundur dulu ke masa ketika para programmer kalau moding itu ribet banget.</p><p><strong>[01:39]</strong> Dulu, para programmer kerja pakai sistem kontrol versi yang namanya CVS atau SVN.</p><p><strong>[01:46]</strong> System kontrol versi itu semacam mesin waktu buat kode.</p><p><strong>[01:49]</strong> Jadi, kalian bisa ngetrek setiap perubahan,</p><p><strong>[01:52]</strong> balikin file kalau error,</p><p><strong>[01:54]</strong> atau bikin cabang buat coba-coba fitur baru.</p><p><strong>[01:57]</strong> Masalahnya, CVS dan SVN itu kayak lemot, kaku,</p><p><strong>[02:01]</strong> dan sering bikin frustasi,</p><p><strong>[02:03]</strong> semua update harus synkron ke satu server pusat.</p><p><strong>[02:07]</strong> Kalau server mati, ia wasalam.</p><p><strong>[02:09]</strong> Semua progress bisa hilang atau kacau,</p><p><strong>[02:11]</strong> nggak flexibel, susah buat kolaborasi sekali besar.</p><p><strong>[02:15]</strong> Bayangin, kalau kamu mau bikin fitur baru,</p><p><strong>[02:18]</strong> kamu harus minta izin, nunggu approval,</p><p><strong>[02:21]</strong> terus update plan plan,</p><p><strong>[02:23]</strong> kebayang betapa rempotnya.</p><p><strong>[02:25]</strong> Nah, di tengah keribatan itu,</p><p><strong>[02:27]</strong> ada satu moment penting, tahun 2012,</p><p><strong>[02:30]</strong> Kernel Linux,</p><p><strong>[02:31]</strong> Intidari System Operasi Linux,</p><p><strong>[02:34]</strong> pakai system control versi bernama BitKipper,</p><p><strong>[02:37]</strong> bedanya BitKipper itu lebih modern,</p><p><strong>[02:39]</strong> mendukung model di seribusi.</p><p><strong>[02:41]</strong> Developer bisa kerja secara terpisah,</p><p><strong>[02:44]</strong> tanpa langsung upload ke server pusat.</p><p><strong>[02:46]</strong> Tapi di tahun 2005, terjadi drama besar.</p><p><strong>[02:50]</strong> BitKipper tiba-tiba mencabut licensi gratis untuk Linux,</p><p><strong>[02:54]</strong> siapa yang marah?</p><p><strong>[02:55]</strong> Linux Torfiles bapanya Linux.</p><p><strong>[02:58]</strong> Linux terkenal keras kepala dan nggak suka di kekang.</p><p><strong>[03:01]</strong> Diangga mau Linux tergantung sama software propriety.</p><p><strong>[03:05]</strong> Akhirnya, dari pada cari alternatif,</p><p><strong>[03:07]</strong> Linux mutusin bikin system control versi sendiri.</p><p><strong>[03:11]</strong> Dia pengen sesuatu yang cepet banget di seribusi penuh,</p><p><strong>[03:15]</strong> aman dari kerasa kan data,</p><p><strong>[03:17]</strong> Linux bilang,</p><p><strong>[03:18]</strong> dia bikin git dalam waktu hanya beberapa minggu,</p><p><strong>[03:21]</strong> dan lucunya.</p><p><strong>[03:22]</strong> Namah git itu sendiri dalam selanjeng,</p><p><strong>[03:24]</strong> inggris artinya, orang bodoh.</p><p><strong>[03:26]</strong> Linux mengasih namanya itu dengan gaya sarcas has dia.</p><p><strong>[03:30]</strong> Walaupun git super powerful,</p><p><strong>[03:32]</strong> masalah lain muncul, git susah banget di pelajari.</p><p><strong>[03:35]</strong> Komanya ribet,</p><p><strong>[03:37]</strong> banyak konsep aneh kayak staging area,</p><p><strong>[03:39]</strong> komitry,</p><p><strong>[03:40]</strong> dan branch merge.</p><p><strong>[03:41]</strong> Buinya nggak arama,</p><p><strong>[03:43]</strong> kebanyakan text base,</p><p><strong>[03:44]</strong> bayangin,</p><p><strong>[03:45]</strong> buat program baru,</p><p><strong>[03:46]</strong> git tuh kayak ngeraka dunia.</p><p><strong>[03:48]</strong> Di sini lah, bening-bening github mulai tumbuh.</p><p><strong>[03:51]</strong> Ada orang-orang yang mikir,</p><p><strong>[03:52]</strong> kenapa nggak kita bikin git jadi lebih ramah?</p><p><strong>[03:55]</strong> Sekali gue jadi tempat nongkrong programer di seluruh dunia.</p><p><strong>[03:59]</strong> Dan dari situ,</p><p><strong>[04:00]</strong> lahir lah sebuah revolusi.</p><p><strong>[04:06]</strong> Setelah git lahir,</p><p><strong>[04:07]</strong> masalah besar pun muncul,</p><p><strong>[04:08]</strong> git memang cepat dan powerful,</p><p><strong>[04:10]</strong> tapi super ribet.</p><p><strong>[04:12]</strong> Banyak programer yang bilang,</p><p><strong>[04:14]</strong> git itu hebat,</p><p><strong>[04:15]</strong> tapi bikin kepala pecah.</p><p><strong>[04:17]</strong> Garak-garak antar muka yang seram</p><p><strong>[04:19]</strong> dan koman yang panjang,</p><p><strong>[04:20]</strong> nggak semua orang berani yang tuh git.</p><p><strong>[04:23]</strong> Nah, di sini lah 4 orang jenius muncul.</p><p><strong>[04:26]</strong> Pempresiden,</p><p><strong>[04:27]</strong> Chris Wandsart,</p><p><strong>[04:28]</strong> P.J. Hayat,</p><p><strong>[04:29]</strong> dan Scott Keken.</p><p><strong>[04:31]</strong> Segetar tahun 2007,</p><p><strong>[04:32]</strong> mereka lagi pusing sendiri</p><p><strong>[04:34]</strong> menghadap ingkit.</p><p><strong>[04:35]</strong> Mereka sadar,</p><p><strong>[04:36]</strong> git powerful banget,</p><p><strong>[04:37]</strong> tapi terlalu elit.</p><p><strong>[04:39]</strong> Kalau mau bikin dunia open-sort bekembang,</p><p><strong>[04:42]</strong> git harus dikuat lebih mudah,</p><p><strong>[04:44]</strong> lebih sosial,</p><p><strong>[04:45]</strong> dan lebih seru.</p><p><strong>[04:47]</strong> Ahirnya,</p><p><strong>[04:48]</strong> mereka bikin idah gila,</p><p><strong>[04:49]</strong> gimana kalau kita gabungin git</p><p><strong>[04:51]</strong> sama platform sosial?</p><p><strong>[04:53]</strong> Bayaangin git di tambah Facebook,</p><p><strong>[04:55]</strong> tapi isinya program meresmuah.</p><p><strong>[04:58]</strong> Mereka bikin prototype pertama git hab,</p><p><strong>[05:00]</strong> hanya dalam hidungan bulan.</p><p><strong>[05:01]</strong> Lalu kenapa namanya git hab?</p><p><strong>[05:04]</strong> Kernah hab,</p><p><strong>[05:05]</strong> berarti pusat kumpul.</p><p><strong>[05:06]</strong> Jadi git hab,</p><p><strong>[05:07]</strong> sama dengan pusat kumpulnya git.</p><p><strong>[05:10]</strong> Awal tahun 2008,</p><p><strong>[05:12]</strong> git hab resmi dilunjurkan.</p><p><strong>[05:14]</strong> Waktu itu,</p><p><strong>[05:15]</strong> nggak ada investor besar,</p><p><strong>[05:16]</strong> nggak ada visi mewah,</p><p><strong>[05:18]</strong> nggak ada strategi marketing ribet.</p><p><strong>[05:20]</strong> Mereka hanya moda semangat,</p><p><strong>[05:22]</strong> kopi,</p><p><strong>[05:23]</strong> dan keyakinan,</p><p><strong>[05:24]</strong> bahwa para developer,</p><p><strong>[05:26]</strong> butuh tempat kolaborasi,</p><p><strong>[05:27]</strong> dan,</p><p><strong>[05:28]</strong> boom,</p><p><strong>[05:29]</strong> git hab langsung viral.</p><p><strong>[05:31]</strong> Para developer open source langsung jatuh cinta,</p><p><strong>[05:34]</strong> karena,</p><p><strong>[05:35]</strong> bisa fork,</p><p><strong>[05:36]</strong> project orang lain dengan gampang.</p><p><strong>[05:38]</strong> Bisa bikin pull request,</p><p><strong>[05:40]</strong> ngasih di teribu si balik.</p><p><strong>[05:42]</strong> Ada star,</p><p><strong>[05:43]</strong> kayak tambah like di Facebook,</p><p><strong>[05:45]</strong> tapi buat project model.</p><p><strong>[05:47]</strong> Ada isu,</p><p><strong>[05:48]</strong> buat diskusi bak,</p><p><strong>[05:49]</strong> atau fitur baru.</p><p><strong>[05:51]</strong> Bisa itu juga muncul kultur sosial coding,</p><p><strong>[05:53]</strong> kolaborasi online sambil pamer code.</p><p><strong>[05:56]</strong> Banyak programmer yang dulunya kerja sendiri,</p><p><strong>[05:59]</strong> sekarang bisa kolaborasi dengan orang dari benar lain.</p><p><strong>[06:02]</strong> Proyek-proyek open source,</p><p><strong>[06:04]</strong> kayak Node.js,</p><p><strong>[06:05]</strong> Bootstrap,</p><p><strong>[06:06]</strong> React,</p><p><strong>[06:07]</strong> langsung ramai di git hab.</p><p><strong>[06:08]</strong> Git hab bikin ngoding terasa kaya main media sosial,</p><p><strong>[06:11]</strong> tapi jauh lebih produktif dan impekful.</p><p><strong>[06:14]</strong> Dari sini lah,</p><p><strong>[06:16]</strong> git hab mulai naik.</p><p><strong>[06:17]</strong> Bukan cuma soal itu,</p><p><strong>[06:19]</strong> tapi,</p><p><strong>[06:20]</strong> sebagai tempat nongkrong virtual</p><p><strong>[06:22]</strong> para developer di seluruh dunia.</p><p><strong>[06:24]</strong> Dan yang lebih keren lagi,</p><p><strong>[06:26]</strong> mereka gak hanya bikin coding lebih mudah,</p><p><strong>[06:28]</strong> tapi juga bikin coding lebih fan.</p><p><strong>[06:30]</strong> Tapi,</p><p><strong>[06:31]</strong> di balik semua kesuksesan ini,</p><p><strong>[06:33]</strong> drama demi drama mulai muncul.</p><p><strong>[06:35]</strong> Dari masalah internal,</p><p><strong>[06:37]</strong> persaingan,</p><p><strong>[06:38]</strong> sampai ketegangan dengan komunitas open source.</p><p><strong>[06:41]</strong> Itu lah yang bakal kita bahas di bagian selajutnya.</p><p><strong>[06:48]</strong> Setelah resmi diluncurkan tahun 2008,</p><p><strong>[06:51]</strong> git hab langsung meledak.</p><p><strong>[06:53]</strong> Bayangin,</p><p><strong>[06:54]</strong> dulu programmer kalau mau kontribusi</p><p><strong>[06:56]</strong> ke projek open source harus ribet.</p><p><strong>[06:58]</strong> Download source code manual,</p><p><strong>[07:00]</strong> kering page liwat email,</p><p><strong>[07:02]</strong> nunggu approval yang lama.</p><p><strong>[07:04]</strong> Dengan git hab,</p><p><strong>[07:05]</strong> semua itu jadi simple banget,</p><p><strong>[07:06]</strong> gampang, cepat,</p><p><strong>[07:08]</strong> dan langsung kelihatan semua orang.</p><p><strong>[07:10]</strong> Selain itu,</p><p><strong>[07:11]</strong> git hab juga nalain konsep sosial coding.</p><p><strong>[07:14]</strong> Bisa follow akun developer lain,</p><p><strong>[07:16]</strong> bisa start projek favorit,</p><p><strong>[07:18]</strong> ada issues dan discussion,</p><p><strong>[07:20]</strong> yang bikin kolaborasi makin terbuka.</p><p><strong>[07:23]</strong> Bisa pamer portofolio-codik,</p><p><strong>[07:25]</strong> ini bikin developer,</p><p><strong>[07:26]</strong> bisa jual diri ke perusahaan.</p><p><strong>[07:29]</strong> Dari situ,</p><p><strong>[07:30]</strong> git hab berubah jadi semacam link ketin</p><p><strong>[07:32]</strong> plus Facebook buat para coder.</p><p><strong>[07:35]</strong> Nggak heran,</p><p><strong>[07:36]</strong> banyak perusahaan akhirnya gecek git hab,</p><p><strong>[07:38]</strong> calon karya 1 sebelum nguhair.</p><p><strong>[07:40]</strong> git hab,</p><p><strong>[07:41]</strong> bikin open source lebih seksi,</p><p><strong>[07:43]</strong> dulu open source itu kesannya serius,</p><p><strong>[07:46]</strong> nerd dan ribet,</p><p><strong>[07:47]</strong> sekarang open source</p><p><strong>[07:49]</strong> bisa jadi trend,</p><p><strong>[07:50]</strong> bisa pamer skill,</p><p><strong>[07:51]</strong> bisa dapat follow words,</p><p><strong>[07:52]</strong> bahkan bisa bikin start up sendiri.</p><p><strong>[07:55]</strong> Komunitas pun jadi makin solid,</p><p><strong>[07:57]</strong> orang orang dari berbagai negara,</p><p><strong>[07:59]</strong> bisa bikin software barang</p><p><strong>[08:01]</strong> tanpa harus ketemu saat kemas kali.</p><p><strong>[08:03]</strong> Ada yang loading sambil minum kopi di kafi cepang,</p><p><strong>[08:06]</strong> ada yang review plurikwa sambil rebahan di Europa.</p><p><strong>[08:09]</strong> Diti di tik ini,</p><p><strong>[08:10]</strong> git hab nggak cuma sekedar host single,</p><p><strong>[08:12]</strong> git hab,</p><p><strong>[08:13]</strong> udah jadi panggung dunia buat programmer,</p><p><strong>[08:16]</strong> tapi di balik kemerlap sosial coding ini,</p><p><strong>[08:19]</strong> ternyata git hab nggak selalu berjalan mulus.</p><p><strong>[08:22]</strong> Ada drama internal yang panas,</p><p><strong>[08:24]</strong> scandal hingga keputusan kontroversial</p><p><strong>[08:27]</strong> yang bikin developer seguninya heboh.</p><p><strong>[08:32]</strong> Di balik ke suksesan git hab</p><p><strong>[08:34]</strong> yang kelihatan mulus dipermukahan,</p><p><strong>[08:36]</strong> ternyata banyak drama yang jarang di ceritain.</p><p><strong>[08:39]</strong> Salah satu kontroversi besar</p><p><strong>[08:41]</strong> terjadi tahun 2014.</p><p><strong>[08:43]</strong> Waktu itu, salah satu kovong nur git hab,</p><p><strong>[08:46]</strong> Tom Preston-Warner terlibat kasus juga</p><p><strong>[08:49]</strong> anplecahan dan diskriminasi terhadap salah satu pekawai wanita.</p><p><strong>[08:53]</strong> Kasus ini bikin hebobangat di komunitas tech.</p><p><strong>[08:56]</strong> Git hab,</p><p><strong>[08:58]</strong> yang tadinya terkenal dengan budaya fun</p><p><strong>[09:00]</strong> dan intlusif,</p><p><strong>[09:01]</strong> tiba-tiba tercering.</p><p><strong>[09:03]</strong> Ahirnya, Tom harus mundur dari git hab.</p><p><strong>[09:06]</strong> Kasus ini bikin banyak orang sadar,</p><p><strong>[09:08]</strong> di balik logok tokiat yang lucu,</p><p><strong>[09:10]</strong> ada konflik internal yang nggak main-main,</p><p><strong>[09:12]</strong> selain itu,</p><p><strong>[09:14]</strong> muncul juga masalah ketergantungan ke git hab.</p><p><strong>[09:17]</strong> Banyak developer mulai havatir,</p><p><strong>[09:19]</strong> kalau semua proyek open source numpuk di satu platform,</p><p><strong>[09:23]</strong> gimana kalau git hab tutup,</p><p><strong>[09:25]</strong> atau berubah jadi berbayar.</p><p><strong>[09:27]</strong> Inilah yang melahirkan munculnya alternatif seperti git lab,</p><p><strong>[09:30]</strong> yang menawarkan opsi self-host</p><p><strong>[09:33]</strong> yang bisa di install di server sendiri.</p><p><strong>[09:35]</strong> Git lab,</p><p><strong>[09:36]</strong> bahkan pernah bikin stand market tinggila.</p><p><strong>[09:38]</strong> Ketika git hab don,</p><p><strong>[09:40]</strong> git lab langsung bikin tit.</p><p><strong>[09:42]</strong> Hey guys, kami nggak addam.</p><p><strong>[09:44]</strong> Kalian bisa pindah ke siksinikapan aja.</p><p><strong>[09:47]</strong> Sontak,</p><p><strong>[09:48]</strong> banyak developer langsung aware dan makin havatir</p><p><strong>[09:50]</strong> soal monopoli git hab.</p><p><strong>[09:52]</strong> Controversi lain,</p><p><strong>[09:53]</strong> ada juga soal kesensorship dan geopoliti.</p><p><strong>[09:56]</strong> Tahun 2019,</p><p><strong>[09:58]</strong> git hab membelokir akun developer dari beberapa negara</p><p><strong>[10:01]</strong> yang terkena sangsi Amerika,</p><p><strong>[10:03]</strong> kaya Iran,</p><p><strong>[10:04]</strong> krimaya,</p><p><strong>[10:05]</strong> dan Suria.</p><p><strong>[10:06]</strong> Hal ini bikin marah banyak developer.</p><p><strong>[10:08]</strong> Karena bertentangan sama spirit open source</p><p><strong>[10:11]</strong> yang seharusnya tanpa baras negara.</p><p><strong>[10:13]</strong> Banyak yang bilang,</p><p><strong>[10:14]</strong> open source,</p><p><strong>[10:15]</strong> seharusnya bibas.</p><p><strong>[10:16]</strong> Kenapa git hab malah tunduk ke politik?</p><p><strong>[10:19]</strong> Tapi drama paling hebor datang tahun 2018.</p><p><strong>[10:22]</strong> Git hab resmi di akusisi oleh Microsoft,</p><p><strong>[10:25]</strong> seharga 7,5 miliar dollar,</p><p><strong>[10:28]</strong> komunitas open source langsung tempar.</p><p><strong>[10:30]</strong> Banyak developer panik.</p><p><strong>[10:32]</strong> Kenapa?</p><p><strong>[10:33]</strong> Karena dulu Microsoft terkena benci open source.</p><p><strong>[10:36]</strong> Bahkan Steve Walmer,</p><p><strong>[10:38]</strong> mantan CEO Microsoft waktu itu,</p><p><strong>[10:40]</strong> pernah bilang,</p><p><strong>[10:41]</strong> Linux itu adalah kanker.</p><p><strong>[10:43]</strong> Sehingga banyak yang takut git hab akan berubah</p><p><strong>[10:45]</strong> jadi platform tertutu di kontrol penuh,</p><p><strong>[10:47]</strong> dan gak lagi pro open source.</p><p><strong>[10:50]</strong> Tapi setelah dipegang satian adalah,</p><p><strong>[10:52]</strong> Microsoft,</p><p><strong>[10:53]</strong> pelan-pelan berubah arah.</p><p><strong>[10:55]</strong> Mereka mulai dungup open source,</p><p><strong>[10:57]</strong> kontrol musik kekernal Linux,</p><p><strong>[10:59]</strong> bikin visikode open source,</p><p><strong>[11:01]</strong> dan maintain banyak proyek di git hab.</p><p><strong>[11:03]</strong> Pelan-pelan, developer pun mulai dulu lagi.</p><p><strong>[11:06]</strong> Dengan segala drama dan kontroversinya,</p><p><strong>[11:09]</strong> git hab tetap berdiri sebagai panggung utama</p><p><strong>[11:11]</strong> para developer dunia.</p><p><strong>[11:13]</strong> Tapi cerita gak berhenti di sini.</p><p><strong>[11:15]</strong> Karena setelah akusisi Microsoft,</p><p><strong>[11:17]</strong> git hab juusru makin ke arah baru yang lebih cangi,</p><p><strong>[11:20]</strong> lebih ai, dan lebih gila.</p><p><strong>[11:26]</strong> Tahun 2018 jadi moment paling kontroversial</p><p><strong>[11:29]</strong> sepanjang sejarah git hab.</p><p><strong>[11:31]</strong> Bayangin aja, platform yang lahir dari semangat open source,</p><p><strong>[11:35]</strong> tiba-tiba diambil alis sama Microsoft,</p><p><strong>[11:37]</strong> perusahaan yang dulu dianggap musuh berbuyu tan open source.</p><p><strong>[11:41]</strong> Banyak developer langsung pardono,</p><p><strong>[11:43]</strong> Hashtag move to git lab, langsung trending.</p><p><strong>[11:46]</strong> Banyak yang buruh-buru backup repositori,</p><p><strong>[11:49]</strong> takut git hab berubah jadi penjara kode.</p><p><strong>[11:51]</strong> Kenapa?</p><p><strong>[11:52]</strong> Karena di masa lalu,</p><p><strong>[11:54]</strong> Microsoft memang agresif banget memmerangi open source.</p><p><strong>[11:57]</strong> Stipol more,</p><p><strong>[11:59]</strong> CEO Microsoft waktu itu bahkan pernah bilang ini.</p><p><strong>[12:01]</strong> Linux itu seperti kanker yang menempel</p><p><strong>[12:04]</strong> ke segala hal yang disentunya,</p><p><strong>[12:06]</strong> dalam arti ke pemilikan interliktual.</p><p><strong>[12:08]</strong> Kalimat ini bikin trauma, banyak developer.</p><p><strong>[12:11]</strong> Tapi, di bawah ke pemimpinan satian adela,</p><p><strong>[12:14]</strong> CEO baru Microsoft.</p><p><strong>[12:16]</strong> Microsoft pun mulai berubah.</p><p><strong>[12:18]</strong> Mereka sadan,</p><p><strong>[12:19]</strong> masa depan software itu open source dan cloud.</p><p><strong>[12:22]</strong> Bahkan,</p><p><strong>[12:23]</strong> Microsoft sekarang jadi salah satu kontri butor terbesar di kerenel Linux.</p><p><strong>[12:27]</strong> Selain itu,</p><p><strong>[12:28]</strong> mereka juga bikin langkah-langkah yang bikin developer</p><p><strong>[12:31]</strong> sedikit-sedikit mulai percaya lagi.</p><p><strong>[12:33]</strong> Kayak,</p><p><strong>[12:34]</strong> bikin visual studio code open source.</p><p><strong>[12:36]</strong> Buka banyak proyek internah ke git hab.</p><p><strong>[12:39]</strong> Lebih transparan soar dc.</p><p><strong>[12:41]</strong> ke masa depan.</p><p><strong>[12:42]</strong> Microsoft juga berinvestasi besar-besaran</p><p><strong>[12:45]</strong> untuk bikin git hab makin ramah di developer.</p><p><strong>[12:47]</strong> Mereka gak ubah git hab jadi platform berbayar penuh.</p><p><strong>[12:50]</strong> Malah ngasih banyak fitur gratis,</p><p><strong>[12:52]</strong> seperti private repogratis,</p><p><strong>[12:54]</strong> unlimited call-abulator,</p><p><strong>[12:56]</strong> fitur fitur tambahan kaya exchange dan code space.</p><p><strong>[13:00]</strong> Di era baru ini,</p><p><strong>[13:01]</strong> git hab bukan cuma tempat hosting code.</p><p><strong>[13:04]</strong> git hab berubah jadi pusat innovasi,</p><p><strong>[13:06]</strong> terutama setelah layarnya teknologi AI.</p><p><strong>[13:09]</strong> Salah satu innovasi paling hebok.</p><p><strong>[13:12]</strong> git hab,</p><p><strong>[13:13]</strong> kopilot.</p><p><strong>[13:14]</strong> Kopilot adalah assistant AI yang bisa bantu nulis code langsung di editor.</p><p><strong>[13:19]</strong> Bahkan,</p><p><strong>[13:20]</strong> kopilot bisa kasih saran kota-kota</p><p><strong>[13:23]</strong> nulis function,</p><p><strong>[13:24]</strong> sampai bikin dokumentasi.</p><p><strong>[13:26]</strong> Kopilot dikembangkan barang open AI,</p><p><strong>[13:29]</strong> teknologi yang sama di balik cak GPT.</p><p><strong>[13:32]</strong> Meskipun banyak yang kagung,</p><p><strong>[13:34]</strong> kopilot juga menuhai kotroversi.</p><p><strong>[13:36]</strong> Kopilot belajar dari miliaran</p><p><strong>[13:38]</strong> baris code open source di git hab.</p><p><strong>[13:41]</strong> Ada yang bilang,</p><p><strong>[13:42]</strong> kopilot melanggar licensi</p><p><strong>[13:44]</strong> karena code open source</p><p><strong>[13:45]</strong> gak boleh diambil sayang naknya.</p><p><strong>[13:47]</strong> Drama baru pun dimulai.</p><p><strong>[13:48]</strong> Tapi di sisi lain,</p><p><strong>[13:50]</strong> kopilot juga munculkan masa depan coding</p><p><strong>[13:52]</strong> yang makin canggi.</p><p><strong>[13:53]</strong> Bahkan,</p><p><strong>[13:54]</strong> banyak yang bilang kopilot bisa</p><p><strong>[13:56]</strong> bikin semua orang bisa coding.</p><p><strong>[13:58]</strong> Aku isi-sisi micro-sau penyata</p><p><strong>[14:00]</strong> jadi detik balik.</p><p><strong>[14:01]</strong> Awalnya di juri gai.</p><p><strong>[14:02]</strong> Tapi sekarang juusru</p><p><strong>[14:03]</strong> bikin git hab, tumbuh lebih besar,</p><p><strong>[14:05]</strong> dan lebih powerful dari sebelumnya.</p><p><strong>[14:09]</strong> Dari amara Linus Torfals,</p><p><strong>[14:11]</strong> lahir git,</p><p><strong>[14:12]</strong> dari frustrasi 4 programer</p><p><strong>[14:14]</strong> lahir lahir lah git hab.</p><p><strong>[14:16]</strong> Sekarang git hab bukan cuma</p><p><strong>[14:18]</strong> tempat simpan kode,</p><p><strong>[14:19]</strong> tapi jadi simbol kolaborasi.</p><p><strong>[14:21]</strong> Tempat lahirnya inovasi</p><p><strong>[14:23]</strong> dan saksi drama</p><p><strong>[14:24]</strong> para developer di seluruh dunia.</p><p><strong>[14:27]</strong> Bagaimana pendapat kalian?</p><p><strong>[14:28]</strong> Tulis di kolom komentar.</p><p><strong>[14:30]</strong> Dan jangan lupa untuk like, share, dan subscribe.</p><p><strong>[14:32]</strong> Jika kalian menyokai pembahasan</p><p><strong>[14:34]</strong> teknologi seperti ini,</p><p><strong>[14:35]</strong> terima kasih sudah menyemak sampai selesai.</p><p><strong>[14:38]</strong> Sampai jumpa di video berikutnya.</p>', '2025-07-14 03:40:34', '2025-07-14 03:42:18', '2025-07-14 03:42:18');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pesan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int NOT NULL,
  `nik` varchar(50) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `kelompok` enum('komisioner','sekretariat') NOT NULL,
  `jabatan_id` int DEFAULT NULL,
  `nama_jabatan_fungsional` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `divisi_id` int DEFAULT NULL,
  `jenis_kepegawaian` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nik`, `nama`, `nip`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `email`, `no_hp`, `kelompok`, `jabatan_id`, `nama_jabatan_fungsional`, `divisi_id`, `jenis_kepegawaian`, `foto`, `created_at`, `updated_at`) VALUES
(2, '5464646464', 'Reno', '94944534354', 'L', 'kk', '2025-07-15', '', '', 'sekretariat', 1, '', 0, 'PNS', NULL, '2025-07-15 02:10:46', '2025-07-15 02:10:46'),
(3, '1234567890123456', 'WEWENG MARETNO, S,Sos', '-', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 3, 'Ketua  (Divisi Keuangan, Umum, Logistik dan Rumah Tangga)', 0, 'PNS', NULL, '2025-07-15 02:47:34', '2025-07-15 03:12:30'),
(4, '1234567890123457', 'M. MUHNI, S.Pd.I', NULL, 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'komisioner', 1, 'Anggota (Divisi Sosialisasi, Pendidikan Pemilih, Partisipasi Masyarakat, Dan Sumber Daya Manusia)', 0, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 03:23:41'),
(5, '1234567890123458', 'MUNJIATUN MUKAROMAH, S.Pd.I', '-', 'L', 'Kebumen', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Anggota (Divisi Hukum Dan Pengawasan)', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(6, '1234567890123459', 'SINOTO HADI WARNO, S.Pt', '-', 'L', 'Banyuwangi', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Anggota (Divisi Teknis Penyelenggaraan)', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(7, '12345678901234510', 'KHAMILIN, S.Pd.SD', NULL, 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'komisioner', 1, 'Anggota (Divisi Perencanaan, Data dan Informasi)', 0, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 03:23:26'),
(8, '198412202009021001', 'RENO TRI JAYA, S.E., M.M', '198412202009021001', 'L', 'Brebes', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Sekretaris', 0, 'PNS', NULL, '2025-07-15 02:47:34', '2025-07-15 09:41:38'),
(9, '197004261998031004', 'HARI SUGIHARTO, S.H., M.H', '197004261998031004', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Kasubbag Teknis Penyelenggaraan Pemilu, Partisipasi dan Hubungan Masyarakat', 0, '', NULL, '2025-07-15 02:47:34', '2025-07-15 05:01:04'),
(10, '197804172003121005', 'DEDY CHRYSWANTO, SE', '197804172003121005', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Kasubbag Keuangan, Umum dan Logistik', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(11, '198205042010121004', 'HERRY FAJAR PURNOMOSIDI, S.E', '198205042010121004', 'L', 'Brebes', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Kasubag Perencanaan, Data dan Informasi', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(12, '198511272010121008', 'TUNGGUL HAMISENA, S.AP', '198511272010121008', 'L', 'Semarang ', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Kasubag Hukum dan SDM', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(13, '198805012015021002', 'ANGGIT PURNOMO, A.Md', '198805012015021002', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Pranata Keuangan APBN Terampil', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(14, '198406072009022007', 'YUNI ARTITI, S.IP ', '198406072009022007', 'L', 'Cilacap ', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penelaah Teknis Kebijakan ', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(15, '198503132009021002', 'ARI SUKENDRO, S.Kom', '198503132009021002', 'L', 'Semarang ', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penata Kelola Sistem dan Teknologi Informasi ', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(16, '198403252009021005', 'DWIPA TRI BUDI, A.Md', '198403252009021005', 'L', 'Pekalongan ', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penata Kelola Sistem dan Teknologi Informasi ', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(17, '199105222015021002', 'DADING ARDHIYANTO, S.IP', '199105222015021002', 'L', 'Kudus', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penata Kelola Sistem dan Teknologi Informasi ', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(18, '197904092009021005', 'HARYONO BUDI SANTOSO, S.E., M.M', '197904092009021005', 'L', 'Boyolali', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penyusun Materi Hukum dan Perundang-Undangan', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(19, '197910182000121001', 'ADI NURDIANSYAH, S.E', '197910182000121001', 'L', 'Ciledug', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 3, 'Penelaah Teknis Kebijakan ', 1, '', NULL, '2025-07-15 02:47:34', '2025-07-15 05:01:19'),
(20, '199309092019031007', 'ZAKKI SETIAWAN, S.H', '199309092019031007', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penata Kelola Sistem dan Teknologi Informasi ', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(21, '199306212020121011', 'ZULFAN HIKAMI, S.H', '199306212020121011', 'L', 'Purbalingga', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penyusun Materi Hukum dan Perundang-Undangan', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(22, '199607082020122012', 'ANNISA NURFITRIANI FATIMAH, S.IP', '199607082020122012', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penelaah Teknis Kebijakan ', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(23, '198910082025211019', 'OKTAF GIAR PURNOMO, S.Kom.I', '198910082025211019', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Penata Kelola Pemilihan Umum Ahli Pertama', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(24, '197903202025211018', 'SUPRAPTO', '197903202025211018', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Pengadministrasi Perkantoran', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34'),
(25, '198606092025211032', 'RIYANTO', '198606092025211032', 'L', 'Cilacap', '1988-12-22', 'budi@example.com', '08123456789', 'sekretariat', 1, 'Pengadministrasi Perkantoran', 2, NULL, NULL, '2025-07-15 02:47:34', '2025-07-15 02:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_aplikasi`
--

CREATE TABLE `pengaturan_aplikasi` (
  `id` int NOT NULL,
  `kunci` varchar(100) NOT NULL,
  `nilai` text,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengaturan_aplikasi`
--

INSERT INTO `pengaturan_aplikasi` (`id`, `kunci`, `nilai`, `keterangan`) VALUES
(1, 'nama_kab_kota', 'Kabupaten Cilacap', 'Nama daerah untuk kop surat'),
(2, 'alamat', 'Jl. MT. Haryono No 75, Cilacap', 'Alamat kantor'),
(3, 'kode_surat_st', 'RT.02.01-ST', 'Kode surat tugas'),
(4, 'kode_surat_spd', 'RT.02.01-SPD', 'Kode surat SPD'),
(5, 'ketua_id', '3', 'ID Pegawai Ketua Komisioner'),
(6, 'sekretaris_id', '8', '4444'),
(8, 'ppkom_id', '5', 'ID Pejabat Pembuat Komitmen'),
(9, 'plt_ketua_id', '3', 'ID Plt Ketua'),
(10, 'plh_ketua_id', '4', 'ID Plh Ketua'),
(11, 'plt_sekretaris', '5', 'ID Plt Sekretaris'),
(12, 'plh_sekretaris_id', '4', 'ID Plh Sekretaris');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_surat_tugas`
--

CREATE TABLE `pengaturan_surat_tugas` (
  `id` int NOT NULL DEFAULT '1',
  `sekretaris_id` int DEFAULT NULL,
  `plt_sekretaris_id` int DEFAULT NULL,
  `plh_sekretaris_id` int DEFAULT NULL,
  `ketua_id` int DEFAULT NULL,
  `plt_ketua_id` int DEFAULT NULL,
  `plh_ketua_id` int DEFAULT NULL,
  `kode_st_ketua` varchar(100) DEFAULT NULL,
  `kode_st_sekretaris` varchar(100) DEFAULT NULL,
  `tampilkan_bulan_romawi` tinyint(1) DEFAULT '1',
  `ppkom_id` int DEFAULT NULL,
  `bendahara_apbn_id` int DEFAULT NULL,
  `bendahara_pilgub_id` int DEFAULT NULL,
  `bendahara_pilbup_id` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengaturan_surat_tugas`
--

INSERT INTO `pengaturan_surat_tugas` (`id`, `sekretaris_id`, `plt_sekretaris_id`, `plh_sekretaris_id`, `ketua_id`, `plt_ketua_id`, `plh_ketua_id`, `kode_st_ketua`, `kode_st_sekretaris`, `tampilkan_bulan_romawi`, `ppkom_id`, `bendahara_apbn_id`, `bendahara_pilgub_id`, `bendahara_pilbup_id`, `updated_at`) VALUES
(1, 22, 22, 22, 4, 7, 4, 'ST-KPU-3301', 'ST-SEK-3301', 1, 13, 22, 15, 15, '2025-07-16 14:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `produk_hukum`
--

CREATE TABLE `produk_hukum` (
  `id` int NOT NULL,
  `no_register` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tags` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nomor` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kategori_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_hukum`
--

INSERT INTO `produk_hukum` (`id`, `no_register`, `judul`, `tags`, `nomor`, `kategori_id`, `tanggal`, `created_at`) VALUES
(39, '1', 'Enam Kabupaten Dibawah Lanal Cilaaaacap', 'mkom', '202232323', 2, '2025-07-10', '2025-07-10 07:25:48');

-- --------------------------------------------------------

--
-- Table structure for table `produk_hukum_file`
--

CREATE TABLE `produk_hukum_file` (
  `id` int NOT NULL,
  `produk_hukum_id` int NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `path` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_hukum_file`
--

INSERT INTO `produk_hukum_file` (`id`, `produk_hukum_id`, `nama`, `file`, `path`) VALUES
(38, 39, 'tes', '1752132348_Document1.pdf', 'uploads/produk_hukum/berita-acara/2025/');

-- --------------------------------------------------------

--
-- Table structure for table `produk_hukum_kategori`
--

CREATE TABLE `produk_hukum_kategori` (
  `id` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_hukum_kategori`
--

INSERT INTO `produk_hukum_kategori` (`id`, `nama`, `created_at`) VALUES
(2, 'Berita Acara', '2025-07-04 16:28:54'),
(4, 'Keputusan KPU Kab Cilacap', '2025-07-10 07:56:51'),
(5, 'Peraturan KPU RI', '2025-07-10 07:57:08'),
(6, 'Keputusan Sekretaris KPU Kab Cilacap', '2025-07-10 07:57:29');

-- --------------------------------------------------------

--
-- Table structure for table `subbagian_sekretariat`
--

CREATE TABLE `subbagian_sekretariat` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `singkatan_subbagian` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subbagian_sekretariat`
--

INSERT INTO `subbagian_sekretariat` (`id`, `nama`, `singkatan_subbagian`, `created_at`, `updated_at`) VALUES
(1, 'Subbag Teknis Penyelenggaran Pemilu & Hukum', 'Subbag TP & Hukum', '2025-07-14 04:09:42', '2025-07-14 04:09:42');

-- --------------------------------------------------------

--
-- Table structure for table `surat_disposisi`
--

CREATE TABLE `surat_disposisi` (
  `id` int NOT NULL,
  `surat_masuk_id` int NOT NULL,
  `dari_user_id` int NOT NULL,
  `ke_user_id` int NOT NULL,
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `status_baca` enum('belum','sudah') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'belum',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int NOT NULL,
  `no_register` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tujuan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `perihal` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nomor_surat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tags` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `berkas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id`, `no_register`, `tujuan`, `perihal`, `nomor_surat`, `tanggal_surat`, `tags`, `berkas`, `created_at`, `updated_at`) VALUES
(3, '1', 'KPU Jateng', 'Perihalnya ', '232/asdasd', '2025-07-10', 'undangan', '2025/1752127806_surat masuk.pdf', '2025-07-10 06:10:06', '2025-07-10 06:10:06');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int NOT NULL,
  `no_agenda` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pengirim` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `perihal` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nomor_surat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_diterima` date NOT NULL,
  `tags` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `berkas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id`, `no_agenda`, `pengirim`, `perihal`, `nomor_surat`, `tanggal_surat`, `tanggal_diterima`, `tags`, `berkas`, `created_at`, `updated_at`) VALUES
(1, '12', 'pengirim', 'Perihal surat', '1212121', '2025-07-09', '2025-07-09', 'sengkeya', '2025/1752048301_produk hukum.pdf', '2025-07-09 08:04:28', '2025-07-09 08:05:01');

-- --------------------------------------------------------

--
-- Table structure for table `surat_tugas`
--

CREATE TABLE `surat_tugas` (
  `id` int NOT NULL,
  `nomor` varchar(100) NOT NULL,
  `jenis_penandatangan` enum('ketua','sekretaris') NOT NULL,
  `nama_penandatangan` varchar(100) NOT NULL,
  `nip_penandatangan` varchar(30) DEFAULT NULL,
  `tempat_ttd` varchar(100) NOT NULL,
  `tanggal_ditandatangani` date DEFAULT NULL,
  `dasar` text NOT NULL,
  `keperluan` text NOT NULL,
  `tanggal_berangkat` date NOT NULL,
  `tanggal_pulang` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `surat_tugas`
--

INSERT INTO `surat_tugas` (`id`, `nomor`, `jenis_penandatangan`, `nama_penandatangan`, `nip_penandatangan`, `tempat_ttd`, `tanggal_ditandatangani`, `dasar`, `keperluan`, `tanggal_berangkat`, `tanggal_pulang`, `created_at`) VALUES
(12, 'nomor', 'ketua', 'adasdsad', '44545', 'cilacap', NULL, 'adad', 'keperluan apa', '2025-07-15', '2025-07-15', '2025-07-15 07:40:44'),
(13, '202232323', 'sekretaris', 'RENO TRI JAYA, S.E., M.M', NULL, 'Cilacap', '2025-07-16', 'jjjj', 'kjjnkn', '2025-07-16', '2025-07-16', '2025-07-16 13:56:24'),
(14, 'asdad', 'ketua', 'WEWENG MARETNO, S,Sos', NULL, 'Cilacap', '2025-07-16', 'tesss', 'perlu', '2025-07-17', '2025-07-14', '2025-07-16 13:57:45'),
(15, '202232323', 'sekretaris', 'RENO TRI JAYA, S.E., M.M', NULL, 'Cilacap', '2025-07-16', 'tesss', 'perlu', '2025-07-16', '2025-07-16', '2025-07-16 14:08:23'),
(16, '202232323', 'ketua', 'WEWENG MARETNO, S,Sos', NULL, 'Cilacap', '2025-07-16', 'asdasda', 'kjjnkn', '2025-07-16', '2025-07-16', '2025-07-16 14:12:35');

-- --------------------------------------------------------

--
-- Table structure for table `surat_tugas_lokasi`
--

CREATE TABLE `surat_tugas_lokasi` (
  `id` int NOT NULL,
  `surat_tugas_id` int NOT NULL,
  `nama_lokasi` varchar(255) NOT NULL,
  `alamat_lokasi` text,
  `kota_lokasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `surat_tugas_lokasi`
--

INSERT INTO `surat_tugas_lokasi` (`id`, `surat_tugas_id`, `nama_lokasi`, `alamat_lokasi`, `kota_lokasi`) VALUES
(4, 12, 'Kecamatan cilut', NULL, NULL),
(5, 13, 'jsjsj', NULL, NULL),
(6, 14, 'siji', NULL, NULL),
(7, 14, 'loro', NULL, NULL),
(8, 14, 'telu', NULL, NULL),
(9, 14, 'papat', NULL, NULL),
(10, 15, 'KPU RI', NULL, NULL),
(11, 15, '', NULL, NULL),
(12, 15, 'Jakarta', NULL, NULL),
(13, 16, 'KPU RI', 'alamat', 'jakarta'),
(14, 16, 'kpu jateng', 'veteran', 'semarang');

-- --------------------------------------------------------

--
-- Table structure for table `surat_tugas_menimbang`
--

CREATE TABLE `surat_tugas_menimbang` (
  `id` int NOT NULL,
  `urutan` int DEFAULT '0',
  `isi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `surat_tugas_menimbang`
--

INSERT INTO `surat_tugas_menimbang` (`id`, `urutan`, `isi`) VALUES
(1, 1, 'Keputusan KPU bla bla\r\nbaris bawah');

-- --------------------------------------------------------

--
-- Table structure for table `surat_tugas_pegawai`
--

CREATE TABLE `surat_tugas_pegawai` (
  `id` int NOT NULL,
  `surat_tugas_id` int NOT NULL,
  `pegawai_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `surat_tugas_pegawai`
--

INSERT INTO `surat_tugas_pegawai` (`id`, `surat_tugas_id`, `pegawai_id`) VALUES
(12, 12, 19),
(13, 12, 13),
(14, 13, 22),
(15, 13, 15),
(16, 15, 15),
(17, 15, 17),
(18, 16, 7),
(19, 16, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `jabatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` enum('admin','operator','pejabat','biasa') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'operator',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `jabatan`, `username`, `password_hash`, `level`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'Administrator', 'Admin Aplikasi', 'admin', '$2y$10$zylKYqtU72B0OakHwHFR.u0A36ZfRaKZbMEjY/ld0NycMWItXrS6.', 'admin', '2025-06-19 21:41:56', '2025-07-16 12:50:17', '2025-07-16 12:50:17'),
(2, 'Operator Satu', 'Operator', 'operator', '$2y$10$Liue3Be50x9yi9Fl6OEGvOtQYDXt3l8.VjbUFzQfNBbh6ZNBV.wxm', 'operator', '2025-06-19 21:41:56', '2025-06-25 17:05:38', NULL),
(8, 'Weweng Maretno', 'Ketua KPU Kab Cilacap', 'weweng', '$2y$10$Liue3Be50x9yi9Fl6OEGvOtQYDXt3l8.VjbUFzQfNBbh6ZNBV.wxm', 'pejabat', '2025-06-19 23:48:27', '2025-06-25 16:18:19', '2025-06-25 16:18:19'),
(9, 'Ari Sukendro', 'Pelaksana Parmas & SDM', 'kendro', '$2y$10$GK74Sf1yGIUMqZC.NN3e9eCK5jh3Stf0QErZyFo.unjQdxBdN3I06', 'biasa', '2025-06-25 14:29:04', '2025-07-13 01:47:52', '2025-07-13 01:47:52'),
(10, 'Reno Tri Jaya', 'Sekretaris', 'reno', '$2y$10$Jz05lfCOsEaEbweqr2myjebgA8lBl7117jd4fi0X79b1eZr0C/yPa', 'pejabat', '2025-06-25 14:29:25', '2025-07-14 03:05:18', '2025-07-14 03:05:18'),
(11, 'Tunggul Hami Sena', 'Kasubbag Parmas & SDM', 'sena', '$2y$10$MFrZUG9v7ZhD/UpMvZwA2OwLMKOceWIpbfEpDYUya13tCU6ysUBKO', 'pejabat', '2025-06-25 14:30:01', '2025-06-25 15:41:00', NULL),
(12, 'Suprapto', 'Pelaksana Subbag TU', 'suprapto', '$2y$10$VbzJcQKG.fj1vS7Hy8G75OlQJuM94x8r6q5VfV1dL6Q.GAWw.ddJm', 'operator', '2025-07-01 08:01:23', '2025-07-13 01:47:08', '2025-07-13 01:47:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berkas_pegawai`
--
ALTER TABLE `berkas_pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `divisi_komisioner`
--
ALTER TABLE `divisi_komisioner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jabatan_komisioner`
--
ALTER TABLE `jabatan_komisioner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jabatan_sekretariat`
--
ALTER TABLE `jabatan_sekretariat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `kegiatan_lampiran`
--
ALTER TABLE `kegiatan_lampiran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `pengaturan_aplikasi`
--
ALTER TABLE `pengaturan_aplikasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kunci` (`kunci`);

--
-- Indexes for table `pengaturan_surat_tugas`
--
ALTER TABLE `pengaturan_surat_tugas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk_hukum`
--
ALTER TABLE `produk_hukum`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `produk_hukum_file`
--
ALTER TABLE `produk_hukum_file`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produk_hukum_id` (`produk_hukum_id`);

--
-- Indexes for table `produk_hukum_kategori`
--
ALTER TABLE `produk_hukum_kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subbagian_sekretariat`
--
ALTER TABLE `subbagian_sekretariat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_disposisi`
--
ALTER TABLE `surat_disposisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `surat_masuk_id` (`surat_masuk_id`),
  ADD KEY `dari_user_id` (`dari_user_id`),
  ADD KEY `ke_user_id` (`ke_user_id`);

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_tugas`
--
ALTER TABLE `surat_tugas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_tugas_lokasi`
--
ALTER TABLE `surat_tugas_lokasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `surat_tugas_id` (`surat_tugas_id`);

--
-- Indexes for table `surat_tugas_menimbang`
--
ALTER TABLE `surat_tugas_menimbang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_tugas_pegawai`
--
ALTER TABLE `surat_tugas_pegawai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `surat_tugas_id` (`surat_tugas_id`),
  ADD KEY `pegawai_id` (`pegawai_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berkas_pegawai`
--
ALTER TABLE `berkas_pegawai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `divisi_komisioner`
--
ALTER TABLE `divisi_komisioner`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jabatan_komisioner`
--
ALTER TABLE `jabatan_komisioner`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jabatan_sekretariat`
--
ALTER TABLE `jabatan_sekretariat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `kegiatan_lampiran`
--
ALTER TABLE `kegiatan_lampiran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pengaturan_aplikasi`
--
ALTER TABLE `pengaturan_aplikasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `produk_hukum`
--
ALTER TABLE `produk_hukum`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `produk_hukum_file`
--
ALTER TABLE `produk_hukum_file`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `produk_hukum_kategori`
--
ALTER TABLE `produk_hukum_kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `subbagian_sekretariat`
--
ALTER TABLE `subbagian_sekretariat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surat_disposisi`
--
ALTER TABLE `surat_disposisi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surat_tugas`
--
ALTER TABLE `surat_tugas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `surat_tugas_lokasi`
--
ALTER TABLE `surat_tugas_lokasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `surat_tugas_menimbang`
--
ALTER TABLE `surat_tugas_menimbang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surat_tugas_pegawai`
--
ALTER TABLE `surat_tugas_pegawai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `kegiatan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produk_hukum`
--
ALTER TABLE `produk_hukum`
  ADD CONSTRAINT `produk_hukum_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `produk_hukum_kategori` (`id`);

--
-- Constraints for table `produk_hukum_file`
--
ALTER TABLE `produk_hukum_file`
  ADD CONSTRAINT `produk_hukum_file_ibfk_1` FOREIGN KEY (`produk_hukum_id`) REFERENCES `produk_hukum` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surat_disposisi`
--
ALTER TABLE `surat_disposisi`
  ADD CONSTRAINT `surat_disposisi_ibfk_1` FOREIGN KEY (`surat_masuk_id`) REFERENCES `surat_masuk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `surat_disposisi_ibfk_2` FOREIGN KEY (`dari_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `surat_disposisi_ibfk_3` FOREIGN KEY (`ke_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surat_tugas_lokasi`
--
ALTER TABLE `surat_tugas_lokasi`
  ADD CONSTRAINT `surat_tugas_lokasi_ibfk_1` FOREIGN KEY (`surat_tugas_id`) REFERENCES `surat_tugas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surat_tugas_pegawai`
--
ALTER TABLE `surat_tugas_pegawai`
  ADD CONSTRAINT `surat_tugas_pegawai_ibfk_1` FOREIGN KEY (`surat_tugas_id`) REFERENCES `surat_tugas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `surat_tugas_pegawai_ibfk_2` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
