<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';


// hapus data
$qDelete = "DELETE FROM users WHERE id = '$users->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data users");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/users/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/users/index.php';
         </script>
         ";
}
