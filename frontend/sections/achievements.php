<?php
include '../config/connection.php';

$sql = "SELECT * FROM achievements ORDER BY id ASC LIMIT 3";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
?>

<style>
    .card-achievements {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-achievements:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .card-achievements:hover .card-img-top {
        transform: scale(1.05);
    }

    .card-body {
        padding: 1.5rem;
        background: #fff;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-weight: 700;
        color: #2c3e50;
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }

    .date-info {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 1rem;
    }

    .card-text {
        flex: 1;
        color: #495057;
        line-height: 1.5;
    }

    .read-more-btn {
        background: linear-gradient(45deg, #7b5dff, #5e72e4);
        /* sama dengan btn-detail */
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .read-more-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(123, 93, 255, 0.4);
        /* efek hover senada */
        color: #fff;
    }

    .card-text {
        flex: 1;
        color: #495057;
        line-height: 1.5;
        text-align: justify;
        /* 🔥 ini bikin rata kiri kanan */
    }

    .card-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #eee;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.85rem;
        color: var(--gray);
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
<section id="achievements" class="achievements-section">
    <!-- Section Title -->
    <div class="section-title text-center mb-5" data-aos="fade-up">
        <h2 class="display-4 fw-bold">Penghargaan</h2>
        <p class="lead text-dark">Prestasi dan penghargaan yang diraih oleh SMK Negeri 3 Banjar.</p>

    </div><!-- End Section Title -->

    <div class="container">
        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            <?php while ($row = $result->fetch_object()): ?>
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
                    <div class="card card-achievements">
                        <img src="../storages/achievements/<?= htmlspecialchars($row->image) ?>"
                            class="card-img-top"
                            alt="<?= htmlspecialchars($row->title) ?>">

                        <div class="card-body">
                            <h5 class="card-title"><?= $row->title ?></h5>
                            <div class="date-info">
                                <i class="far fa-calendar me-1"></i>
                                <?= date('d M Y', strtotime($row->created_at)) ?>
                            </div>
                            <p class="card-text">
                                <?= substr(strip_tags($row->description), 0, 100) ?>...
                            </p>
                            <a href="./detail_achievements.php?id=<?= $row->id ?>" class="read-more-btn  mt-3">
                                <i class="fas fa-arrow-right ms-2"></i> Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="./list_achievements.php" class="read-more-btn mt-3">
                Lihat Selengkapnya <i class="fas fa-book-open me-1"></i>
            </a>
        </div>
    </div>

</section>