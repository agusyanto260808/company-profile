<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

$storages = "../../../storages/blog/";

//  hapus gambar lama jika ada
if (!empty($blog->image) && file_exists($storages . $blog->image)) {
    unlink(($storages . $blog->image));
}
// hapus data
$qDelete = "DELETE FROM blogs WHERE id = '$blog->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// cek apakah data berhasil dihapus atau tidak
if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'delete', "menghapus data blogs");
    echo "
        <script>
             alert('Data Berhasil dihapus');
             window.location.href = '../../pages/blog/index.php';
         </script>
        ";
} else {
    echo "
         <script>
            alert(' Data gagal dihapus');
            window.location.href = '../../pages/blog/index.php';
         </script>
         ";
}
