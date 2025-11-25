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
                    <h5>Edit data testimoni</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/testimonials/show.php';
                    ?>
                    <form action="../../actions/testimonials/update.php?id=<?= $testimonials->id ?>" method="POST"
                        enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" id="nameInput"
                                placeholder="Masukan Nama..." required value="<?= $testimonials->name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status anda</label>
                            <input type="text" name="status" class="form-control" id="status"
                                placeholder="Masukan Status anda..." required value="<?= $testimonials->status ?>">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea type="text" name="message" class="form-control" id="message"
                                placeholder="Masukan Pesan..." required rows="5"><?= $testimonials->message ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="ratingInput" class="form-label">Rating</label>
                            <select name="rating" id="ratingInput" class="form-control" required>
                                <option value="5" <?= $testimonials->rating == 5 ? 'selected' : '' ?>>⭐⭐⭐⭐⭐ (5)</option>
                                <option value="4" <?= $testimonials->rating == 4 ? 'selected' : '' ?>>⭐⭐⭐⭐ (4)</option>
                                <option value="3" <?= $testimonials->rating == 3 ? 'selected' : '' ?>>⭐⭐⭐ (3)</option>
                                <option value="2" <?= $testimonials->rating == 2 ? 'selected' : '' ?>>⭐⭐ (2)</option>
                                <option value="1" <?= $testimonials->rating == 1 ? 'selected' : '' ?>>⭐ (1)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/testimonials/<?= $testimonials->image ?>" alt="">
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