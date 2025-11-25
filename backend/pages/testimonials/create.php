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
                        Tambah Data testimoni
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/testimonials/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama </label>
                            <input type="text" name="name" class="form-control" id="nameInput" placeholder="Masukan Nama ..." required>
                        </div>
                        <div class="mb-3">
                            <label for="statusInput" class="form-label">Status anda</label>
                            <input type="text" name="status" class="form-control" id="statusInput" placeholder="Masukan Status Anda ..." required>
                        </div>
                        <div class="mb-3">
                            <label for="messageInput" class="form-label">Pesan </label>
                            <textarea type="text" name="message" class="form-control" id="messageInput" placeholder="Masukan Pesan Anda ..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="imageInput" class="form-label">Pilih Gambar</label>
                            <input type="file" name="image" class="form-control" id="imageInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="ratingInput" class="form-label">Rating</label>
                            <select name="rating" id="ratingInput" class="form-control" required>
                                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                <option value="4">⭐⭐⭐⭐ (4)</option>
                                <option value="3">⭐⭐⭐ (3)</option>
                                <option value="2">⭐⭐ (2)</option>
                                <option value="1">⭐ (1)</option>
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