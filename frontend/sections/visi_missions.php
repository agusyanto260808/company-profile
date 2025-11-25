<?php
include __DIR__ . '/../../config/connection.php';
$visi_missions = "SELECT * FROM visi_missions ORDER BY id ASC";
$result = mysqli_query($connect, $visi_missions) or die(mysqli_error($connect));

// Ambil semua data
$items = [];
while ($item = $result->fetch_object()) {
  $items[] = $item;
}
?>

<section id="visi_missions" class="services section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Visi & Misi</h2>
    <p>Landasan dan panduan kami dalam mewujudkan tujuan organisasi</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 shadow-sm border-0 visi-misi-card">
          <div class="card-body p-5 text-center">
            <?php
            foreach ($items as $index => $item):
            ?>
              <!-- Section per kategori -->
              <div class="mb-5">
                <div class="d-flex flex-column align-items-center mb-3">
                  <h4 class="fw-bold category-title text-capitalize"><?= $item->category ?></h4>
                </div>
                <div class="card-content mx-auto" style="max-width: 700px;">
                  <?php
                  // Jika Misi punya poin-poin
                  if ($item->category == 'Misi' && preg_match('/\d+\./', $item->text)) {
                    $points = preg_split('/\d+\./', $item->text, -1, PREG_SPLIT_NO_EMPTY);
                    echo '<ol class="misi-list text-start">';
                    foreach ($points as $point) {
                      $trimmed_point = trim($point);
                      if (!empty($trimmed_point)) {
                        echo '<li>' . htmlspecialchars($trimmed_point) . '</li>';
                      }
                    }
                    echo '</ol>';
                  } else {
                    echo '<p class="card-text description">' . nl2br(htmlspecialchars($item->text)) . '</p>';
                  }
                  ?>
                </div>
              </div>
              <?php if ($index < count($items) - 1): ?>
                <hr>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  #visi_missions {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 80px 0;
    color: #000;
  }

  .visi-misi-card {
    border-radius: 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    color: #000;
  }

  .visi-misi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
  }

  .category-title {
    color: #000 !important;
  }

  .description {
    line-height: 1.9;
    color: #000;
    font-size: 1.1rem;
    margin-bottom: 0;
    text-align: center;
  }

  .misi-list {
    padding-left: 1.2rem;
    margin: 0 auto;
    max-width: 600px;
    color: #000;
  }

  .misi-list li {
    margin-bottom: 0.8rem;
    line-height: 1.6;
    color: #000;
    font-size: 1.05rem;
  }

  hr {
    border-top: 1px solid #dee2e6;
    margin: 2rem 0;
  }
</style>