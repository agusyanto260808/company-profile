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
                    <h5>Detail Data User</h5>
                </div>
                <div class="card-body">
                    <?php include '../../actions/users/show.php'; ?>

                    <form action="../../actions/users/update.php?id=<?= $users->id ?>" method="POST"
                        enctype="multipart/form-data">

                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nameInput"
                                value="<?= htmlspecialchars($users->name) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email"
                                value="<?= htmlspecialchars($users->email) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Dibuat Pada</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($users->created_at) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Diperbarui Pada</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($users->updated_at) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password"
                                value="<?= htmlspecialchars($users->password) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label>Akses</label>
                            <select name="role" class="form-control" disabled>
                                <option value="admin" <?= ($users->role == 'admin') ? 'selected' : '' ?>>Admin</option>
                                <option value="staf" <?= ($users->role == 'staf') ? 'selected' : '' ?>>Staf</option>
                            </select>
                        </div>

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