<?php
include __DIR__ . '/../../config/connection.php'; // lebih aman, pakai __DIR__

$qAbout = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
$item   = $result->fetch_object();
?>
<!-- Hero Section -->
<section id="hero" class="hero section dark-background">

  <div class="overlay"></div> <!-- overlay gelap biar teks lebih kontras -->

  <div class="container text-center">
    <div class="row justify-content-center" data-aos="zoom-out">
      <div class="col-lg-10">
        <img src="./template-user/assets/img/1.png" alt="" class="img-fluid mb-3 logo-hero">
        <h2 class="subtitle">SELAMAT DATANG DI</h2>
        <h1 class="title">SMKN 3 BANJAR</h1>
        <p class="tagline"><?= $item->school_tagline  ?></p>

        <!-- Tombol + jam
        <a href="#about" class="btn-clock">
          <span id="clock"></span>
        </a> -->
        <!-- Elemen untuk menampilkan hari, tanggal, dan tahun -->
        <div id="date" class="date-display"></div>
      </div>
    </div>
  </div>

</section><!-- /Hero Section -->

<!-- Script Jam dan Tanggal -->
<script>
  function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    document.getElementById("clock").textContent = `${h}:${m}:${s}`;

    // Update tanggal
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    const day = days[now.getDay()];
    const date = now.getDate();
    const month = months[now.getMonth()];
    const year = now.getFullYear();

    document.getElementById("date").textContent = `${day}, ${date} ${month} ${year}`;
  }
  setInterval(updateClock, 1000);
  updateClock();
</script>

<!-- Style Jam dan Tanggal -->
<style>
  /* Hero Background */
  .dark-background {
    position: relative;
    background: url('./template-user/assets/img/2.png') no-repeat center center;
    background-size: cover;
    background-attachment: fixed;
    min-height: 100vh;
    display: flex;
    align-items: center;
  }

  .dark-background .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    z-index: 1;
  }

  .hero .container {
    position: relative;
    z-index: 2;
    color: #fff;
  }

  /* Logo */
  .logo-hero {
    max-width: 180px;
    animation: float 4s ease-in-out infinite;
  }

  /* Judul dan tagline */
  .title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 10px;
    text-shadow: 2px 4px 10px rgba(0, 0, 0, 0.6);
    letter-spacing: 2px;
  }

  .subtitle {
    font-size: 1.5rem;
    font-weight: 500;
    color: #f8f9fa;
    opacity: 0.9;
  }

  .tagline {
    font-size: 1.2rem;
    margin: 15px 0 30px;
    color: #e9ecef;
    font-style: italic;
  }

  /* Tombol Jam */
  .btn-clock {
    display: inline-block;
    padding: 14px 32px;
    font-size: 28px;
    font-weight: bold;
    color: #fff;
    background: linear-gradient(135deg, #2e2e2eff, #575757ff);
    border-radius: 12px;
    text-decoration: none;
    font-family: 'Courier New', monospace;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
    letter-spacing: 2px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    margin-bottom: 15px;
  }

  .btn-clock:hover {
    transform: scale(1.07);
    background: linear-gradient(135deg, #2c2c2cff, #2c2c2cff);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.7);
  }

  /* Digital Clock Effect */
  #clock {
    font-size: 32px;
    text-shadow: 0 0 8px #2c2c2cff, 0 0 20px #2c2c2cff, 0 0 40px #2c2c2cff;
  }

  /* Style untuk tampilan tanggal */
  .date-display {
    font-size: 1.2rem;
    color: #e9ecef;
    font-family: 'Arial', sans-serif;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
    margin-top: 10px;
    letter-spacing: 1px;
  }

  /* Animasi Floating Logo */
  @keyframes float {
    0% {
      transform: translateY(0px);
    }

    50% {
      transform: translateY(-15px);
    }

    100% {
      transform: translateY(0px);
    }
  }

  /* Responsif */
  @media (max-width: 768px) {
    .title {
      font-size: 2rem;
    }

    .subtitle {
      font-size: 1.2rem;
    }

    .tagline {
      font-size: 1rem;
    }

    .btn-clock {
      font-size: 22px;
      padding: 12px 24px;
    }

    #clock {
      font-size: 24px;
    }

    .date-display {
      font-size: 1rem;
    }
  }
</style>