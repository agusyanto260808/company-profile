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
                        Tambah Data Berita
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/blog/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="imageInput" class="form-label">Pilih Gambar</label>
                            <input type="file" name="image" class="form-control" id="imageInput" required>
                        </div>


                        <div class="mb-3">
                            <label for="titleInput" class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control" id="titleInput" placeholder="Masukan Judul Buku..." required>
                        </div>
                        <div class="mb-3">
                            <label for="contentInput" class="form-label">Isi</label>
                            <textarea type="text" name="content" class="form-control" id="contentInput" placeholder="Masukan Isi..." required></textarea>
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