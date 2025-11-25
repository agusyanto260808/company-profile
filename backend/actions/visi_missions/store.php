<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $category = escapeString($_POST['category']);
    $text = escapeString($_POST['text']);

    // Insert langsung tanpa move_uploaded_file
    $qInsert = "INSERT INTO visi_missions(category, text, created_at, updated_at) 
                VALUES('$category', '$text', NOW(), NOW())";

    if (mysqli_query($connect, $qInsert)) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'create', "menambah data visi_missions");
        echo "<script>
                alert('Data berhasil ditambah');
                window.location.href = '../../pages/visi_missions/index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambah: " . mysqli_error($connect) . "');
                window.location.href = '../../pages/visi_missions/create.php';
              </script>";
    }
}
