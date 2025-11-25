<?php
include '../../../config/connection.php';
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
                    <h5>Edit Data Sosial Media</h5>
                </div>
                <div class="card-body">
                    <?php include '../../actions/social_media/show.php'; ?>
                    <form action="../../actions/social_media/update.php?id=<?= $social_media->id ?>" method="POST">
                        <div class="mb-3">
                            <label for="titleInput" class="form-label">Judul</label>
                            <input type="text" name="title" id="titleInput" class="form-control"
                                placeholder="Masukan title..." required value="<?= $social_media->title ?>">
                        </div>
                        <div class="mb-3">
                            <label for="iconInput" class="form-label">Pilih Icon</label>
                            <input type="text" value="<?= $social_media->icon ?>" name="icon" class="form-control"
                                id="iconInput" placeholder="Masukan icon...">
                        </div>
                        <div class="mb-3">
                            <label for="link_urlInput" class="form-label">Link</label>
                            <input type="url" name="link_url" id="link_urlInput" class="form-control"
                                placeholder="Masukan link_url..." required value="<?= $social_media->link_url ?>">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning" name="tombol">Edit</button>
                            <a href="./index.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
    ?>