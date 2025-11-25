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
                        Tambah Data Kepala Sekolah
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/headmasters/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="headmaster_photoInput" class="form-label">Pilih foto kapsek</label>
                            <input type="file" name="headmaster_photo" class="form-control" id="headmaster_photoInput" required>
                        </div>

                        <div class="mb-3">
                            <label for="headmaster_nameInput" class="form-label">Nama Kapsek</label>
                            <input type="text" name="headmaster_name" class="form-control" placeholder="Nama kapsek...." id="headmaster_nameInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="headmaster_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" placeholder="Deskripsi...." required></textarea>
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