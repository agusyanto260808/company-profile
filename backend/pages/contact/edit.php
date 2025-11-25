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
                    <h5>Edit Data Kontak</h5>
                </div>
                <div class="card-body">
                    <?php
                    include '../../actions/contact/show.php';
                    ?>
                    <form action="../../actions/contact/update.php?id=<?= $contact->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="contactInput" class="form-label">Judul</label>
                            <input type="text" name="contact" id="contactInput" class="form-control" placeholder="Masukan Judul..." required value="<?= $contact->contact ?>">
                        </div>
                        <div class="mb-3">
                            <label for="link_urlInput" class="form-label">Link</label>
                            <input type="url" name="link_url" id="link_urlInput" class="form-control" placeholder="Masukan Judul..." required value="<?= $contact->link_url ?>">
                        </div>
                        <div class="mb-3">
                            <label for="phoneInput" class="form-label">No.telepon</label>
                            <input type="text" name="phone" id="phoneInput" class="form-control" placeholder="Masukan No telepon..." required value="<?= $contact->phone ?>">
                        </div>
                        <div class="mb-3">
                            <label for="emailInput" class="form-label">Email</label>
                            <input type="email" name="email" id="emailInput" class="form-control" placeholder="Masukan Email..." required value="<?= $contact->email ?>">
                        </div>
                        <div class="mb-3">
                            <label for="iconInput" class="form-label">Pilih Icon</label>
                            <input type="text" value="<?= $contact->icon ?>" name="icon" class="form-control"
                                id="iconInput" placeholder="Masukan icon...">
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