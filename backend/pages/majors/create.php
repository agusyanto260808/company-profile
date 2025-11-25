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
                        Tambah Data Jurusan
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/majors/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="major_imageInput" class="form-label">Pilih gambar jurusan</label>
                            <input type="file" name="major_image" class="form-control" id="major_imageInput" required>
                        </div>

                        <div class="mb-3">
                            <label for="major_nameInput" class="form-label">Nama jurusan</label>
                            <input type="text" name="major_name" class="form-control" placeholder="Masukan Nama Jurusan..." id="major_nameInput" required>
                        </div>

                        <div class="mb-3">
                            <label for="headInput" class="form-label">Nama</label>
                            <input type="text" name="head" class="form-control" id="headInput" placeholder="Masukan Nama nama..." required>
                        </div>
                        <div class="mb-3">
                            <label for="major_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="major_description" class="form-control" placeholder="Deskripsi...." required></textarea>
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