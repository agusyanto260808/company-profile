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
                    <h5>Detail data Berita</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/blog/show.php';
                    ?>
                    <form action="../../actions/blog/update.php?id=<?= $blog->id ?>" method="POST"
                        enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="titleInput" class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control" id="titleInput"
                                placeholder="Masukan judul..." disabled required value="<?= $blog->title ?>">
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">isi</label>
                            <textarea type="text" name="content" class="form-control" id="content"
                                placeholder="Masukan Nama isi..." disabled rows="11" required value=""><?= $blog->content ?></textarea>
                        </div>


                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/blog/<?= $blog->image ?>" alt="">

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