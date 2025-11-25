<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/teachers/";

//  hapus gambar lama jika ada
if (!empty($teachers->teacher_photo) && file_exists($storages . $teachers->teacher_photo)) {
    unlink(($storages . $teachers->teacher_photo));
}
// hapus data
$qDelete = "DELETE FROM teachers WHERE id = '$teachers->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data teachers");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/teachers/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/teachers/index.php';
         </script>
         ";
}
