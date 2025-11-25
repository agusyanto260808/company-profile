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
                    <h5>Detail data testimoni</h5>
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
                                placeholder="Masukan Nama..." disabled required value="<?= $testimonials->name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status anda</label>
                            <input type="text" name="status" class="form-control" id="status"
                                placeholder="Masukan Status anda..." disabled required value="<?= $testimonials->status ?>">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea type="text" name="message" class="form-control" id="message"
                                placeholder="Masukan Pesan..." rows="5" disabled required value=""><?= $testimonials->message ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rating</label><br>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span style="color:<?= $i <= $testimonials->rating ? 'gold' : 'lightgray' ?>;">★</span>
                            <?php endfor; ?>
                        </div>

                        <div class="mb-3">
                            <img class="w-25" src="../../../storages/testimonials/<?= $testimonials->image ?>" alt="">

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