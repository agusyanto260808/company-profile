<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $id       = (int) $_GET['id']; // 🔥 ini yang hilang
    $category = escapeString($_POST['category']);
    $text     = escapeString($_POST['text']);

    $qUpdate = "UPDATE visi_missions SET category='$category', text='$text' WHERE id='$id'";
    $result  = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));

    if ($result) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "mengupdate data visi_missions");
        echo " 
        <script>    
            alert('Data berhasil diubah');
            window.location.href='../../pages/visi_missions/index.php';
        </script>";
    } else {
        echo "
        <script>    
            alert('Data gagal diubah');
            window.location.href='../../pages/visi_missions/create.php';
        </script>";
    }
}
