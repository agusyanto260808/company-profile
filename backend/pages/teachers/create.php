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
                        Tambah Data Guru
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/teachers/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="teacher_photoInput" class="form-label">Pilih Gambar</label>
                            <input type="file" name="teacher_photo" class="form-control" id="teacher_photoInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="teacher_nameInput" class="form-label">Nama </label>
                            <input type="text" name="teacher_name" class="form-control" id="teacher_nameInput" placeholder="Masukan Nama Guru..." required>
                        </div>
                        <div class="mb-3">
                            <label for="teacher_majorInput" class="form-label">Jurusan </label>
                            <input type="text" name="teacher_major" class="form-control" id="teacher_majorInput" placeholder="Masukan Jurusan Guru ..." required>
                        </div>
                        <div class="mb-3">
                            <!-- <label for="kelaminInput" class="form-label">Kelamin </label>
                            <input type="text" name="kelamin" class="form-control" id="kelaminInput" placeholder="Masukan Jurusan Guru ..." required>
                        </div> -->
                        <div class="mb-3">
                            <label for="kelaminInput" class="form-label">Kategori Kelaamin</label>
                            <select class="form-select" id="kelaminInput" name="kelamin" required>
                                <option disabled selected>Pilih kategori</option>
                                <option value="Laki-Laki">Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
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