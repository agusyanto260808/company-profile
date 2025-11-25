<?php
session_start();

include '../../activity_log/get_activity_detail.php'; // <-- tambahin ini
include '../../app.php';
include './show.php';

$storages = "../../../storages/about/";

//  hapus gambar lama jika ada
if (!empty($about->school_logo) && file_exists($storages . $about->school_logo)) {
    unlink(($storages . $about->school_logo));
}
if (!empty($about->school_banner) && file_exists($storages . $about->school_banner)) {
    unlink(($storages . $about->school_banner));
}
// hapus data
$qDelete = "DELETE FROM abouts WHERE id = '$about->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "Menghapus data about ");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/about/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/about/index.php';
         </script>
         ";
}
