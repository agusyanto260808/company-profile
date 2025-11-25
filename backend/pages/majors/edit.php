<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<!-- content -->
<div class="content-wrapper">
    <div class="row justify-content-center p-4">
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Edit Data Jurusan</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/majors/show.php';
                    ?>
                    <form action="../../actions/majors/update.php?id=<?= $majors->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="major_nameInput" class="form-label">Nama jurusan</label>
                            <input type="text" name="major_name" id="major_nameInput" class="form-control" placeholder="Masukan Nama Sekolah..." required value="<?= $majors->major_name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="headInput" class="form-label">Nama </label>
                            <input type="text" name="head" id="headInput" class="form-control" placeholder="Masukan Nama Sekolah..." required value="<?= $majors->head ?>">
                        </div>
                        <div class="mb-3">
                            <label for="major_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="major_description" id="major_descriptionInput" class="form-control" ro placeholder="Masukan Ddeskripsi..." rows="5"><?= $majors->major_description ?></textarea>
                        </div>
                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/majors/<?= $majors->major_image ?>" alt="">
                            <input class="form-control" type="file" name="major_image" id="major_imageInput">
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