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

$message = " ORDER BY id DESC";

// Ambil data sesuai pencarian
$qmessage = "SELECT * FROM message ORDER BY id DESC";
$result = mysqli_query($connect, $qmessage) or die(mysqli_error($connect));
?>
<!-- content -->
<div class="content-wrapper">
    <div class="row p-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Tabel Pesan</h5>
                </div>
                <div class="card-body">
                    <!-- Custom search -->
                    <div class="mb-3">
                        <input type="text" id="searchInput" placeholder="Cari pesan..." class="form-control" style="max-width:300px;">
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No Telepon</th>
                                    <th>Pesan</th>
                                    <?php if ($_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                        <th>Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($result) > 0):
                                    $no = 1;
                                    while ($item = $result->fetch_object()):
                                ?>
                                        <tr>
                                            <td class="text-center"><?= $no ?></td>
                                            <td><?= htmlspecialchars($item->name) ?></td>
                                            <td><?= htmlspecialchars($item->email) ?></td>
                                            <td><?= htmlspecialchars($item->phone) ?></td>
                                            <td><?= nl2br(htmlspecialchars($item->message)) ?></td>
                                            <?php if ($_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                                <td class="text-center">
                                                    <a href="../../actions/message/destroy.php?id=<?= $item->id ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah anda yakin ingin menghapus pesan ini?')">
                                                        Hapus
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                <?php
                                        $no++;
                                    endwhile;
                                else:
                                    $colspan = ($_SESSION['user_email'] === 'agus@gmail.com') ? 6 : 5;
                                    echo "<tr><td colspan='$colspan' class='text-center'>Tidak ada data ditemukan</td></tr>";
                                endif;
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
</style>