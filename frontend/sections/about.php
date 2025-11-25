<?php
include __DIR__ . '/../../config/connection.php';
$qAbout = "SELECT * FROM abouts ";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
$item = $result->fetch_object();
?>

<section id="about" class="about section" style="padding: 100px 0; background: #f8f9fa; position: relative; overflow: hidden;">

    <!-- Background decorative elements -->
    <div class="about-bg-elements">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
        <div class="bg-circle circle-3"></div>
    </div>

    <div class="container position-relative" style="z-index: 2;">

        <!-- Section Title -->
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <h2 class="display-4 fw-bold">Tentang Kami</h2>
            <p class="lead text-dark">Mengenal lebih dekat SMKN 3 Banjar</p>
            <!-- <div class="title-divider">
                <span></span>
                <i class="bi bi-star-fill text-dark"></i>
                <span></span>
            </div> -->
        </div><!-- End Section Title -->

        <div class="row gy-5 align-items-center" data-aos="fade-up" data-aos-delay="100">

            <div class="col-lg-6">
                <div class="about-image-container">
                    <div class="about-image-wrapper text-center">
                        <img width="300" src="../storages/logo/<?= $item->school_logo ?>" alt="<?= htmlspecialchars($item->school_name) ?>">
                    </div>
                </div>
            </div>

            <div class="col-lg-6 content">
                <div class="about-content">
                    <div class="school-header mb-4">
                        <h3 class="school-name display-5 fw-bold text-dark"><?= htmlspecialchars($item->school_name) ?></h3>
                        <div class="school-tagline bg-light p-3 rounded ">
                            <blockquote class="blockquote mb-0">
                                <i class="bi bi-quote fs-3 text-secondary"></i>
                                <p class="fst-italic fs-5 d-inline text-dark mb-0">
                                    <?= htmlspecialchars($item->school_tagline) ?>
                                </p>
                                <i class="bi bi-quote fs-3 text-secondary"></i>
                            </blockquote>
                        </div>

                    </div>

                    <p class="school-description lead text-dark">
                        <?= htmlspecialchars($item->school_description) ?>
                    </p>

                    <div class="about-actions mt-5">
                        <a href="#contact" class="btn btn-primary btn-lg me-3">
                            <i class="bi bi-telephone me-2"></i> Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

<style>
    /* Semua teks hitam */
    .about,
    .about p,
    .about h2,
    .about h3,
    .about h4,
    .about h5,
    .about span,
    .about li,
    .about .lead,
    .badge-content h4,
    .badge-content p {
        color: #000 !important;
    }

    /* Title divider */
    .title-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 1rem auto;
        max-width: 200px;
    }

    .title-divider span {
        flex: 1;
        height: 2px;
        background: #000;
    }

    .title-divider i {
        margin: 0 1rem;
        color: #000;
        font-size: 1.2rem;
    }

    /* Background circles */
    .about-bg-elements {
        position: abso3lute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        overflow: hidden;
    }

    .bg-circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.05);
    }

    .circle-1 {
        width: 300px;
        height: 300px;
        top: -150px;
        right: -150px;
    }

    .circle-2 {
        width: 200px;
        height: 200px;
        bottom: 50px;
        left: -100px;
    }

    .circle-3 {
        width: 150px;
        height: 150px;
        bottom: 150px;
        right: 20%;
    }

    /* Image styling */
    .about-image {
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        transition: all 0.5s ease;
    }

    .about-image:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    /* Achievement badges */
    .achievement-badges .badge-item {
        display: flex;
        align-items: center;
        background: #fff;
        padding: 1.2rem;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .badge-icon {
        width: 50px;
        height: 50px;
        background: #4e54c8;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: white;
        font-size: 1.5rem;
    }

    .badge-item:hover {
        transform: translateX(5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    /* Buttons */
    .btn-primary {
        background: #4e54c8;
        border: none;
        color: #fff;
    }

    .btn-primary:hover {
        background: #8f94fb;
    }

    .btn-outline-primary {
        border: 2px solid #4e54c8;
        color: #4e54c8;
    }

    .btn-outline-primary:hover {
        background: #4e54c8;
        color: #fff;
    }

    /* Responsive */
    @media(max-width:992px) {
        .about-image-container {
            margin-bottom: 3rem;
        }

        .about-actions {
            justify-content: center;
        }
    }

    @media(max-width:768px) {
        .about-image {
            max-width: 80%;
            margin: 0 auto;
            display: block;
        }

        .achievement-badges {
            max-width: 80%;
            margin: 2rem auto;
        }
    }

    @media(max-width:576px) {
        .about-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>