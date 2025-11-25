<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/announcements/";

//  hapus gambar lama jika ada
if (!empty($announcements->announcement_image) && file_exists($storages . $announcements->announcement_image)) {
    unlink(($storages . $announcements->announcement_image));
}
// hapus data
$qDelete = "DELETE FROM announcements WHERE id = '$announcements->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data announcements");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/announcements/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/announcements/index.php';
         </script>
         ";
}
