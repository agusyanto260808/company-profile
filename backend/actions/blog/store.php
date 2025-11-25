<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";
    $title = escapeString($_POST['title']);
    $content = escapeString($_POST['content']);

    $storages = "../../../storages/blog/"; // perbaiki path juga

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . $_FILES['image']['error']);
    }

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO blogs(image, title, content, created_at, updated_at) 
            VALUES('$imageNew', '$title', '$content', NOW(), NOW())";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data blogs");
        echo "
        <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/blog/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data gagal ditambah');
        window.location.href = '../../pages/blog/create.php';
        </script>
        ";
    }
}
