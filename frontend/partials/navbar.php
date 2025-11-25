<?php
include __DIR__ . '/../../config/connection.php';
$contacts = "SELECT * FROM contacts";
$result = mysqli_query($connect, $contacts) or die(mysqli_error($connect));
$item = $result->fetch_object();
?>


<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

            <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">

                <h1 class="sitename ms-2">SMKN 3 BANJAR</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Beranda</a></li>
                    <li><a href="#about">Tentang kami</a></li>

                    <li><a href="#headmasters">Kepala Sekolah</a></li>
                    <!-- <li><a href="#services">Services</a></li> -->
                    <!-- <li><a href="#portfolio">Portfolio</a></li> -->


                    <!-- <li><a href="#pricing">Pricing</a></li> -->
                    <!-- <li><a href="#blog">Blog</a></li>
                    <li><a href="#teachers">Guru</a></li> -->
                    <li class="dropdown"><a href="#"><span>Informasi</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="#announcements">Pengumuman</a></li>
                            <li><a href="#achievements">Penghargaan</a></li>
                            <li><a href="#majors">Jurusan</a></li>
                            <li><a href="#visi_missions">Visi Misi</a></li>
                            <li><a href="#galleries">Galeri</a></li>
                            <li><a href="#testimonials">Testimonial</a></li>
                            <li><a href="#teachers">Guru</a></li>
                            <li><a href="#blogs">Berita</a></li>

                           
                        </ul>
                    </li>
                    <li><a href="#contact">Hubungi</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="header-social-links">
                <a href="https://www.youtube.com/@smkn3banjar795/about" target="blank"><i class="bi bi-youtube"></i></a>
                <a href="https://www.facebook.com/p/SMKN-3-Banjar-100064902391481/?locale=id_ID" target="blank"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/smkn3banjar/" target="blank"><i class="bi bi-instagram"></i></a>
            </div>

        </div>
    </header>

    <style>
        #header {
            background-color: #212529;
            /* warna gelap solid */
            /* atau bisa pakai warna lain */
            background-color: #ffffff;
            transition: background-color 0.3s ease;
            /* biar halus saat scroll */
        }

        #header {
            background-color: #212529;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
    </style>