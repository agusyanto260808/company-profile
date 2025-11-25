<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>
<!--content-->
<div id="layoutSidenav_content">
    <div class="row p-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Tambah Data tentang Kami</h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/about/store.php" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label for="school_logoInput" class="form-label">Pilih Logo</label>
                            <input type="file" name="school_logo" class="form-control" id="school_logoInput" required>
                        </div>

                        <div class="mb-3">
                            <label for="school_bannerInput" class="form-label">Pilih Banner</label>
                            <input type="file" name="school_banner" class="form-control" id="school_bannerInput" required>
                        </div>

                        <div class="mb-3">
                            <label for="school_nameInput" class="form-label">Nama Sekolah</label>
                            <input type="text" name="school_name" class="form-control" id="school_nameInput" placeholder="Masukan Nama Sekolah..." required>
                        </div>

                        <div class="mb-3">
                            <label for="school_taglineInput" class="form-label">Tagline</label>
                            <input type="text" name="school_tagline" class="form-control" id="school_taglineInput" placeholder="Masukan Tagline..." required>
                        </div>

                        <div class="mb-3">
                            <label for="sinceInput" class="form-label">Sejak</label>
                            <input type="date" name="since" class="form-control" id="sinceInput" required>
                        </div>

                        <div class="mb-3">
                            <label for="alamatInput" class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" id="alamatInput" placeholder="Masukan Alamat..." rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="school_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="school_description" class="form-control" id="school_descriptionInput" placeholder="Masukan Deskripsi..." rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success" name="tombol">Tambah</button>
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