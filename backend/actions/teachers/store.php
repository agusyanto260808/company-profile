<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $teacher_photoOld = $_FILES['teacher_photo']['tmp_name'];
    $teacher_photoNew = time() . ".png";
    $teacher_name = escapeString($_POST['teacher_name']);
    $teacher_major = escapeString($_POST['teacher_major']);
    $kelamin = escapeString($_POST['kelamin']);

    $storages = "../../../storages/teachers/"; // perbaiki path juga

    if (!isset($_FILES['teacher_photo']) || $_FILES['teacher_photo']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . $_FILES['teacher_photo']['error']);
    }

    if (move_uploaded_file($teacher_photoOld, $storages . $teacher_photoNew)) {
        $qInsert = "INSERT INTO teachers(teacher_photo, teacher_name, teacher_major, kelamin, created_at, updated_at) 
            VALUES('$teacher_photoNew', '$teacher_name', '$teacher_major', '$kelamin', NOW(), NOW())";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data teachers");
        echo "
        <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/teachers/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data gagal ditambah');
        window.location.href = '../../pages/teachers/create.php';
        </script>
        ";
    }
}
