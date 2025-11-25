<?php
include __DIR__ . '/../../config/connection.php';

// Ambil data teachers
$qteachers = "SELECT * FROM teachers";
$result = mysqli_query($connect, $qteachers) or die(mysqli_error($connect));
?>

<section id="teachers" class="team-section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Guru </h2>
    <p>Tenaga pendidik dan staf profesional SMK Negeri 3 Banjar yang berdedikasi dalam mendidik dan membimbing siswa.</p>
  </div><!-- End Section Title -->

  <div class="site-section slider-team-wrap">
    <div class="container">

      <!-- Navigasi slider -->
      <!-- <div class="slider-nav d-flex justify-content-end mb-3">
        <a href="#" class="js-prev js-custom-prev"><i class="bi bi-arrow-left-short fs-3"></i></a>
        <a href="#" class="js-next js-custom-next"><i class="bi bi-arrow-right-short fs-3"></i></a>
      </div> -->

      <!-- Swiper -->
      <div class="swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
        <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 600,
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": 1,
            "pagination": {
              "el": ".swiper-pagination",
              "type": "bullets",
              "clickable": true
            },
            "navigation": {
              "nextEl": ".js-custom-next",
              "prevEl": ".js-custom-prev"
            },
            "breakpoints": {
              "640": {
                "slidesPerView": 2,
                "spaceBetween": 30
              },
              "768": {
                "slidesPerView": 3,
                "spaceBetween": 30
              },
              "1200": {
                "slidesPerView": 4,
                "spaceBetween": 30
              }
            }
          }
        </script>

        <div class="swiper-wrapper">
          <?php while ($item = $result->fetch_object()): ?>
            <div class="swiper-slide">
              <div class="team d-flex flex-column align-items-center text-center p-3 shadow-sm rounded-3 bg-white h-100">

                <!-- Foto -->
                <div class="pic mb-3">
                  <img src="../storages/teachers/<?= $item->teacher_photo ?>"
                    alt="<?= htmlspecialchars($item->teacher_name) ?>"
                    class="img-fluid border rounded-circle"
                    style="width: 160px; height: 160px; object-fit: cover; object-position: center top;">
                </div>

                <!-- Nama & Jurusan -->
                <div class="mt-auto">
                  <h5 class="mb-1 text-truncate" style="max-width: 180px;">
                    <?= $item->teacher_name ?>
                  </h5>
                  <span class="d-block text-muted mb-2"><?= $item->teacher_major ?></span>
                </div>

              </div>
            </div>
          <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <div class="swiper-pagination mt-3 text-center"></div>

      </div>
    </div>
  </div>
</section><!-- /Team Section -->

<style>
  .team-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 4rem 0;
    position: relative;
    overflow: hidden;
  }

  .team-section::before,
  .team-section::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(45deg, rgba(40, 167, 69, 0.08), rgba(32, 201, 151, 0.08));
    z-index: 0;
  }

  .team-section::before {
    top: -120px;
    right: -120px;
    width: 280px;
    height: 280px;
  }

  .team-section::after {
    bottom: -80px;
    left: -80px;
    width: 200px;
    height: 200px;
  }

  /* Bikin bullet pagination lebih jelas */
  .swiper-pagination {
    position: relative !important;
    margin-top: 20px;
    text-align: center;
  }

  .swiper-pagination-bullet {
    width: 12px;
    height: 12px;
    background: #ccc;
    opacity: 1;
    transition: all 0.3s ease;
  }

  .swiper-pagination-bullet-active {
    background: #007bff;
    /* biru Bootstrap */
    width: 16px;
    height: 16px;
  }
</style>