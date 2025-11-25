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
                    <h5>Edit Data Pengumuman</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/announcements/show.php';
                    ?>
                    <form action="../../actions/announcements/update.php?id=<?= $announcements->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="announcement_titleInput" class="form-label">Judul</label>
                            <input type="text" name="announcement_title" id="announcement_titleInput" class="form-control" placeholder="Masukan Judul..." required value="<?= $announcements->announcement_title ?>">
                        </div>
                        <div class="mb-3">
                            <label for="announcement_descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="announcement_description" id="announcement_descriptionInput" class="form-control" placeholder="Masukan Ddeskripsi..." rows="10"><?= $announcements->announcement_description ?></textarea>
                        </div>
                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/announcements/<?= $announcements->announcement_image ?>" alt="">
                            <input class="form-control" type="file" name="announcement_image" id="announcement_imageInput">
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