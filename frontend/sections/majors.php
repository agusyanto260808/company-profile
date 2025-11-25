<?php
include '../config/connection.php';

$majors = "SELECT * FROM majors WHERE id BETWEEN 1 AND 3";
$result = mysqli_query($connect, $majors) or die(mysqli_error($connect));
?>

<style>
    /* Custom Styles for Majors Section */
    .majors-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 4rem 0;
    }

    .card-major {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.4s ease;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        height: 100%;
    }

    .card-major:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
        height: 220px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .card-major:hover .card-img-top {
        transform: scale(1.05);
    }

    .card-body {
        padding: 1.5rem;
        background: white;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        font-size: 1.25rem;
    }

    .date-info {
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 1rem;
    }

    .btn-detail {
        background: linear-gradient(45deg, #8167ffff, #8167ffff);
        border: none;
        border-radius: 50px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: auto;
        align-self: flex-start;
    }

    .btn-detail:hover {
        background: linear-gradient(45deg, #8167ffff, #8167ffff);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-view-more {
        background: linear-gradient(45deg, #6a11cb, #8167ffff);
        border: none;
        border-radius: 50px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 2rem;
    }

    .btn-view-more:hover {
        background: linear-gradient(45deg, #6a11cb, #6a11cb);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .section-title h2 {
        position: relative;
        padding-bottom: 15px;
        font-weight: 700;
        color: #2c3e50;
    }

    .section-title h2:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(45deg, #28a745, #20c997);
        border-radius: 3px;
    }

    .section-title p {
        max-width: 700px;
        margin: 0 auto;
        color: #6c757d;
        line-height: 1.6;
    }

    .read-more-btn {
        background: linear-gradient(90deg, #6a11cb, #2575fc);
        /* Ungu → Biru */
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 12px 24px;
        font-weight: 600;
        text-align: center;
        display: inline-block;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .read-more-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(37, 117, 252, 0.4);
        /* biru glow */
        color: #000000ff;
    }
</style>

<section id="majors" class="majors-section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <div class="text-center mb-4">
            <h2 class="mb-3">Jurusan</h2>
        </div>
        <p class="text-center">
            Jurusan ini berisi berbagai artikel, tips, dan inspirasi seputar desain, pengembangan web,
            serta dunia kreatif lainnya, yang ditulis untuk berbagi pengetahuan dan pengalaman.
        </p>
    </div><!-- End Section Title -->

    <div class="container">
        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

            <?php while ($major = $result->fetch_object()): ?>
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
                    <div class="card card-major">
                        <div class="card-img-container">
                            <img src="../storages/majors/<?= $major->major_image ?>"
                                alt="<?= htmlspecialchars($major->major_name) ?>">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title text-uppercase"><?= $major->major_name ?></h5>
                            <!-- <div class="date-info">
                                <i class="far fa-calendar me-1"></i>
                                <?= date('d M Y', strtotime($major->created_at)) ?>
                            </div> -->
                            <p class="card-text mb-3"><?= substr(strip_tags($major->major_description), 0, 100) ?>...</p>
                            <a href="./detail_majors.php?id=<?= $major->id ?>" class="read-more-btn mt-auto"> <i class="fas fa-arrow-right ms-2"></i> Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

        </div>

        <!-- Tombol lihat selengkapnya di bawah card -->
        <div class="text-center mt-5">
            <a href="./list_majors.php" class="read-more-btn">
                Lihat Selengkapnya <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>

    </div>
</section>

<style>
    .card-img-container {
        position: relative;
        overflow: hidden;
        height: 220px;
        /* tinggi seragam */
        background: #fff;
        /* latar belakang putih */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        /* biar logo ada ruang */
    }

    .card-img-container img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        /* gambar tetap proporsional */
        transition: transform 0.5s ease;
    }

    .card-major:hover .card-img-container img {
        transform: scale(1.05);
    }
</style>