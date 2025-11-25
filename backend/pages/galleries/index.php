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


$galleries = " ORDER BY id DESC";

// Ambil semua data (DataTables akan handle search + pagination)
$qgalleries = "SELECT * FROM galleries ORDER BY id DESC";
$result = mysqli_query($connect, $qgalleries) or die(mysqli_error($connect));
?>

<!-- content -->
<div class="content-wrapper">

    <div class="row p-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Tabel Galeri</h5>

                    <a href="create.php" class="btn btn-primary">Tambah</a>
                </div>
                <div class="card-body">
                    <!-- Custom search -->
                    <div class="mb-3">
                        <input type="text" id="searchInput" placeholder="Cari galeri..." class="form-control" style="max-width:300px;">
                    </div>

                    <div class="tabel-responsive">
                        <table class="table table-bordered  table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Gambar </th>
                                    <th>Judul </th>
                                    <!-- <th>Deskripsi</th> -->
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-uppercase">
                                <?php
                                $no = 1;
                                while ($item = $result->fetch_object()):
                                ?>
                                    <tr>
                                        <td><?= $no ?></td>
                                        <td>
                                            <img src="../../../storages/galleries/<?= $item->image ?>"
                                                alt="Gambar" width="100" height="100">
                                        </td>

                                        <td><?= substr(strip_tags($item->title), 0, 20) . '...' ?></td>
                                        <!-- <td><?= substr(strip_tags($item->description), 0, 20) . '...' ?></td> -->

                                        <td>
                                            <!-- <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success btn-sm">Detail</a> -->

                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <?php if ($_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                                <a href="../../actions/galleries/destroy.php?id=<?= $item->id ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php
                                    $no++;
                                endwhile;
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

    /* Tombol export */
    .dt-buttons {
        margin-bottom: 15px;
    }

    .dt-buttons .btn {
        margin-right: 5px;
    }

    /* Custom search */
    #searchInput {
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        width: 300px;
    }

    /* Sembunyikan search bawaan DataTables */
    .dataTables_filter {
        display: none;
    }
</style>