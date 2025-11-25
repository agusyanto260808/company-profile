<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>


<!-- content -->
<div id="layoutSidenav_content">
    <div class="row p-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Edit Data User</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/users/show.php';
                    ?>
                    <form action="../../actions/users/update.php?id=<?= $users->id ?>" method="POST"
                        enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" id="nameInput"
                                placeholder="Masukan Nama..." required value="<?= $users->name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" name="email" class="form-control" id="email"
                                placeholder="Masukan email anda..." required value="<?= $users->email ?>">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">password</label>
                            <input type="number" name="password" class="form-control" id="password"
                                placeholder="Masukan password anda..." required value="<?= $users->password ?>">
                        </div>
                        <div class="mb-3">
                            <label for="akses" class="form-label">Akses</label>
                            <select name="role" class="form-control" required>
                                <option value="admin" <?= ($users->role == 'admin') ? 'selected' : '' ?>>Admin</option>
                                <option value="staf" <?= ($users->role == 'staf') ? 'selected' : '' ?>>Staf</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-warning" name="tombol">Edit</button>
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