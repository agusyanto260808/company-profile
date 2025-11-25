<?php
include __DIR__ . '/../../config/connection.php';

// Ambil data about
$qAbout = "SELECT * FROM abouts LIMIT 1";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
$item = $result->fetch_object();
$contacts = "SELECT * FROM contacts";
$result = mysqli_query($connect, $contacts) or die(mysqli_error($connect));
$item1 = $result->fetch_object();
?>

<footer id="footer" class="footer">

    <!-- Footer Top -->
    <div class="container footer-top py-5 border-top border-secondary">
        <div class="row gy-4">
            <!-- About -->
            <div class="col-lg-4 col-md-6 footer-about">
                <a href="index.php" class="d-flex align-items-center mb-3 text-decoration-none">
                    <span class="sitename fs-4 fw-bold text-white"><?= $item->school_name ?></span>
                </a>
                <div class="footer-contact">
                    <p><?= $item->alamat ?></p>
                    <p class="mt-3">
                        <i class="bi bi-telephone me-2"></i><?= $item1->phone ?>
                    </p>
                    <p>
                        <i class="bi bi-envelope me-2"></i> <?= $item1->email ?>
                    </p>
                </div>
            </div>

            <!-- Links -->
            <div class="col-lg-4 col-md-6 footer-links">
                <h4 class="fw-semibold">Tautan Berguna</h4>
                <div class="row mt-3">
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <li><i class="bi bi-chevron-right"></i> <a href="index.php">Beranda</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#about">Tentang Kami</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#achievements">Penghargaan</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#announcements">Syarat & Ketentuan</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#blog">Berita</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#galleries">Galeri</a></li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <li><i class="bi bi-chevron-right"></i> <a href="#headmasters">Sambutan</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#majors">Jurusan</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#teachers">Guru</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#testimonials">Testimoni</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#visi_missions">Visi Misi</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="#contact">Layanan</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Social -->
            <div class="col-lg-4 col-md-12">
                <h4 class="fw-semibold">Ikuti Kami</h4>
                <p class="mb-3">Tetap terhubung dengan kami melalui platform media sosial.</p>
                <div class="social-links d-flex">
                    <a href="https://www.youtube.com/@smkn3banjar795/about" target="blank"><i class="bi bi-youtube"></i></a>
                    <a href="https://www.facebook.com/p/SMKN-3-Banjar-100064902391481/?locale=id_ID" target="blank"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/smkn3banjar/" target="blank"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="container text-center mt-4 border-top border-secondary pt-3">
        <p class="mb-1">© <strong>SMKN 3 BANJAR</strong>. Semua Hak Dilindungi.</p>
        <div class="credits">
            Di Buat Oleh<a href="https://smkn3banjar.sch.id/" class="fw-semibold text-white" target="_blank"> Agus Styanto Budi Nugroho</a>
        </div>
    </div>

</footer>

<style>
    /* Footer Style */
    #footer {
        background: #000;
        color: #fff;
        font-size: 15px;
        line-height: 1.6;
    }

    #footer h4 {
        font-size: 18px;
        margin-bottom: 15px;
        position: relative;
        padding-bottom: 10px;
        color: #fff;
    }

    #footer h4::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 2px;
        background: #facc15;
        /* kuning aksen */
    }

    #footer a {
        color: #fff;
        transition: 0.3s;
    }

    #footer a:hover {
        color: #facc15;
        text-decoration: none;
    }

    #footer .footer-contact p i {
        color: #ffffffff;
        /* warna ikon kuning */
    }

    #footer .social-links a {
        font-size: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #111;
        color: #fff;
        margin-right: 10px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    #footer .social-links a:hover {
        background: #ffffffff;
        color: #000;
        transform: translateY(-3px);
    }

    #footer .credits {
        font-size: 14px;
        color: #aaa;
    }

    #footer .credits a {
        color: #fff;
    }

    #footer .credits a:hover {
        color: #ffffffff;
    }
</style>