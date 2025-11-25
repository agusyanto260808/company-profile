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
                        Tambah Data User
                    </h5>
                </div>
                <div class="card-body">
                    <form action="../../actions/users/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama </label>
                            <input type="text" name="name" class="form-control" id="nameInput" placeholder="Masukan Nama ..." required>
                        </div>
                        <div class="mb-3">
                            <label for="emailInput" class="form-label">Email</label>
                            <input type="text" name="email" class="form-control" id="emailInput" placeholder="Masukan email Anda ..." required>
                        </div>
                        <div class="mb-3">
                            <label for="passwordInput" class="form-label">password</label>
                            <input type="number" name="password" class="form-control" id="passwordInput" placeholder="Masukan password Anda ..." required>
                        </div>

                        <div class="mb-3">
                            <label>Akses</label>
                            <select name="role" class="form-control" required>
                                <option value="">-- Pilih Akses --</option>
                                <option value="staf">Staf</option>
                                <option value="admin">Admin</option>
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