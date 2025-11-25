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
                    <h5>Edit Data Galeri</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/galleries/show.php';
                    ?>
                    <form action="../../actions/galleries/update.php?id=<?= $galleries->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="titleInput" class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control" id="titleInput"
                                placeholder="Masukan judul..." required value="<?= $galleries->title ?>">
                        </div>
                        <!-- <div class="mb-3">
                            <label for="descriptionInput" class="form-label">Deskripsi</label>
                            <textarea name="description" id="descriptionInput" class="form-control" placeholder="Masukan Ddeskripsi..." rows="5"><?= $galleries->description ?></textarea>
                        </div> -->

                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/galleries/<?= $galleries->image ?>" alt="">
                            <input class="form-control" type="file" name="image" id="imageInput">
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