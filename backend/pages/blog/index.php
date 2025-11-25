<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    echo "<script>
        alert('Anda belum login');
        window.location.href='../users/login.php';
    </script>";
    exit();
}

include '../../../config/connection.php';
include '../../partials/header.php';
$currentFile = basename($_SERVER['PHP_SELF']);
$activePage = pathinfo($currentFile, PATHINFO_FILENAME);
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$blogs = " ORDER BY id DESC";

// Ambil data
$qblogs = "SELECT * FROM blogs ORDER BY id DESC";
$result = mysqli_query($connect, $qblogs) or die(mysqli_error($connect));
?>

<!-- content -->
<div class="content-wrapper">
    <div class="row p-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Tabel Berita</h5>
                    <a href="create.php" class="btn btn-primary">Tambah</a>
                </div>
                <div class="card-body">
                    <!-- Custom search -->
                    <div class="mb-3">
                        <input type="text" id="searchInput" placeholder="Cari berita..." class="form-control" style="max-width:300px;">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle" id="blogTable">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 120px;">Gambar</th>
                                    <th>Judul</th>
                                    <th>Isi</th>
                                    <th style="width: 200px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($result && $result->num_rows > 0) {
                                    $no = 1;
                                    while ($item = $result->fetch_object()):
                                ?>
                                        <tr>
                                            <td class="text-center"><?= $no ?></td>
                                            <td class="text-center">
                                                <img src="../../../storages/blog/<?= $item->image ?>"
                                                    alt="Gambar"
                                                    class="blog-img">
                                            </td>
                                            <td><?= htmlspecialchars(mb_strimwidth(strip_tags($item->title), 0, 50, "...")) ?></td>
                                            <td><?= htmlspecialchars(mb_strimwidth(strip_tags($item->content), 0, 80, "...")) ?></td>
                                            <td class="text-center">
                                                <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success btn-sm">Detail</a>
                                                <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <?php if ($_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                                    <a href="../../actions/blog/destroy.php?id=<?= $item->id ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                <?php
                                        $no++;
                                    endwhile;
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>Tidak ada data</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>

<style>
    .card-body {
        min-height: 500px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    /* Custom search */
    #searchInput {
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        width: 300px;
    }

    /* Hilangkan search bawaan DataTables */
    .dataTables_filter {
        display: none;
    }

    /* Tombol export */
    .dt-buttons {
        margin-bottom: 15px;
    }

    .dt-buttons .btn {
        margin-right: 5px;
    }

    .pagination .active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
    }

    /* Gambar di tabel blog */
    .blog-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    td {
        vertical-align: middle !important;
        word-break: break-word;
    }
</style>
