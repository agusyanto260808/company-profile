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
                    <h5>
                        Tambah Data Pengumuman
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/announcements/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="announcement_imageInput" class="form-label">Pilih Gambar</label>
                            <input type="file" name="announcement_image" class="form-control" id="announcement_imageInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="announcement_titleInput" class="form-label">Judul</label>
                            <input type="text" name="announcement_title" class="form-control" id="announcement_titleInput" placeholder=" Masukan Judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="announcement_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="announcement_description" class="form-control" placeholder="Masukan Deskripsi...." required></textarea>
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