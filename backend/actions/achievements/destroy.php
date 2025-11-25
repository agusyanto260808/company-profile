<?php
session_start();
include '../../app.php';
include '../../activity_log/get_activity_detail.php';
include './show.php'; // pastikan ini ambil $achievements dari $_GET['id']

$storages = "../../../storages/achievements/";

// Hapus gambar lama jika ada
if (!empty($achievements->image)) {
    $filePath = $storages . $achievements->image;
    if (is_file($filePath)) {
        unlink($filePath);
    }
}

// Hapus data di database
$qDelete = "DELETE FROM achievements WHERE id = '{$achievements->id}'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// Cek apakah data berhasil dihapus atau tidak
if ($result) {
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "Menghapus data achievements ");
    echo "
        <script>
            alert('Data berhasil dihapus');
            window.location.href='../../pages/achievements/index.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Data gagal dihapus');
            window.location.href='../../pages/achievements/index.php';
        </script>
    ";
}
