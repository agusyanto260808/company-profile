<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<!-- content -->
<div class="content-wrapper">
    <div class="row justify-content-center p-5">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5>Detail Data Tentang Kami</h5>
                </div>
                <div class="card-body">
                    <?php include '../../actions/about/show.php'; ?>

                    <!-- Detail Data -->
                    <div class="mb-3">
                        <label class="form-label">Nama Sekolah</label>
                        <input type="text" class="form-control" value="<?= $about->school_name ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tagline</label>
                        <input type="text" class="form-control" value="<?= $about->school_tagline ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sejak</label>
                        <input type="text" class="form-control" value="<?= $about->since ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" rows="5" disabled><?= $about->alamat ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" rows="5" disabled><?= $about->school_description ?></textarea>
                    </div>

                    <div class="mb-3">
                        <h6>Logo</h6>
                        <img class="w-25" src="../../../storages/logo/<?= $about->school_logo ?>" alt="Logo Sekolah">
                    </div>

                    <div class="mb-3">
                        <h6>Banner</h6>
                        <img class="w-25" src="../../../storages/benner/<?= $about->school_banner ?>" alt="Banner Sekolah">

                    </div>

                    <a href="./index.php" class="btn btn-primary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>