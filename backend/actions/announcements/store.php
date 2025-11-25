<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $announcement_imageOld = $_FILES['announcement_image']['tmp_name'];
    $announcement_imageNew = time() . ".png";
    $announcement_title = escapeString($_POST['announcement_title']);
    $announcement_description = escapeString($_POST['announcement_description']);

    $storages = "../../../storages/announcements/"; // perbaiki path juga

    if (!isset($_FILES['announcement_image']) || $_FILES['announcement_image']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . $_FILES['announcement_image']['error']);
    }

    if (move_uploaded_file($announcement_imageOld, $storages . $announcement_imageNew)) {
        $qInsert = "INSERT INTO announcements(announcement_image, announcement_title, announcement_description, created_at, updated_at) 
            VALUES('$announcement_imageNew', '$announcement_title', '$announcement_description', NOW(), NOW())";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data announcements");
        echo "
        <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/announcements/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data gagal ditambah');
        window.location.href = '../../pages/announcements/create.php';
        </script>
        ";
    }
}
