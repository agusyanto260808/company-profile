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
                    <h5>Edit data Visi & Misi</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/visi_missions/show.php';
                    ?>
                    <form action="../../actions/visi_missions/update.php?id=<?= $visi_missions->id ?>" method="POST"
                        enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="categoryInput" class="form-label">Kategori</label>
                            <input type="text" name="category" class="form-control" id="categoryInput"
                                required value="<?= $visi_missions->category ?>">
                        </div>
                        <!-- <div class="mb-3">
                            <label for="categoryInput" class="form-label">Kategori</label>
                            <select class="form-select" id="categoryInput" name="category" required>
                                <option value="Visi" <?= ($visi_missions->category === "Visi") ? 'selected' : '' ?>>Visi</option>
                                <option value="Misi" <?= ($visi_missions->category === "Misi") ? 'selected' : '' ?>>Misi</option>
                            </select>
                        </div> -->
                        <div class="mb-3">
                            <label for="text" class="form-label">Tulisan</label>
                            <textarea type="text" name="text" class="form-control" id="text"
                                placeholder="Masukan text..." required rows="5"><?= $visi_missions->text ?></textarea>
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