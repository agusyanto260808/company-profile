<?php
include __DIR__ . '/../../config/connection.php';

// query data
$sql = "SELECT * FROM testimonials";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
?>

<section id="testimonials" class="testimonials section" style="background: #1f2937; position: relative; padding: 100px 0;">

  <!-- Background image -->
  <img src="./template-user/assets/img/testimonials-bg.jpg"
    class="testimonials-bg"
    alt="background"
    style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; opacity:0.1; z-index:1;">

  <div class="container position-relative" data-aos="fade-up" data-aos-delay="100" style="z-index:2;">

    <div class="section-header text-center mb-5">
      <h2 class="text-white fw-bold">Testimoni</h2>
      <p class="text-light">Pendapat alumni, siswa, dan mitra tentang SMK Negeri 3 Banjar.</p>
    </div>

    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": 1,
          "spaceBetween": 30,
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          },
          "breakpoints": {
            "768": {
              "slidesPerView": 2,
              "spaceBetween": 30
            },
            "1024": {
              "slidesPerView": 3,
              "spaceBetween": 30
            }
          }
        }
      </script>

      <div class="swiper-wrapper">
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_object()):
            $imagePath = (!empty($row->image) && file_exists("../storages/testimonials/" . $row->image))
              ? "../storages/testimonials/" . $row->image
              : "../storages/testimonials/default.png";
            $name   = htmlspecialchars($row->name ?? "Anonim");
            $status = htmlspecialchars($row->status ?? "-");
            $msg    = htmlspecialchars($row->message ?? "");
            $rating = isset($row->rating) ? intval($row->rating) : 5;
          ?>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <!-- Foto -->
                <div class="testimonial-img-container">
                  <img src="<?= $imagePath ?>" class="testimonial-img" alt="<?= $name ?>">
                </div>

                <!-- Nama & Status -->
                <div class="testimonial-info">
                  <h3 class="text-capitalize"><?= $name ?></h3>
                  <h4 class="text-capitalize"><?= $status ?></h4>
                </div>

                <!-- Pesan -->
                <div class="testimonial-message">
                  <i class="bi bi-quote quote-icon-left"></i>
                  <?= mb_strimwidth($msg, 0, 180, "...") ?>
                  <i class="bi bi-quote quote-icon-right"></i>
                </div>

                <!-- Rating -->
                <div class="testimonial-rating">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi <?= $i <= $rating ? 'bi-star-fill' : 'bi-star' ?> text-warning"></i>
                  <?php endfor; ?>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="col-12 text-center py-5">
            <div class="no-testimonials">
              <i class="bi bi-chat-quote display-1 text-muted"></i>
              <h4 class="text-white mt-3">Belum ada testimoni</h4>
              <p class="text-muted">Jadilah yang pertama memberikan testimoni</p>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <div class="swiper-pagination mt-5"></div>
    </div>

  </div>
</section>

<style>
  .testimonial-item {
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 2.5rem 1.5rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    overflow: hidden;
  }

  .testimonial-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #4f46e5, #ec4899);
  }

  .testimonial-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
    border-color: rgba(255, 255, 255, 0.2);
  }

  .testimonial-img-container {
    position: relative;
    margin-bottom: 1.5rem;
  }

  .testimonial-img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    /* Sudut sedikit melengkung */
    border: 3px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
  }

  .testimonial-item:hover .testimonial-img {
    transform: scale(1.05);
    border-color: rgba(255, 255, 255, 0.3);
  }

  .testimonial-quote-icon {
    position: absolute;
    bottom: -8px;
    right: -8px;
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #4f46e5, #ec4899);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
  }

  .testimonial-info {
    text-align: center;
    margin-bottom: 1.5rem;
  }

  .testimonial-info h3 {
    color: #fff;
    font-weight: 700;
    margin-bottom: 0.5rem;
    font-size: 1.25rem;
  }

  .testimonial-info h4 {
    color: #d1d5db;
    font-weight: 400;
    font-size: 0.9rem;
    margin: 0;
  }

  .testimonial-message {
    font-style: italic;
    color: #e5e7eb;
    line-height: 1.7;
    text-align: center;
    margin-bottom: 1.5rem;
    position: relative;
    padding: 0 0.5rem;
  }

  .quote-icon-left,
  .quote-icon-right {
    color: rgba(79, 70, 229, 0.5);
    font-size: 1.2rem;
  }

  .quote-icon-left {
    margin-right: 0.5rem;
  }

  .quote-icon-right {
    margin-left: 0.5rem;
  }

  .testimonial-rating {
    margin-top: auto;
    font-size: 1.1rem;
  }

  .no-testimonials {
    padding: 3rem 1rem;
  }

  .swiper-pagination-bullet {
    background: rgba(255, 255, 255, 0.5);
    opacity: 1;
    width: 12px;
    height: 12px;
  }

  .swiper-pagination-bullet-active {
    background: linear-gradient(135deg, #4f46e5, #ec4899);
  }

  @media (max-width: 767.98px) {
    .testimonial-item {
      padding: 2rem 1.25rem;
    }

    .testimonial-img {
      width: 80px;
      height: 80px;
    }
  }
</style>