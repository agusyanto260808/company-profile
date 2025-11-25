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
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$abouts = " ORDER BY id DESC";

// Ambil semua data (biar DataTables yang handle pagination & search)
$qAbout = "SELECT * FROM abouts ORDER BY id DESC";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
?>

<!-- content -->
<div class="content-wrapper">
    <div class="row p-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Tabel Tentang Kami</h5>
                    <a href="create.php" class="btn btn-primary">Tambah</a>
                </div>
                <div class="card-body">
                    <!-- Custom search -->
                    <div class="mb-3">
                        <input type="text" id="searchInput" placeholder="Cari data..." class="form-control" style="max-width:300px;">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle" id="aboutTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Sekolah</th>
                                    <th>Tagline Sekolah</th>
                                    <th>Sejak</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-uppercase">
                                <?php
                                if ($result && $result->num_rows > 0) {
                                    $no = 1;
                                    while ($item = $result->fetch_object()):
                                ?>
                                        <tr>
                                            <td><?= $no ?></td>
                                            <td>
                                                <img src="../../../storages/logo/<?= $item->school_logo ?>"
                                                    alt="Logo <?= htmlspecialchars($item->school_name) ?>"
                                                    width="100" height="100" class="img-fluid rounded">
                                            </td>
                                            <td><?= htmlspecialchars($item->school_name) ?></td>
                                            <td><?= substr(strip_tags($item->school_tagline), 0, 20) . '...' ?></td>
                                            <td><?= htmlspecialchars($item->since) ?></td>
                                            <td><?= substr(strip_tags($item->alamat), 0, 20) . '...' ?></td>
                                            <td>
                                                <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success btn-sm">Detail</a>
                                                <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <?php if ($_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                                    <a href="../../actions/about/destroy.php?id=<?= $item->id ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                <?php
                                        $no++;
                                    endwhile;
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>Tidak ada data</td></tr>";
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

    .pagination .active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
    }
</style>