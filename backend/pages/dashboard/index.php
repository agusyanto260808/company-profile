<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../users/login.php');
    exit();
}


$activePage = 'dashboard';

include '../../../config/connection.php';

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM user_activity WHERE id = $delete_id";
    if (mysqli_query($connect, $delete_query)) {
        $_SESSION['success_message'] = "Aktivitas user berhasil dihapus";
    } else {
        $_SESSION['error_message'] = "Gagal menghapus aktivitas user: " . mysqli_error($connect);
    }
    header("Location: index.php");
    exit();
}

// Handle bulk delete
if (isset($_POST['bulk_delete']) && !empty($_POST['selected_activities'])) {
    $selected_ids = implode(",", array_map('intval', $_POST['selected_activities']));
    $bulk_delete_query = "DELETE FROM user_activity WHERE id IN ($selected_ids)";
    if (mysqli_query($connect, $bulk_delete_query)) {
        $_SESSION['success_message'] = "Aktivitas terpilih berhasil dihapus";
    } else {
        $_SESSION['error_message'] = "Gagal menghapus aktivitas: " . mysqli_error($connect);
    }
    header("Location: index.php");
    exit();
}

// Ambil profil
$qProfil = "SELECT * FROM abouts ORDER BY id DESC LIMIT 1";
$resProfil = mysqli_query($connect, $qProfil);
$dataProfil = ($resProfil && $resProfil->num_rows > 0) ? mysqli_fetch_object($resProfil) : null;
$nama = $dataProfil->school_name ?? 'Admin';

// Ambil satu data blog untuk gambar
$qblogs = "SELECT * FROM blogs ORDER BY id DESC LIMIT 1";
$resblog = mysqli_query($connect, $qblogs);
$itemblog = ($resblog && $resblog->num_rows > 0) ? $resblog->fetch_object() : null;

// Ambil satu data jurusan untuk gambar
$qmajors = "SELECT * FROM majors LIMIT 1";
$result = mysqli_query($connect, $qmajors) or die(mysqli_error($connect));
$item1 = $result->fetch_object();

// Data untuk chart pesan per bulan
$qChart = "SELECT DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total
FROM message
GROUP BY DATE_FORMAT(created_at, '%Y-%m')
ORDER BY bulan ASC";
$resChart = mysqli_query($connect, $qChart);

$labels = [];
$values = [];
if ($resChart && $resChart->num_rows > 0) {
    while ($row = $resChart->fetch_assoc()) {
        $labels[] = $row['bulan'];
        $values[] = (int)$row['total'];
    }
} else {
    $labels = ['2025-01', '2025-07', '2025-08', '2025-09'];
    $values = [12, 19, 15, 17];
}

// Data jumlah guru berdasarkan jenis kelamin
$qGender = "SELECT kelamin, COUNT(*) as total FROM teachers GROUP BY kelamin";
$resGender = mysqli_query($connect, $qGender);

$genderLabels = [];
$genderValues = [];
if ($resGender && $resGender->num_rows > 0) {
    while ($row = $resGender->fetch_assoc()) {
        $genderLabels[] = $row['kelamin'];
        $genderValues[] = (int)$row['total'];
    }
} else {
    $genderLabels = ['Perempuan', 'Laki-Laki'];
    $genderValues = [15, 20];
}

include '../../partials/header.php';
?>

<body>
    <?php include '../../partials/sidebar.php'; ?>
    <?php include '../../partials/navbar.php'; ?>

    <div class="main-content p-4">

        <!-- Header -->
        <div class="content-header mb-5 text-center">
            <h1 class="fw-bold display-6 p-3 shadow-sm"
                style="background: linear-gradient(90deg,#007bff,#00c6ff);color:#fff;border-radius:16px;">
                Dashboard Admin SMK Negeri 3 Banjar
            </h1>
            <p class="text-muted mt-3 fs-5">Selamat datang, <?= htmlspecialchars($nama) ?> 👋</p>
        </div>

        <!-- Notifikasi -->
        <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="ri-check-line me-2"></i> <?= $_SESSION['success_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="ri-error-warning-line me-2"></i> <?= $_SESSION['error_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <!-- Statistik -->
        <div class="row g-4 mb-5 align-items-stretch">
            <!-- Berita -->
            <div class="col-md-4">
                <div class="card shadow text-center p-4 h-100 stat-card">
                    <img src="../../../storages/blog/<?= htmlspecialchars($itemblog->image ?? 'default.png') ?>"
                        class="icon-circle mx-auto mb-3" alt="Berita" />
                    <?php
                    $qCountblogs = "SELECT COUNT(*) as total FROM blogs";
                    $totalblogs = mysqli_fetch_object(mysqli_query($connect, $qCountblogs))->total ?? 0;
                    ?>
                    <h3 class="fs-5 mb-1">Berita</h3>
                    <p class="text-muted">Total: <span class="fw-bold"><?= $totalblogs ?></span></p>
                </div>
            </div>

            <!-- Guru -->
            <div class="col-md-4">
                <div class="card shadow text-center p-4 h-100 stat-card">
                    <img src="https://smkn3banjar.sch.id/images/Gallery-121223031552.jpg"
                        class="icon-circle mx-auto mb-3" alt="Guru" />
                    <?php
                    $qCountteachers = "SELECT COUNT(*) as total FROM teachers";
                    $totalteachers = mysqli_fetch_object(mysqli_query($connect, $qCountteachers))->total ?? 0;
                    ?>
                    <h3 class="fs-5 mb-1">Jumlah Guru</h3>
                    <p class="text-muted">Total: <span class="fw-bold"><?= $totalteachers ?></span></p>
                </div>
            </div>

            <!-- Jurusan -->
            <div class="col-md-4">
                <div class="card shadow text-center p-4 h-100 stat-card">
                    <div class="circle-wrapper mx-auto mb-3">
                        <img src="../../../storages/majors/<?= $item1->major_image ?? 'default.png' ?>"
                            class="img-fluid logo-img" alt="Jurusan" />
                    </div>
                    <?php
                    $qCountmajors = "SELECT COUNT(*) as total FROM majors";
                    $totalmajors = mysqli_fetch_object(mysqli_query($connect, $qCountmajors))->total ?? 0;
                    ?>
                    <h3 class="fs-5 mb-1">Jurusan</h3>
                    <p class="text-muted">Total: <span class="fw-bold"><?= $totalmajors ?></span></p>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-header bg-light fw-bold text-primary">
                        <i class="ri-bar-chart-2-line me-2"></i> Grafik Pesan Per Bulan
                    </div>
                    <div class="card-body" style="height:300px;">
                        <canvas id="chartPesan"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow h-100">
                    <div class="card-header bg-light fw-bold text-primary">
                        <i class="ri-pie-chart-2-line me-2"></i> Grafik Guru
                    </div>
                    <div class="card-body" style="height:300px;">
                        <canvas id="chartGender"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pesan Terbaru -->
        <div class="card shadow border-0">
            <div class="card-header bg-light fw-bold text-primary">
                <i class="ri-calendar-event-line me-2"></i> Pesan Terbaru
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No Telepon</th>
                                <th>Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $resmessage = mysqli_query($connect, "SELECT * FROM message ORDER BY id DESC LIMIT 5");
                            if ($resmessage && $resmessage->num_rows > 0) {
                                $no = 1;
                                while ($m = $resmessage->fetch_object()) {
                                    $msg = htmlspecialchars($m->message ?? '-');
                                    $short = strlen($msg) > 50 ? substr($msg, 0, 50) . '...' : $msg;
                                    echo "<tr>
                                                <td>{$no}</td>
                                                <td>" . htmlspecialchars($m->name ?? '-') . "</td>
                                                <td>" . htmlspecialchars($m->email ?? '-') . "</td>
                                                <td>" . htmlspecialchars($m->phone ?? '-') . "</td>
                                                <td>{$short}</td>
                                            </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center'>Tidak ada data</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php if (isAdmin()): ?>
                        <div class="text-end mt-3">
                            <a href="../message/index.php" class="btn btn-sm btn-primary">Lihat Selengkapnya</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Aktivitas User -->
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">Riwayat Aktivitas User</h5>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Role</th>
                                <th>Aktivitas</th>
                                <th>Deskripsi</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $qHistory = "SELECT ua.*, u.name AS uname, u.role 
                                    FROM user_activity ua
                                    JOIN users u ON ua.user_id = u.id
                                    ORDER BY ua.created_at DESC LIMIT 5";
                            $result = mysqli_query($connect, $qHistory);
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                // Deskripsi prioritas: isi dari kolom description
                                $deskripsi = $row['description'];

                                // Kalau description kosong → fallback sesuai activity
                                if (empty($deskripsi)) {
                                    $ip = $row['ip_address'] ?? '-';
                                    $browser = $row['browser'] ?? '-';
                                    $logoutAt = $row['logout_at'] ?? '-';

                                    if ($row['activity'] === 'login') {
                                        $deskripsi = "Login dari IP {$ip} via {$browser}";
                                    } elseif ($row['activity'] === 'logout') {
                                        $deskripsi = "Logout pada {$logoutAt}";
                                    } elseif ($row['activity'] === 'create') {
                                        $deskripsi = "Membuat data baru";
                                    } elseif ($row['activity'] === 'update') {
                                        $deskripsi = "Mengupdate data";
                                    } elseif ($row['activity'] === 'delete') {
                                        $deskripsi = "Menghapus data";
                                    } else {
                                        $deskripsi = "Aktivitas lain";
                                    }
                                }

                                echo "<tr>
                                    <td>{$no}</td>
                                    <td>{$row['uname']}</td>
                                    <td>{$row['role']}</td>
                                    <td>" . ucfirst($row['activity']) . "</td>
                                    <td>{$deskripsi}</td>
                                    <td>{$row['created_at']}</td>
                                </tr>";
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php if (isAdmin()): ?>
                    <a href="../user_activity/index.php" class="btn btn-primary btn-sm float-end mt-2">Lihat Semua</a>
                <?php endif; ?>
            </div>
        </div>



        <?php include '../../partials/footer.php'; ?>
        <?php include '../../partials/script.php'; ?>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new Chart(document.getElementById('chartPesan'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [{
                        label: 'Jumlah Pesan',
                        data: <?= json_encode($values) ?>,
                        backgroundColor: 'rgba(54,162,235,0.7)',
                        borderColor: 'rgba(54,162,235,1)',
                        borderWidth: 1,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Pesan Per Bulan'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Bulan'
                            }
                        }
                    }
                }
            });
            new Chart(document.getElementById('chartGender'), {
                type: 'pie',
                data: {
                    labels: <?= json_encode($genderLabels) ?>,
                    datasets: [{
                        data: <?= json_encode($genderValues) ?>,
                        backgroundColor: ['#60A5FA', '#F472B6', '#FACC15'],
                        borderColor: '#fff',
                        borderWidth: 3,
                        hoverOffset: 12
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        title: {
                            display: true,
                            text: 'Distribusi Guru'
                        }
                    }
                }
            });
        });
    </script>

    <style>
        .icon-circle {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 3px solid #3b82f6;
            padding: 6px;
            background: #fff;
            object-fit: contain;
            transition: .3s
        }

        .circle-wrapper {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            overflow: hidden
        }

        .circle-wrapper img {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain
        }

        .stat-card {
            border-radius: 16px;
            transition: .2s
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .15)
        }
    </style>
</body>

</html>