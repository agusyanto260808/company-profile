-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2025 at 11:28 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company-profile`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `school_logo` text NOT NULL,
  `school_banner` varchar(200) NOT NULL,
  `school_tagline` varchar(255) NOT NULL,
  `school_description` text NOT NULL,
  `since` date NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `school_name`, `school_logo`, `school_banner`, `school_tagline`, `school_description`, `since`, `created_at`, `updated_at`, `alamat`) VALUES
(7, 'SMKN 3 BANJAR', '1756199183_logo.png', '1756199183_banner.png', 'SMK NEGERI 3 BANJAR BERSAMA KITA BISA', 'SMK Negeri 3 Banjar adalah salah satu sekolah menengah kejuruan terkemuka di Kota Banjar yang berkomitmen mencetak lulusan berkualitas, kompeten, serta siap bersaing di dunia kerja maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.', '2008-06-01', '2025-08-26 02:06:23', '2025-08-26 02:06:23', 'Jl. Julaeni, RT/RW 5/2, Dsn. Langensari, Kel. Langensari, Kec. Langensari, Kota Banjar, Jawa Barat 46341');

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `id` int NOT NULL,
  `image` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`id`, `image`, `title`, `description`, `created_at`, `updated_at`) VALUES
(2, '1756299381.png', 'Juara  1 Futsal Putra  Indor  SC  Langensari', 'Tim futsal SMK Negeri 3 Banjar sukses menorehkan prestasi gemilang dengan menjadi Juara 1 pada ajang futsal di Sport Center Langensari. Kemenangan ini menjadi motivasi bagi para siswa untuk terus berprestasi, baik di bidang akademik maupun non-akademik.', '2024-09-23 01:44:13', '2025-08-25 01:44:13'),
(3, '1756299696.png', 'Juara 2 Voli Putra KAPOLRES CUP X STISIP BP BANJAR 2025', 'Tim Voli Putra SMK Negeri 3 Banjar berhasil meraih Juara 2 pada ajang Kapolres Cup X STISIP BP Banjar 2025, sebuah prestasi yang patut dibanggakan dan menjadi motivasi untuk terus berprestasi di bidang olahraga.', '2025-05-24 13:01:36', '2025-09-10 01:13:28'),
(8, '1757469149_68c0d9dd308dd.png', ' prestasi yg diraih oleh Tim Futsal SMK Negeri 3 Banjar pada lomba Fourfeo Puma Futsal', 'Tim Futsal SMK Negeri 3 Banjar berhasil meraih prestasi membanggakan pada ajang Fourfeo Puma Futsal. Dengan semangat sportivitas dan kekompakan, tim menunjukkan permainan yang solid sejak babak penyisihan hingga partai final. Keberhasilan ini tidak hanya menjadi bukti kerja keras para pemain dan pelatih, tetapi juga memperkuat citra sekolah sebagai lembaga yang mendukung pengembangan bakat dan prestasi siswa di bidang olahraga.', '2025-09-10 01:47:20', '2025-09-10 01:52:29');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint NOT NULL,
  `announcement_title` varchar(255) NOT NULL,
  `announcement_image` text NOT NULL,
  `announcement_description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `announcement_title`, `announcement_image`, `announcement_description`, `created_at`, `updated_at`) VALUES
(6, 'MPLS', '1756265549.png', 'Memulai dengan tahun ajaran baru, tak jarang setiap sekolah memulainya dengan Masa Pengenalan Lingkungan Sekolah (MPLS). Biasanya, MPLS dirancang secara khusus oleh setiap sekolah untuk memperkenalkan siswa terhadap lingkungan, tata tertib siswa, dan budaya yang ada di sekolah. Masa Pengenalan Lingkungan Sekolah merupakan waktu penting bagi seluruh siswa dan siswi baru di tahun ajaran baru. Maka dari itu, SMK Negeri 3 Banjar mengajak seluruh peserta didik baru untuk mengikuti serangkaian acara pada Masa Pengenalan Lingkungan Sekolah Tahun Ajaran 2024/2025.\r\nDengan tema MPLS; Membangun Karakter Disiplin untuk Sukses di Masa Depan, diharapkan siswa-siswi SMK Negeri 3 Banjar dapat menumbuhkan rasa kedisiplinan dalam menjalani dan menaati tata tertib yang ada di Sekolah Menengah Kejuruan Negeri 3 Banjar. \r\nKegiatan MPLS pada hari pertama berlangsung selama kurang lebih 8 jam, para peserta MPLS diwajibkan untuk hadir sebelum pukul 07.00 WIB. Acara yang pertama dimulai dengan kegiatan upacara pembukaan. Pada upacara pembukaan, dilakukannya penyematan peserta dan panitia Masa Pengenalan Lingkungan Sekolah Tahun Ajaran 2024/2025 yang ditandai dengan pelepasan Burung Merpati.', '2024-08-26 03:32:29', '2025-08-27 03:32:29'),
(7, 'MOPK', '1756266034.png', 'Banjar, 21 Juni 2024 – SMK Negeri 3 Banjar kembali menyambut gelombang semangat baru dari calon siswa-siswi yang mengikuti tahapan daftar ulang Penerimaan Peserta Didik Baru (PPDB) tahap 1. Antusiasme tinggi dari para siswa dan orang tua terlihat sejak hari pertama pelaksanaan, menggambarkan betapa besarnya minat dan harapan untuk menjadi bagian dari sekolah yang dikenal dengan berbagai prestasi dan program unggulannya.\r\nPada pagi hari, halaman sekolah sudah dipenuhi oleh calon siswa yang datang bersama orang tua mereka. Mereka tampak bersemangat dan tidak sabar untuk menyelesaikan proses daftar ulang. Panitia PPDB, yang terdiri dari para guru dan staf administrasi, sudah bersiap sejak dini hari untuk memastikan proses berjalan lancar. Stand informasi dan loket-loket pendaftaran pun telah disusun dengan rapi, memudahkan para peserta untuk memperoleh informasi yang dibutuhkan.', '2025-02-17 03:40:34', '2025-02-17 03:40:34'),
(8, 'PPDB', '1756266190.png', 'SMK Negeri 3 Banjar membuka Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2025/2026. Sebagai salah satu sekolah kejuruan unggulan di Kota Banjar, SMKN 3 Banjar berkomitmen mencetak lulusan yang terampil, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan ke jenjang pendidikan lebih tinggi.\r\nPPDB dilaksanakan secara transparan, objektif, dan akuntabel sesuai ketentuan dari Dinas Pendidikan Provinsi Jawa Barat dengan beberapa jalur pendaftaran, antara lain:\r\nJalur Afirmasi (untuk siswa dari keluarga kurang mampu atau berkebutuhan khusus)\r\nJalur Perpindahan Tugas Orang Tua/Wali\r\nJalur Prestasi Akademik maupun Non-Akademik\r\nJalur Zonasi sesuai domisili siswa\r\nSMKN 3 Banjar menawarkan berbagai program keahlian/jurusan unggulan yang relevan dengan kebutuhan industri dan perkembangan teknologi, sehingga lulusan memiliki daya saing tinggi.', '2024-02-24 03:43:10', '2023-02-24 03:43:10');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int NOT NULL,
  `image` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `image`, `title`, `content`, `created_at`, `updated_at`) VALUES
(3, '1756264487.png', 'Sejarah SMKN 3 BANJAR', 'SMK Negeri 3 Banjar,  merupakan salah satu dari 4 SMK Negeri di Kota Banjar. Terletak di jalan Julaeni, Langensari Kota Banjar, dan juga termasuk sekolah favorit,  dan menjadi icon pendidikan di Kota Banjar. Hal ni terlihat terutama pada saat penerimaan siswa baru. Siswa dan siswi lulusan SMP atau MTs dengan nilai tertinggi selalu membanjiri ruang pendaftaran siswa baru,  melebihi daya tampung yang ada.Berbagai prestasi akademik dan non akademik sampai tingkat Nasional banyak diraih setiap tahunnya oleh siswa – siswi SMK Negeri 3 Banjar. \r\nPada awal berdirinya, SMK Negeri 3 Banjar bertempat di SMP PGRI Langen. Sekolah ini berdiri sejak tanggal 1 Juni 2008, dan mulai operasional pada tanggal 20 Juni 2008. Tanggal 20 Juni 2008 inilah yang kemudian ditetapkan sebagai hari jadi SMK Negeri 3 Banjar. Tahun pelajaran 2008/2009 yang merupakan tahun awal penerimaan siswa, Alhamdulillah SMK Negeri 3 Banjar bisa mendapatkan 244 peserta didik yang terbagi dalam 6 kelas dan 3 Kompetensi Keahlian Yakni RPL, TSM, dan MEP. Sejalan dengan perkembangan jaman, SMK Negeri 3 Banjar menata diri menuju sekolah unggul yang berbudaya lingkungan (sekolah Adiwiyata) dan mempromosikan kesehatan (Health Promoting School). Dua hal ini sangat penting dilakukan, mengingat pendidikan lingkungan hidup danpendidikan kesehatan merupakan hal mendasar. Semangat kepedulian terhadap kelestarian lingkungan terus dipupuk dengan berbagai kegiatan sebagai komitmen sekolah terhadap kelestarian sumber daya alam hayati.', '2025-08-25 08:02:22', '2025-08-25 08:02:22'),
(5, '1756644874.png', 'Kegiatan LLDK (Latihan Dasar Kepemimpinan )', 'Kegiatan Latihan Dasar Kepemimpinan (LLDK) di SMK Negeri 3 Banjar dilaksanakan sebagai upaya membentuk jiwa kepemimpinan, kedisiplinan, serta tanggung jawab bagi para siswa. Melalui rangkaian materi, pelatihan, dan simulasi, para peserta didik diberikan bekal keterampilan organisasi, kemampuan berkomunikasi, serta kepekaan sosial yang bermanfaat dalam kehidupan sehari-hari maupun di lingkungan sekolah.', '2025-08-31 12:54:34', '2025-08-31 12:54:34'),
(6, '1756713353.png', 'SMKN 3 Banjar Peringati Hari Santri Nasional dengan Semangat Kebersamaan', 'SMKN 3 Banjar menyelenggarakan peringatan Hari Santri Nasional dengan penuh khidmat dan kebersamaan. Kegiatan yang dilaksanakan pada tanggal 22 Oktober 2025 ini diikuti oleh seluruh siswa, guru, serta staf sekolah.\r\nDalam acara tersebut, siswa dan guru mengenakan busana bernuansa islami sebagai bentuk penghormatan kepada para santri dan ulama yang telah berjuang menjaga persatuan bangsa. Kegiatan dimulai dengan apel pagi dan pembacaan ikrar santri, dilanjutkan dengan tausiyah keagamaan yang memberikan motivasi agar para siswa terus meneladani semangat perjuangan santri.', '2024-02-24 12:57:16', '2025-08-31 12:57:16');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int NOT NULL,
  `icon` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `contact` varchar(100) NOT NULL,
  `link_url` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `icon`, `contact`, `link_url`, `created_at`, `updated_at`, `phone`, `email`) VALUES
(2, 'bi bi-instagram', 'instagram', 'https://www.instagram.com/smkn3banjar/', '2025-08-25 12:08:03', '2025-08-25 12:08:03', '(0265) 2734141', 'smkn3banjar@gmail.com'),
(3, 'bi bi-youtube', 'youTube', 'https://www.youtube.com/@smkn3banjar795', '2025-08-28 04:14:08', '2025-08-28 04:14:08', '085803304703', 'aguss@gmail.com'),
(4, 'bi bi-facebook', 'Facebook', 'https://www.facebook.com/p/SMKN-3-Banjar-100064902391481/?locale=id_ID', '2025-08-28 04:14:51', '2025-08-28 04:14:51', '(0265) 2734141', 'smkn3banjar@ymail.com');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` int NOT NULL,
  `image` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `image`, `description`, `created_at`, `updated_at`, `title`) VALUES
(1, '1756130631.png', 'Siswa Jurusan Teknik Kendaraan Ringan Otomotif (TKRO) SMK Negeri 3 Banjar melaksanakan kegiatan Kunjungan Industri ke Balai Yasa PT. KAI. Kegiatan ini bertujuan menambah wawasan dan pengalaman nyata di dunia kerja, khususnya dalam bidang perawatan, perbaikan, dan rekayasa sistem transportasi perkeretaapian. Dengan kunjungan ini, diharapkan siswa dapat menghubungkan ilmu yang dipelajari di sekolah dengan praktik di industri, serta memotivasi mereka untuk terus meningkatkan kompetensi di bidang otomotif.	', '2025-08-25 14:03:51', '2025-08-25 14:03:51', 'Kunjungan Industri Jurusan TKRO ke Balai Yasa PT. KAI '),
(2, '1756131259.png', 'Jurusan Teknik dan Bisnis Sepeda Motor (TBSM) SMK Negeri 3 Banjar melaksanakan Kunjungan Industri ke Balai Latihan Pendidikan Teknik (BLPT) Yogyakarta tahun 2023. Kegiatan ini bertujuan memberikan pengalaman langsung kepada siswa mengenai perkembangan teknologi, peralatan, dan standar kerja di bidang otomotif modern. Dengan adanya kunjungan ini, siswa diharapkan mampu memperluas wawasan, menambah keterampilan, serta menumbuhkan semangat dalam mempersiapkan diri menghadapi dunia usaha dan dunia industri (DUDI).\r\n	', '2025-08-25 14:14:19', '2025-08-25 14:14:19', 'Kunjungan Industri Jurusan TBSM ke BLPT Jogjakarta 2023'),
(3, '1756135587.png', 'Siswa Jurusan Agribisnis Perikanan Air Tawar (APAT) SMK Negeri 3 Banjar melaksanakan kegiatan Kunjungan Industri ke Balai Pengembangan Teknologi Perikanan Budidaya (BPTPB) Yogyakarta. Kegiatan ini bertujuan menambah wawasan dan pengetahuan peserta didik terkait teknologi budidaya perikanan modern, mulai dari pengelolaan benih, pakan, hingga sistem pemeliharaan yang berstandar industri. Melalui kunjungan ini, diharapkan siswa semakin termotivasi untuk mengembangkan kompetensi, berinovasi, serta siap menghadapi tantangan di dunia usaha dan dunia industri (DUDI).\r\n	', '2025-08-25 15:26:27', '2025-08-25 15:26:27', 'Kunjungan Industri Jurusan APAT ke BPTPB Jogjakarta'),
(4, '1756135610.png', 'SMK Negeri 3 Banjar melaksanakan kegiatan Akreditasi sebagai upaya penjaminan mutu pendidikan. Proses akreditasi ini menjadi sarana evaluasi menyeluruh terhadap kualitas pembelajaran, manajemen sekolah, serta pelayanan kepada peserta didik. Melalui kegiatan ini, seluruh warga sekolah berkomitmen untuk terus meningkatkan standar mutu, relevansi kompetensi keahlian, serta kesiapan lulusan menghadapi dunia usaha dan dunia industri (DUDI). Akreditasi juga menjadi motivasi bagi SMK Negeri 3 Banjar untuk semakin berkembang sebagai sekolah yang unggul, kompeten, dan berdaya saing.\r\n	', '2025-08-25 15:26:50', '2025-08-25 15:26:50', 'Akreditasi SMK Negeri 3 Banjar'),
(5, '1756135636.png', 'SMK Negeri 3 Banjar menyelenggarakan kegiatan Workshop Implementasi Kurikulum sekaligus Kunjungan Industri tahun 2023. Workshop ini bertujuan memperkuat pemahaman guru dalam menerapkan kurikulum terbaru yang berorientasi pada kebutuhan dunia usaha dan dunia industri (DUDI). Sementara itu, Kunjungan Industri dilaksanakan sebagai upaya memberikan pengalaman langsung bagi peserta didik agar mampu mengaitkan teori dengan praktik di lapangan. Melalui kegiatan terpadu ini, diharapkan tercipta sinergi antara sekolah dan industri dalam mempersiapkan lulusan yang kompeten, adaptif, dan siap bersaing di era global.	', '2025-08-25 15:27:16', '2025-08-25 15:27:16', 'Workshop Implementasi Kurikulum dan Kunjungan Industri 2023'),
(6, '1756135657.png', 'Foto bersama tim asesor dengan jajaran guru dan staf SMK Negeri 3 Banjar dalam rangka kegiatan Visitasi Akreditasi. Momen ini menjadi simbol kebersamaan, kekompakan, serta komitmen seluruh warga sekolah dalam menjaga mutu pendidikan dan meningkatkan kualitas layanan pembelajaran di SMK Negeri 3 Banjar.	', '2025-08-25 15:27:37', '2025-08-25 15:27:37', 'Foto Bersama Visitasi Akreditasi SMK Negeri 3 Banjar');

-- --------------------------------------------------------

--
-- Table structure for table `headmasters`
--

CREATE TABLE `headmasters` (
  `id` bigint NOT NULL,
  `headmaster_name` varchar(255) NOT NULL,
  `headmaster_photo` text NOT NULL,
  `headmaster_description` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `headmasters`
--

INSERT INTO `headmasters` (`id`, `headmaster_name`, `headmaster_photo`, `headmaster_description`, `created_at`, `updated_at`) VALUES
(2, ' Rusdiharto, S.P.d', '1756107600.png', 'Alhamdulillahi robbil alamin kami panjatkan kehadlirat Allah SWT, bahwasannya dengan rahmat dan karunia-Nya lah akhirnya Website sekolah ini dengan alamat www.smkn3banjar.sch.id ini dapat kami perbaharui. Kami mengucapkan selamat datang di Website kami Sekolah Menengah Kejuruan Negeri 3 banjar yang saya tujukan untuk seluruh unsur pimpinan, guru, karyawan dan siswa serta khalayak umum guna dapat mengakses seluruh informasi tentang segala profil, aktifitas/kegiatan serta fasilitas sekolah kami. Kami selaku pimpinan sekolah mengucapkan terima kasih kepada tim pembuat Website ini yang telah berusaha untuk dapat lebih memperkenalkan segala perihal yang dimiliki oleh sekolah. Dan tentunya Website sekolah kami masih terdapat banyak kekurangan, oleh karena itu kepada seluruh civitas akademika dan masyarakat umum dapat memberikan saran dan kritik yang membangun demi kemajuan Website ini lebih lanjut. Saya berharap Website ini dapat dijadikan wahana interaksi yang positif baik antar civitas akademika maupun masyarakat pada umumnya sehingga dapat menjalin silaturahmi yang erat disegala unsur. Mari kita bekerja dan berkarya dengan mengharap ridho sang Kuasa dan keikhlasan yang tulus dijiwa demi anak bangsa. Terima kasih semoga Allah ‘Azza Wa Jalla menyertai doa kita semua……amin.\r\n', '2025-08-25 07:40:00', '2025-08-25 07:40:00');

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

CREATE TABLE `majors` (
  `id` bigint NOT NULL,
  `major_name` varchar(255) NOT NULL,
  `major_image` text NOT NULL,
  `major_description` text NOT NULL,
  `head` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `major_name`, `major_image`, `major_description`, `head`, `created_at`, `updated_at`) VALUES
(1, 'PPLG (Pengembangan Perangakt Lunak dan GIM)', '1756177851.png', 'Pengembangan Perangakt Lunak dan GIM\r\nRPL adalah singkatan dari Rekayasa Perangkat Lunak dan merupakan sebuah jurusan yang ada di Sekolah Menengah Kejuruan (SMK). RPL adalah sebuah jurusan yang mempelajari dan mendalami semua cara-cara pengembangan perangkat lunak termasuk pembuatan, pemeliharaan, manajemen organisasi pengembangan perangkat lunak dan manajemen kualitas. Bukan hanya itu, RPL juga berkaitan dengan software komputer mulai dari pembuatan website, aplikasi, game dan semua yang berkaitan dengan pemrograman dengan menguasai bahasa pemrograman tersebut. Intinya RPL tidak akan jauh-jauh dari tiga hal yaitu Coding, Desain dan Algoritma yang akan menjadi kunci keberhasilan rekayasa perangkat\r\n', 'Yasrifan Mahzar Nurisa, S.Kom.', '2025-08-25 02:52:11', '2025-08-25 02:52:11'),
(2, 'APHP (Agribisnis Pengolahan Hasil Pertanian)', '1756177873.png', 'Agribisnis Pengolahan Hasil Pertanian\r\nAgribisnis Pengolahan Hasil Pertanian atau biasa disingkat dengan APHP merupakan kompetensi keahlian yang mempelajari bagaimana pengolahan hasil tani hingga menjadi suatu produk yang memiliki nilai jual tinggi, termasuk bagaimana penjualan produk tersebut. Di Indonesia, kompetensi ini sebenarnya sangat di perlukan. Pasalnya, di Indonesia merupakan salah satu Negara Agraris yang akan akan potensi hasil pertanian', ' Dwi Astuti, ST', '2025-08-26 03:11:13', '2025-08-26 03:11:13'),
(3, 'TBSM (Teknik Bisnis Sepeda Motor)', '1756177890.png', 'Teknik Bisnis Sepeda Motor\r\nTeknik dan Bisnis Sepeda Motor adalah kompetensi keahlian pada Bidang Studi Keahlian Teknologi dan Rekayasa Program Studi Keahlian Teknik Otomotif yang menekankan pada keterampilan pelayanan jasa mekanik kendaraan sepeda motor roda dua. Kompetensi Keahlian Teknik dan Bisnis Sepeda Motor menyiapkan peserta didik untuk bekerja pada bidang pekerjaan yang dikelola oleh badan, instansi atau perusahaan maupun pribadi (wirausaha).', 'Wagino, S.Pd', '2025-08-26 03:11:30', '2025-08-26 03:11:30'),
(4, 'TKRO (Teknik Kendaraan Ringan Otomotif)', '1756177986.png', 'Teknik Kendaraan Ringan Otomotif\r\nTeknik Kendaraan Ringan Otomotif (TKRO) merupakan kompetensi keahlian pada rumpun program keahlian teknik otomotif. Beberapa tahun lalu mungkin kita familiar dan mengenal jurusan ini dengan Teknik Otomotif. Jadi Jurusan ini memfokuskan peserta didiknya dalam bidang otomotif khususnya mobil baik niaga maupun penumpang. Siswa akan dibekali keterampilan seperti melakukan perawatan dan perbaikan komponen mobil sampai dengan perbaikan mobil sesuai dengan standar yang ditetapkan.\r\n\r\n', 'Danu Sujiwa, ST', '2025-08-26 03:13:06', '2025-08-26 03:13:06'),
(5, 'AKL (Akuntansi dan Keuangan Lembaga)', '1756178007.png', 'Akuntansi dan Keuangan Lembaga\r\nProgram Keahlian Akuntansi dan Keuangan Lembaga secara umum memberikan keterampilan kepada peserta didik untuk mengelola dan melakukan pencatatan keuangan secara manual maupun komputerisasi, dan membekali peserta dengan keterampilan akuntansi, mengelola transaksi keuangan, pajak dan membentuk siswa yang bersikap mandiri dan berkarakter sehingga lulusannya dapat menjadi staff accounting yang handal', ' Diki Zaitun, M.Pd.', '2025-08-26 03:13:27', '2025-08-26 03:13:27'),
(6, 'APAT (Agribisnis Perikanan Air Tawar)', '1756178024.png', 'Agribisnis Perikanan Air Tawar\r\nAgribisnis Perikanan Air Tawar atau sering juga disebut dengan APAT adalah jurusan yang mempelajari proses pemeliharaan dan pengelolaan ikan air tawar untuk kepentingan usaha. Mata pelajaran yang diberikan antara lain Dasar-dasar budidaya perikanan, Teknik pengembangbiakan komoditas Perikanan Air Tawar, serta hasil perikanan dan kewirausahaan', 'Wahyudin Abdul Hadi, STP', '2025-08-26 03:13:44', '2025-08-26 03:13:44');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `phone` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `name`, `email`, `message`, `created_at`, `updated_at`, `phone`) VALUES
(9, 'zahraa', 'agusyanto2719@gmail.com', 'agussssssssssssssssss', '2025-08-29 02:20:49', '2025-08-29 02:20:49', ''),
(10, 'agus yanto', 'agus@gmail.com', 'agujsmakmcksnmc', '2025-07-29 06:50:46', '2025-08-29 06:50:46', ''),
(11, 'we', 'ccc@gmail.com', 'w', '2025-01-30 23:28:32', '2025-08-30 23:28:32', ''),
(14, 'agus yanto', 'agusyanto2719@gmail.com', 'sxad', '2025-09-04 08:34:13', '2025-09-04 08:34:13', '085803304706'),
(15, 'agus yanto', 'admin99@gmail.com', 'ervgfx', '2025-09-04 08:43:41', '2025-09-04 08:43:41', '085803304706'),
(16, 'agus yanto', 'aguss@gmail.com', 'kkkkkk\r\n\r\n', '2025-09-04 08:45:53', '2025-09-04 08:45:53', '(0265) 2734141'),
(17, 'llasx', 'agus@gmail.com', 'sdvc', '2025-09-08 07:44:29', '2025-09-08 07:44:29', '1325545');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` int NOT NULL,
  `icon` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `link_url` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `icon`, `title`, `link_url`, `created_at`, `updated_at`) VALUES
(1, 'fab fa-tiktok', 'tiktok', 'http://localhost/lauwba-php/company-profile/backend/pages/social_media/create.php', '2025-08-25 03:23:27', '2025-08-25 03:23:27');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint NOT NULL,
  `teacher_name` varchar(255) NOT NULL,
  `teacher_photo` text NOT NULL,
  `teacher_major` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `kelamin` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teacher_name`, `teacher_photo`, `teacher_major`, `created_at`, `updated_at`, `kelamin`) VALUES
(2, 'Resi Dwi Apriani Irwanto, S.Si', '1756174512.png', 'IPAS', '2025-08-25 08:38:21', '2025-08-25 08:38:21', 'Perempuan'),
(3, 'Jamaludin, S.Pd.I', '1756174550.png', 'PAI', '2025-08-26 02:15:50', '2025-08-26 02:15:50', 'Laki-Laki'),
(4, 'Enceng Asikin, S.Pd', '1756174577.png', 'OLAHRAGA', '2025-08-26 02:16:17', '2025-08-26 02:16:17', 'Laki-Laki'),
(5, 'Elita Budi Kusumaningsih, S.Pd', '1756174605.png', 'MATEMATIKA', '2025-08-26 02:16:45', '2025-08-26 02:16:45', 'Perempuan'),
(6, 'Dian Dachniar, SH', '1756174633.png', 'PPKN', '2025-08-26 02:17:13', '2025-08-26 02:17:13', 'Perempuan'),
(7, 'Dewi Rahmat Agustini, S.Pd', '1756174654.png', 'PPKN', '2025-08-26 02:17:34', '2025-08-26 02:17:34', 'Perempuan'),
(8, 'Danu Sujiwa, ST', '1756174682.png', 'TKRO', '2025-08-26 02:18:02', '2025-08-26 02:18:02', 'Laki-Laki'),
(9, 'Cipto Rahayu, S.Pd', '1756174721.png', 'MATEMATIKA', '2025-08-26 02:18:41', '2025-08-26 02:18:41', 'Laki-Laki'),
(11, 'Wati Priyani, S.Pd', '1756708391.png', 'MATEMATIKA', '2025-09-01 06:33:11', '2025-09-01 06:33:11', 'Perempuan'),
(12, 'Wasis Pribadhy, S.Pd', '1756708421.png', 'IPAS', '2025-09-01 06:33:41', '2025-09-01 06:33:41', 'Laki-Laki'),
(13, 'Yusep Yanuar Sanjaya, S.Pd', '1756708458.png', 'BAHASA INGGRIS', '2025-09-01 06:34:18', '2025-09-01 06:34:18', 'Laki-Laki'),
(14, 'Reni Astuti, S.Pd', '1756708515.png', 'BAHASA INGGRIS', '2025-09-01 06:35:15', '2025-09-01 06:35:15', 'Perempuan'),
(15, 'Rismayanti Adinda Wiguna, S.Pd', '1756708581.png', 'BAHASA SUNDA', '2025-09-01 06:36:21', '2025-09-01 06:36:21', 'Perempuan'),
(16, 'Neng Aneu Mega DNA, S.Pd', '1756708611.png', 'BAHASA INGGRIS', '2025-09-01 06:36:51', '2025-09-01 06:36:51', 'Perempuan'),
(17, 'Yuliana Ayu Safitri, S.Pd, M.Pd', '1756708690.png', 'BAHASA JEPANG', '2025-09-01 06:38:10', '2025-09-01 06:38:10', 'Perempuan'),
(18, 'Azka Dalila Nurlimatin, S.Pd', '1756708739.png', 'BAHASA JEPANG', '2025-09-01 06:38:59', '2025-09-01 06:38:59', 'Perempuan');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `status` varchar(255) NOT NULL,
  `message` varchar(200) NOT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT '5',
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `status`, `message`, `rating`, `created_at`, `updated_at`, `image`) VALUES
(5, 'agus yanto', 'Alumni', 'Belajar di sekolah ini membuat saya lebih percaya diri dan berprestasi. Guru-gurunya sabar, ramah, dan selalu mendukung kami untuk berkembang. ', 3, '2025-08-26 04:33:32', '2025-08-26 04:33:32', '1756193425.png'),
(6, 'Ratna', 'Alumni', 'Sekolah ini memberikan fondasi yang kuat bagi saya, baik secara akademik maupun moral saya merasa bangga sekolah disitu dapat merubah sikap saya\r\n\r\n\r\n', 4, '2025-08-26 04:34:14', '2025-08-26 04:34:14', '1756454776.png'),
(7, 'Putri', 'Orang Tua Reni', 'Di sekolah ini saya merasa nyaman belajar. Guru-gurunya sabar, teman-temannya suportif, dan banyak kegiatan seru yang membuat saya semakin percaya diri.', 5, '2025-08-26 06:19:43', '2025-08-26 06:19:43', '1756193462.png'),
(8, 'Ayu', 'Alumni', 'Sekolah ini membuat saya berani bermimpi lebih besar. Dari mengikuti lomba, organisasi, sampai kegiatan ekstrakurikuler, semua memberi pengalaman berharga.', 4, '2025-08-26 06:20:35', '2025-08-26 06:20:35', '1756193474.png'),
(9, 'Resti', 'Alumni', 'Setiap hari saya semangat ke sekolah karena suasananya menyenangkan. Lingkungan bersih, aman, dan penuh dengan motivasi untuk berprestasi.\r\n', 4, '2025-08-26 06:21:49', '2025-08-26 06:21:49', '1756193485.png'),
(10, 'faiq', 'Orang Tua winda', 'Belajar di sini tidak membosankan. Guru mengajar dengan cara kreatif, ada praktik langsung, diskusi, dan project bersama teman-teman', 5, '2025-08-26 06:22:38', '2025-08-26 06:22:38', '1756193493.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `role` enum('admin','staf') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`, `role`) VALUES
(8, 'agus', 'admin@gmail.com', '2', '2025-09-04 01:45:06', '2025-09-10 02:38:32', 'admin'),
(9, 'budi', 'staf@gmail.com', '1', '2025-09-04 01:45:06', '2025-09-10 02:38:40', 'staf');

-- --------------------------------------------------------

--
-- Table structure for table `user_activity`
--

CREATE TABLE `user_activity` (
  `id` bigint NOT NULL,
  `user_id` bigint NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `activity` varchar(50) NOT NULL,
  `login_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `logout_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_activity`
--

INSERT INTO `user_activity` (`id`, `user_id`, `created_at`, `activity`, `login_at`, `logout_at`, `ip_address`, `user_agent`, `description`) VALUES
(21, 8, '2025-09-03 13:36:52', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(22, 8, '2025-09-03 13:37:05', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(23, 8, '2025-09-03 13:37:29', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(24, 8, '2025-09-03 13:38:31', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(25, 8, '2025-09-03 13:40:27', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(26, 8, '2025-09-03 13:41:11', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(27, 8, '2025-09-03 13:42:58', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(28, 8, '2025-09-03 13:48:38', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(29, 8, '2025-09-03 13:51:05', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(30, 9, '2025-09-03 13:54:16', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(31, 8, '2025-09-03 13:55:29', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(32, 8, '2025-09-03 13:56:05', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(33, 8, '2025-09-03 15:25:44', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(34, 8, '2025-09-03 15:26:18', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(35, 9, '2025-09-03 15:27:08', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(36, 8, '2025-09-03 15:27:29', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(37, 8, '2025-09-03 15:28:12', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(38, 8, '2025-09-03 15:28:24', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(39, 8, '2025-09-04 01:24:02', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(40, 9, '2025-09-04 02:32:21', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(41, 9, '2025-09-04 02:32:33', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(42, 8, '2025-09-04 02:42:53', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(43, 8, '2025-09-04 02:51:22', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(44, 9, '2025-09-04 02:51:40', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(45, 8, '2025-09-04 02:52:18', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(46, 9, '2025-09-04 02:54:50', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(47, 8, '2025-09-04 02:57:52', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(48, 9, '2025-09-04 03:02:00', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(49, 8, '2025-09-04 03:05:49', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(50, 8, '2025-09-04 03:07:29', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(51, 8, '2025-09-04 03:33:15', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(52, 8, '2025-09-08 02:03:40', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(53, 8, '2025-09-08 07:02:07', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(54, 9, '2025-09-09 02:30:19', 'logout', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(55, 8, '2025-09-09 02:52:03', 'login', '2025-09-09 08:01:27', NULL, NULL, NULL, ''),
(56, 8, '2025-09-09 04:20:36', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about ID '),
(57, 8, '2025-09-09 04:21:43', 'destroy', '2025-09-09 08:01:27', NULL, NULL, NULL, 'Menghapus data about ID 12'),
(58, 8, '2025-09-09 04:24:42', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about ID '),
(59, 8, '2025-09-09 04:25:21', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about ID '),
(60, 8, '2025-09-09 04:25:49', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about ID '),
(61, 8, '2025-09-09 04:28:50', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about ID '),
(62, 8, '2025-09-09 04:29:52', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about ID '),
(63, 8, '2025-09-09 04:32:13', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about ID 29'),
(64, 8, '2025-09-09 04:35:48', 'update', '2025-09-09 08:01:27', NULL, NULL, NULL, 'mengupdate data about ID 0'),
(65, 8, '2025-09-09 04:36:48', 'update', '2025-09-09 08:01:27', NULL, NULL, NULL, 'mengupdate data about'),
(66, 8, '2025-09-09 04:36:59', 'update', '2025-09-09 08:01:27', NULL, NULL, NULL, 'mengupdate data about'),
(67, 8, '2025-09-09 06:04:05', 'create', '2025-09-09 08:01:27', NULL, NULL, NULL, 'menambah data about'),
(68, 8, '2025-09-09 06:04:29', 'update', '2025-09-09 08:01:27', NULL, NULL, NULL, 'mengupdate data about'),
(69, 8, '2025-09-09 06:04:40', 'logout', '2025-09-09 08:01:27', '2025-09-09 08:01:35', NULL, NULL, 'Menghapus data about ID 30'),
(70, 9, '2025-09-09 08:06:28', 'logout', '2025-09-09 08:06:28', '2025-09-09 08:12:23', '::1', NULL, 'User berhasil login'),
(71, 8, '2025-09-09 08:12:30', 'logout', '2025-09-09 08:12:30', '2025-09-09 08:12:35', '::1', NULL, 'User berhasil login'),
(72, 9, '2025-09-09 08:12:42', 'logout', '2025-09-09 08:12:42', '2025-09-09 08:21:40', '::1', NULL, 'User berhasil login'),
(73, 8, '2025-09-09 08:21:46', 'login', '2025-09-09 08:21:46', NULL, '::1', NULL, 'User berhasil login'),
(74, 8, '2025-09-09 08:33:04', 'update', '2025-09-09 08:33:04', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 9'),
(75, 8, '2025-09-09 08:33:28', 'update', '2025-09-09 08:33:28', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 9'),
(76, 8, '2025-09-09 08:33:39', 'update', '2025-09-09 08:33:39', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 9'),
(77, 8, '2025-09-09 08:33:47', 'update', '2025-09-09 08:33:47', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 8'),
(78, 8, '2025-09-09 08:33:56', 'update', '2025-09-09 08:33:56', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 9'),
(79, 8, '2025-09-09 08:34:14', 'logout', '2025-09-09 08:34:14', '2025-09-09 08:35:24', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 9'),
(80, 8, '2025-09-09 08:35:34', 'logout', '2025-09-09 08:35:34', '2025-09-09 08:35:40', '::1', NULL, 'User berhasil login'),
(81, 9, '2025-09-09 08:35:45', 'logout', '2025-09-09 08:35:45', '2025-09-09 08:36:54', '::1', NULL, 'User berhasil login'),
(82, 8, '2025-09-09 08:36:59', 'login', '2025-09-09 08:36:59', NULL, '::1', NULL, 'User berhasil login'),
(83, 8, '2025-09-09 08:37:12', 'update', '2025-09-09 08:37:12', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 8'),
(84, 8, '2025-09-09 08:38:01', 'update', '2025-09-09 08:38:01', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 9'),
(85, 8, '2025-09-09 08:38:07', 'update', '2025-09-09 08:38:07', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Mengupdate data user dengan ID 9'),
(86, 8, '2025-09-09 08:57:52', 'update', '2025-09-09 08:57:52', NULL, NULL, NULL, 'Mengupdate achievementsID 4'),
(87, 8, '2025-09-09 08:57:58', 'delete', '2025-09-09 08:57:58', NULL, NULL, NULL, 'Menghapus data achievements ID 4'),
(88, 8, '2025-09-10 01:13:05', 'login', '2025-09-10 01:13:05', NULL, '::1', NULL, 'User berhasil login'),
(89, 8, '2025-09-10 01:13:16', 'update', '2025-09-10 01:13:16', NULL, NULL, NULL, 'mengupdate data about'),
(90, 8, '2025-09-10 01:13:28', 'update', '2025-09-10 01:13:28', NULL, NULL, NULL, 'Mengupdate achievementsID 3'),
(91, 8, '2025-09-10 01:13:41', 'create', '2025-09-10 01:13:41', NULL, NULL, NULL, 'Menambah data achievements (h)'),
(92, 8, '2025-09-10 01:13:46', 'delete', '2025-09-10 01:13:46', NULL, NULL, NULL, 'Menghapus data achievements ID 7'),
(93, 8, '2025-09-10 01:13:58', 'update', '2025-09-10 01:13:58', NULL, NULL, NULL, 'mengupdate data announcements'),
(94, 8, '2025-09-10 01:15:02', 'create', '2025-09-10 01:15:02', NULL, NULL, NULL, 'menambah data announcements'),
(95, 8, '2025-09-10 01:15:07', 'update', '2025-09-10 01:15:07', NULL, NULL, NULL, 'mengupdate data announcements'),
(96, 8, '2025-09-10 01:15:12', 'delete', '2025-09-10 01:15:12', NULL, NULL, NULL, 'menghapus data announcements'),
(97, 8, '2025-09-10 01:24:39', 'login', '2025-09-10 01:24:39', NULL, '::1', NULL, 'User berhasil login'),
(98, 8, '2025-09-10 01:47:20', 'create', '2025-09-10 01:47:20', NULL, NULL, NULL, 'Menambah data achievements'),
(99, 8, '2025-09-10 01:47:39', 'update', '2025-09-10 01:47:39', NULL, NULL, NULL, 'Mengupdate achievementsID 8'),
(100, 8, '2025-09-10 01:50:57', 'update', '2025-09-10 01:50:57', NULL, NULL, NULL, 'Mengupdate achievementsID 8'),
(101, 8, '2025-09-10 01:52:29', 'update', '2025-09-10 01:52:29', NULL, NULL, NULL, 'Mengupdate achievementsID 8'),
(102, 8, '2025-09-10 01:54:12', 'update', '2025-09-10 01:54:12', NULL, NULL, NULL, 'mengupdate data testimonials'),
(103, 8, '2025-09-10 01:54:28', 'update', '2025-09-10 01:54:28', NULL, NULL, NULL, 'mengupdate data testimonials'),
(104, 8, '2025-09-10 01:54:52', 'update', '2025-09-10 01:54:52', NULL, NULL, NULL, 'mengupdate data testimonials'),
(105, 8, '2025-09-10 01:55:19', 'update', '2025-09-10 01:55:19', NULL, NULL, NULL, 'mengupdate data testimonials'),
(106, 8, '2025-09-10 01:55:37', 'update', '2025-09-10 01:55:37', NULL, NULL, NULL, 'mengupdate data testimonials'),
(107, 8, '2025-09-10 01:55:45', 'logout', '2025-09-10 01:55:45', '2025-09-10 02:27:21', NULL, NULL, 'mengupdate data testimonials'),
(108, 9, '2025-09-10 02:27:33', 'login', '2025-09-10 02:27:33', NULL, '::1', NULL, 'User berhasil login'),
(109, 9, '2025-09-10 02:31:24', 'create', '2025-09-10 02:31:24', NULL, NULL, NULL, 'menambah data testimonials'),
(110, 8, '2025-09-10 02:32:02', 'delete', '2025-09-10 02:32:02', NULL, NULL, NULL, 'menghapus data testimonials'),
(111, 8, '2025-09-10 02:42:47', 'create', '2025-09-10 02:42:47', NULL, NULL, NULL, 'menambah data about'),
(112, 8, '2025-09-10 02:43:01', 'delete', '2025-09-10 02:43:01', NULL, NULL, NULL, 'Menghapus data about ID 31'),
(113, 8, '2025-09-15 01:55:47', 'logout', '2025-09-15 01:55:47', '2025-09-15 01:56:14', '::1', NULL, 'User berhasil login'),
(114, 9, '2025-09-15 01:58:50', 'logout', '2025-09-15 01:58:50', '2025-09-15 01:58:57', '::1', NULL, 'User berhasil login'),
(115, 8, '2025-09-15 01:59:07', 'login', '2025-09-15 01:59:07', NULL, '::1', NULL, 'User berhasil login'),
(116, 8, '2025-11-24 13:20:43', 'login', '2025-11-24 13:20:43', NULL, '::1', NULL, 'User berhasil login'),
(117, 8, '2025-11-24 13:21:30', 'login', '2025-11-24 13:21:30', NULL, '::1', NULL, 'User berhasil login'),
(118, 8, '2025-11-24 13:22:55', 'login', '2025-11-24 13:22:55', NULL, '::1', NULL, 'User berhasil login'),
(119, 8, '2025-11-24 13:23:11', 'login', '2025-11-24 13:23:11', NULL, '::1', NULL, 'User berhasil login'),
(120, 8, '2025-11-24 13:23:57', 'login', '2025-11-24 13:23:57', NULL, '::1', NULL, 'User berhasil login'),
(121, 8, '2025-11-24 13:39:32', 'login', '2025-11-24 13:39:32', NULL, '::1', NULL, 'User berhasil login'),
(122, 8, '2025-11-24 13:44:46', 'login', '2025-11-24 13:44:46', NULL, '::1', NULL, 'User berhasil login'),
(123, 8, '2025-11-24 13:45:48', 'login', '2025-11-24 13:45:48', NULL, '::1', NULL, 'User berhasil login'),
(124, 8, '2025-11-24 13:46:55', 'login', '2025-11-24 13:46:55', NULL, '::1', NULL, 'User berhasil login'),
(125, 8, '2025-11-24 13:49:50', 'logout', '2025-11-24 13:49:50', '2025-11-24 13:51:05', '::1', NULL, 'User berhasil login'),
(126, 9, '2025-11-24 13:51:13', 'login', '2025-11-24 13:51:13', NULL, '::1', NULL, 'User berhasil login'),
(127, 8, '2025-11-25 02:36:51', 'login', '2025-11-25 02:36:51', NULL, '::1', NULL, 'User berhasil login');

-- --------------------------------------------------------

--
-- Table structure for table `visi_missions`
--

CREATE TABLE `visi_missions` (
  `id` bigint NOT NULL,
  `category` enum('visi','misi') NOT NULL,
  `text` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `visi_missions`
--

INSERT INTO `visi_missions` (`id`, `category`, `text`, `created_at`, `updated_at`) VALUES
(1, 'visi', 'MENGHASILKAN LULUSAN YANG KOMPETITIF DAN BERAKHLAK MULIA', '2025-08-26 03:38:58', '2025-08-26 03:38:58'),
(2, 'misi', 'MENINGKATKAN PROFESIONALITAS GURU DAN TENAGA KEPENDIDIKAN MENANAMKAN SOFT SKILLS DAN HARD SKILLS PADA PESERTA DIDIK MENYEDIAKAN FASILITAS PEMBELAJARAN YANG REPRESENTATIF MELALUI PROGRAM REVITALISASI SMK MENCIPTAKAN LINGKUNGAN YANG SEHAT, AMAN, RINDANG, DAN INDAH MENJALIN KERJASAMA YANG OPTIMAL DENGAN INDUSTRI DAN DUNIA KERJA  ', '2025-08-26 03:39:15', '2025-08-26 03:39:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `headmasters`
--
ALTER TABLE `headmasters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `majors`
--
ALTER TABLE `majors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visi_missions`
--
ALTER TABLE `visi_missions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `headmasters`
--
ALTER TABLE `headmasters`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `majors`
--
ALTER TABLE `majors`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_activity`
--
ALTER TABLE `user_activity`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `visi_missions`
--
ALTER TABLE `visi_missions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
