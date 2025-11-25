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

$visi_missions = " ORDER BY id DESC";




// Ambil semua data (DataTables akan handle search + pagination)
$qvisi_missions = "SELECT * FROM visi_missions ORDER BY id DESC";
$result = mysqli_query($connect, $qvisi_missions) or die(mysqli_error($connect));
?>


<!-- content -->

<div class="content-wrapper">

    <div class="row p-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Tabel Visi & Misi </h5>

                    <a href="create.php" class="btn btn-primary">Tambah</a>

                </div>
                <div class="card-body">
                    <!-- Search input custom -->
                    <div class="mb-3">
                        <input type="text" id="searchInput" placeholder="Cari data..." class="form-control" style="max-width:300px;">
                    </div>
                    <div class="tabel-responsive">
                        <table class="table table-bordered  table-striped align-middle">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Tulisan</th>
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
                                        <td><?= $item->category ?> </td>
                                        <td><?= substr(strip_tags($item->text), 0, 20) . '...' ?></td>


                                        <td>
                                            <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success btn-sm">Detail</a>

                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <?php if ($_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                                <a href="../../actions/visi_missions/destroy.php?id=<?= $item->id ?>"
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

    /* Custom search input */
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