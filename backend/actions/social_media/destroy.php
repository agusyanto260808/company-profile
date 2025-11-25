<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/social_media/";

//  hapus gambar lama jika ada
if (!empty($social_media->icon) && file_exists($storages . $social_media->icon)) {
    unlink(($storages . $social_media->icon));
}
// hapus data
$qDelete = "DELETE FROM social_media WHERE id = '$social_media->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data social_media");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/social_media/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/social_media/index.php';
         </script>
         ";
}
