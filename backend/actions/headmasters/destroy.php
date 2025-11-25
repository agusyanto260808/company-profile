<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/headmasters/";

//  hapus gambar lama jika ada
if (!empty($headmasters->headmaster_photo) && file_exists($storages . $headmasters->headmaster_photo)) {
    unlink(($storages . $headmasters->headmaster_photo));
}
// hapus data
$qDelete = "DELETE FROM headmasters WHERE id = '$headmasters->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data headmasters");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/headmasters/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/headmasters/index.php';
         </script>
         ";
}
