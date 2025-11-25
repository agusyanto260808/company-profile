<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
if (isset($_POST['tombol'])) {
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";
    $description = escapeString($_POST['description']);
    $title = escapeString($_POST['title']);

    $storages = "../../../storages/galleries/"; // perbaiki path juga

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . $_FILES['image']['error']);
    }

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO galleries(image, description, 	title, created_at, updated_at) 
            VALUES('$imageNew', '$description', '$title', NOW(), NOW())";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data galleries");
        echo "
        <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/galleries/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data gagal ditambah');
        window.location.href = '../../pages/galleries/create.php';
        </script>
        ";
    }
}
