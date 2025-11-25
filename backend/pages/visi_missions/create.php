<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<!-- Content -->
<div id="layoutSidenav_content">
    <div class="row p-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Tambah Data Visi & Misi</h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/visi_missions/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="categoryInput" class="form-label">Kategori</label>
                            <select class="form-select" id="categoryInput" name="category" required>
                                <option disabled selected>Pilih kategori</option>
                                <option value="Visi">Visi</option>
                                <option value="Misi">Misi</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="textInput" class="form-label">Tulisan</label>
                            <textarea type="text" name="text" class="form-control" id="textInput" placeholder="Masukkan teks..." required></textarea>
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