<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $major_imageOld = $_FILES['major_image']['tmp_name'];
    $major_imageNew = time() . ".png";
    $major_name = escapeString($_POST['major_name']);
    $major_description = escapeString($_POST['major_description']);
    $head = escapeString($_POST['head']);

    $storages = "../../../storages/majors/"; // perbaiki path juga

    if (!isset($_FILES['major_image']) || $_FILES['major_image']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . $_FILES['major_image']['error']);
    }

    if (move_uploaded_file($major_imageOld, $storages . $major_imageNew)) {
        $qInsert = "INSERT INTO majors(major_image, major_name, major_description, head, created_at, updated_at) 
            VALUES('$major_imageNew', '$major_name', '$major_description', '$head', NOW(), NOW())";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data majors");
        echo "
        <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/majors/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data gagal ditambah');
        window.location.href = '../../pages/majors/create.php';
        </script>
        ";
    }
}
