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
                    <h5>Edit Data Kepala Sekolah</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/headmasters/show.php';
                    ?>
                    <form action="../../actions/headmasters/update.php?id=<?= $headmasters->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="headmaster_nameInput" class="form-label">Nama Kepala Sekolah</label>
                            <input type="text" name="headmaster_name" id="headmaster_nameInput" class="form-control" placeholder="Masukan Nama Sekolah..." required value="<?= $headmasters->headmaster_name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="headmaster_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="headmaster_description" id="headmaster_descriptionInput" class="form-control" placeholder="Masukan Ddeskripsi..." rows="5"><?= $headmasters->headmaster_description ?></textarea>
                        </div>
                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/headmasters/<?= $headmasters->headmaster_photo?>" alt="">
                            <input class="form-control" type="file" name="headmaster_photo" id="headmaster_photoInput">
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