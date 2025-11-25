<?php
include __DIR__ . '/../../config/connection.php';
$qheadmasters = "SELECT * FROM headmasters";
$result = mysqli_query($connect, $qheadmasters) or die(mysqli_error($connect));
$item = $result->fetch_object();
?>


<section id="headmasters" class="headmasters-section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Kepala Sekolah</h2>
        <p>Ucapan sambutan Kepala Sekolah untuk membangun semangat belajar dan prestasi siswa.</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 align-items-center">
            <div class="col-lg-6 text-center">
                <img src="../storages/headmasters/<?= $item->headmaster_photo ?>"

                    alt="<?= $item->headmaster_name ?>"
                    width="300">
            </div>
            <div class="col-lg-6 content">
                <h3><?= $item->headmaster_name ?></h3>
                <p class="fst-italic" style="text-align: justify;">
                    <?= $item->headmaster_description ?>
                </p>
            </div>
        </div>

    </div>

</section><!-- /headmasters Section -->

<style>
    
</style>