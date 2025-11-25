<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    echo "<script>
        alert('Anda belum login');
        window.location.href='../users/login.php';
    </script>";
    exit();
}


// ✅ Batasi hanya untuk agus@gmail.com
if (!isset($_SESSION['user_email']) || $_SESSION['user_email'] !== 'agus@gmail.com') {
    echo "<script>
        alert('Anda tidak memiliki akses ke halaman ini');
        window.location.href='../dashboard/index.php';
    </script>";
    exit();
}
include '../../../config/connection.php';
include '../../partials/header.php';
$currentFile = basename($_SERVER['PHP_SELF']);
$activePage = pathinfo($currentFile, PATHINFO_FILENAME);
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$users = " ORDER BY id DESC";


// Build query dengan pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($connect, $_GET['search']) : '';
$users = "SELECT * FROM users";

if (!empty($search)) {
    $users .= " WHERE name LIKE '%$search%' OR email LIKE '%$search%'";
}

$result = mysqli_query($connect, $users) or die(mysqli_error($connect));
?>

<!-- content -->
<div class="content-wrapper">
    <?php if (!empty($search)): ?>
        <div class="alert alert-info mt-3">
            Menampilkan hasil pencarian untuk: <strong>"<?= htmlspecialchars($search) ?>"</strong>
            <a href="?search=" class="float-end">Tampilkan semua</a>
        </div>
    <?php endif; ?>
    <div class="row p-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>Tabel User</h5>

                    <a href="create.php" class="btn btn-primary">Tambah</a>

                </div>
                <div class="card-body">
                    <div class="tabel-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <?php if (isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                        <th>Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody class="text-uppercase">
                                <?php
                                $no = 1;
                                while ($item = $result->fetch_object()):
                                ?>
                                    <tr>
                                        <td><?= $no ?></td>
                                        <td><?= htmlspecialchars($item->name) ?></td>
                                        <td><?= htmlspecialchars($item->email) ?></td>
                                        <td>
                                            <?php if (isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                                <?= htmlspecialchars($item->password) ?>
                                            <?php else: ?>
                                                ********
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <!-- <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success btn-sm">Detail</a> -->
                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <?php if (isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'agus@gmail.com'): ?>
                                                <a href="../../actions/users/destroy.php?id=<?= $item->id ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</a>
                                        </td>
                                    <?php endif; ?>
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