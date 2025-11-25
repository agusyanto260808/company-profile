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
                        Tambah Data Kontak
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/contact/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="iconInput" class="form-label">Ikon (Bootstrap Icon)</label>
                            <input type="text" name="icon" class="form-control" id="iconInput" placeholder="Contoh: bi-instagram" required>
                            <div class="form-text">Lihat daftar ikon di <a href="https://icons.getbootstrap.com/" target="blank">Bootstrap Icons</a></div>
                        </div>
                        <div class="mb-3">
                            <label for="contactInput" class="form-label">Judul</label>
                            <input type="text" name="contact" class="form-control" id="contactInput" placeholder=" Masukan Judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="link_urlInput" class="form-label">Link</label>
                            <input type="url" name="link_url" class="form-control" id="link_urlInput" placeholder=" Masukan Judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="phoneInput" class="form-label">No.telepon</label>
                            <input type="number" name="phone" id="phoneInput" class="form-control" placeholder="Masukan No telepon..." required>
                        </div>
                        <div class="mb-3">
                            <label for="emailInput" class="form-label">Email</label>
                            <input type="email" name="email" id="emailInput" class="form-control" placeholder="Masukan Email..." required>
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