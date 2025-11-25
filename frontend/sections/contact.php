<?php
include __DIR__ . '/../../config/connection.php';

// Ambil data about
$qAbout = "SELECT * FROM abouts ";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
$item = $result->fetch_object();
$contacts = "SELECT * FROM contacts";
$result = mysqli_query($connect, $contacts) or die(mysqli_error($connect));
$item1 = $result->fetch_object();
?>

<section id="contact" class="contact section py-5 bg-light">

  <!-- Section Title -->
  <div class="container section-title text-center mb-5" data-aos="fade-up">
    <h2 class="fw-bold text-dark">Hubungi Kami</h2>
    <p class="text-muted">Kami siap membantu Anda, silakan hubungi melalui kontak di bawah ini.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">



    <div class="row gy-4">

      <!-- Info Contact -->
      <div class="col-lg-4">
        <div class=" d-flex align-items-start p-3" data-aos="fade-up" data-aos-delay="100">
          <i class="bi bi-geo-alt fs-3  me-3"></i>
          <div>
            <h5 class="fw-semibold mb-1">Alamat</h5>
            <p class="mb-0 text-muted"><?= $item->alamat ?></p>
          </div>
        </div>

        <div class=" d-flex align-items-start p-3" data-aos="fade-up" data-aos-delay="150">
          <i class="bi bi-telephone fs-3 text-success me-3"></i>
          <div>
            <h5 class="fw-semibold mb-1">Telepon</h5>
            <p class="mb-0 text-muted"><?= $item1->phone ?></p>
          </div>
        </div>

        <div class=" d-flex align-items-start p-3" data-aos="fade-up" data-aos-delay="100">
          <i class="bi bi-envelope fs-3 text-danger me-3"></i>
          <div>
            <h5 class="fw-semibold mb-1">Email</h5>
            <p class="mb-0 text-muted"><?= $item1->email ?></p>
          </div>
        </div>
      </div>

      <!-- Form Contact -->
      <div class="col-lg-8">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Kirim Pesan</h5>

            <form action="actions/contacts/create_contact.php" method="post">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Masukan Nama Anda" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Masukan Email Anda" required="">
                </div>
                <div class="col-md-12 ">
                  <input type="phone" class="form-control" name="phone" placeholder="Masukan No Telepone Anda" required="">
                </div>
                <div class="col-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Masukan Pesan Anda " required=""></textarea>
                </div>

                <button type="submit" class="btn btn-primary me-2" name="tombol">
                  <i></i> Kirim Pesan
                </button>

              </div>
            </form>

          </div>

        </div>
      </div><!-- End Contact Form -->

      <!-- Google Maps -->
      <div class="mb-5 mt-5 rounded overflow-hidden shadow" data-aos="fade-up" data-aos-delay="200">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.0206990145057!2d108.63262127504781!3d-7.351571692657287!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f7d197699ecd7%3A0x420255777005d790!2sSMK%20Negeri%203%20Banjar!5e0!3m2!1sid!2sid!4v1756174007800!5m2!1sid!2sid"
          width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
</section>