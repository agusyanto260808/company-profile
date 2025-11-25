<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/majors/";

//  hapus gambar lama jika ada
if (!empty($majors->major_image) && file_exists($storages . $majors->major_image)) {
    unlink(($storages . $majors->major_image));
}
// hapus data
$qDelete = "DELETE FROM majors WHERE id = '$majors->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data majors");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/majors/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/majors/index.php';
         </script>
         ";
}
