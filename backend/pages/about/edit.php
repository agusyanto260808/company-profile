<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
$qAbout = "SELECT * FROM abouts";
?>

<!-- content -->
<div class="content-wrapper">
    <div class="row justify-content-center p-4">
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Edit Data Tentang Kami</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/about/show.php';
                    ?>
                    <form action="../../actions/about/update.php?id=<?= $about->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="school_nameInput" class="form-label">Nama Sekolah</label>
                            <input type="text" name="school_name" id="school_nameInput" class="form-control" placeholder="Masukan Nama Sekolah..." required value="<?= $about->school_name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="school_taglineInput" class="form-label">Tagline</label>
                            <input type="text" name="school_tagline" id="school_taglineInput" class="form-control" required value="<?= $about->school_tagline ?>">
                        </div>
                        <div class="mb-3">
                            <label for="sinceInput" class="form-label">Sejak</label>
                            <!-- kalau kolom since di DB tipe DATE -->
                            <input type="date" name="since" id="sinceInput" class="form-control" required value="<?= $about->since ?>">
                            <!-- kalau kolom since di DB tipe YEAR, ganti dengan:
                            <input type="number" name="since" id="sinceInput" class="form-control" min="1900" max="2099" required value="<?= $about->since ?>">
                            -->
                        </div>
                        <div class="mb-3">
                            <label for="alamatInput" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamatInput" class="form-control" placeholder="Masukan Alamat..." rows="5"><?= $about->alamat ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="school_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="school_description" id="school_descriptionInput" class="form-control" placeholder="Masukan Deskripsi..." rows="5"><?= $about->school_description ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="school_logoInput" class="form-label">Logo Sekolah</label><br>
                            <img class="w-25 mb-2" src="../../../storages/logo/<?= $about->school_logo ?>" alt="Logo Sekolah">
                            <input class="form-control" type="file" name="school_logo" id="school_logoInput">
                        </div>
                        <div class="mb-3">
                            <label for="school_bannerInput" class="form-label">Banner Sekolah</label><br>
                            <img class="w-25 mb-2" src="../../../storages/benner/<?= $about->school_banner ?>" alt="Banner Sekolah">
                            <input class="form-control" type="file" name="school_banner" id="school_bannerInput">
                        </div>
                        <button type="submit" class="btn btn-warning" name="tombol">Edit</button>
                        <a href="./index.php" class="btn btn-primary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
    ?>