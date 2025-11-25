<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/galleries/";

//  hapus gambar lama jika ada
if (!empty($galleries->image) && file_exists($storages . $galleries->image)) {
    unlink(($storages . $galleries->image));
}
// hapus data
$qDelete = "DELETE FROM galleries WHERE id = '$galleries->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data galleries");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/galleries/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/galleries/index.php';
         </script>
         ";
}
