<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/testimonials/";



//  hapus gambar lama jika ada
if (!empty($testimonials->image) && file_exists($storages . $testimonials->image)) {
    unlink(($storages . $testimonials->image));
}
// hapus data
$qDelete = "DELETE FROM testimonials WHERE id = '$testimonials->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data testimonials");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/testimonials/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/testimonials/index.php';
         </script>
         ";
}
