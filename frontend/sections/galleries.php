<?php
include __DIR__ . '/../../config/connection.php';

// Ambil 3 galeri terbaru
$sql = "SELECT * FROM galleries ORDER BY created_at DESC LIMIT 3";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
?>

<style>
    .galleries-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }

    .galleries-section::before,
    .galleries-section::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: linear-gradient(45deg, rgba(40, 167, 69, 0.08), rgba(32, 201, 151, 0.08));
        z-index: 0;
    }

    .galleries-section::before {
        top: -120px;
        right: -120px;
        width: 280px;
        height: 280px;
    }

    .galleries-section::after {
        bottom: -80px;
        left: -80px;
        width: 200px;
        height: 200px;
    }

    .galleries-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .galleries-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }

    .galleries-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .galleries-card:hover img {
        transform: scale(1.05);
    }

    .galleries-card-title {
        font-size: 18px;
        font-weight: 600;
        margin: 12px 0;
        color: #2c3e50;
    }

    .btn-gradient,
    .read-more-btn {
        background: linear-gradient(90deg, #6a11cb, #2575fc);
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 30px;
        padding: 10px 20px;
        text-align: center;
        display: inline-block;
        text-decoration: none;
        transition: all 0.3s ease;
        min-width: 180px;
    }

    .btn-gradient:hover,
    .read-more-btn:hover {
        background: linear-gradient(90deg, #8a2be2, #3b82f6);
        opacity: 0.95;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(37, 117, 252, 0.4);
    }

    .w-100 {
        width: 100%;
    }
</style>

<section id="galleries" class="galleries-section">
    <div class="container section-title text-center" data-aos="fade-up">
        <h2 class="mb-3">Galeri</h2>
        <p>Jelajahi koleksi gambar kami yang menampilkan berbagai momen, karya, dan aktivitas sekolah.</p>
    </div>

    <div class="container">
        <div class="row g-4" data-aos="fade-up" data-aos-delay="200">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_object()): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="galleries-card">
                            <img src="/lauwba-php/company-profile/storages/galleries/<?= htmlspecialchars($row->image) ?>" alt="<?= htmlspecialchars($row->title) ?>">
                            <h5 class="galleries-card-title"><?= htmlspecialchars($row->title) ?></h5>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center py-4">
                        <i class="fas fa-image fa-3x mb-3 text-muted"></i>
                        <h4 class="alert-heading">Belum ada data galeri tersedia</h4>
                        <p>Silakan kembali lagi nanti untuk melihat koleksi galeri kami</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="./list_galleries.php" class="read-more-btn">Lihat Selengkapnya <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }
    });
</script>