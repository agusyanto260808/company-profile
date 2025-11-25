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
                    <h5>Edit data Guru</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/teachers/show.php';
                    ?>
                    <form action="../../actions/teachers/update.php?id=<?= $teachers->id ?>" method="POST"
                        enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="teacher_nameInput" class="form-label">Nama </label>
                            <input type="text" name="teacher_name" class="form-control" id="teacher_nameInput"
                                placeholder="Masukan Nama ..." required value="<?= $teachers->teacher_name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="teacher_major" class="form-label">Jurusan </label>
                            <input type="text" name="teacher_major" class="form-control" id="teacher_major"
                                placeholder="Masukan Jurusan ..." required value="<?= $teachers->teacher_major ?>">
                        </div>
                        <!-- <div class="mb-3">
                            <label for="kelamin" class="form-label">Kelamin </label>
                            <input type="text" name="kelamin" class="form-control" id="kelamin"
                                placeholder="Masukan Jurusan ..." required value="<?= $teachers->kelamin ?>">
                        </div> -->
                        <div class="mb-3">
                            <label for="kelaminInput" class="form-label">Kelamin</label>
                            <select class="form-select" id="kelaminInput" name="kelamin" required>
                                <option value="Laki-Laki" <?= ($teachers->kelamin == "Laki-Laki") ? 'selected' : '' ?>>Laki-Laki</option>
                                <option value="Perempuan" <?= ($teachers->kelamin == "Perempuan") ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>


                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/teachers/<?= $teachers->teacher_photo ?>" alt="">
                            <input class="form-control" type="file" name="teacher_photo" id="teacher_photoInput">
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