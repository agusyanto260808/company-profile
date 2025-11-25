<?php
session_start();
include '../../app.php';
include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $title = escapeString($_POST['title']);
    $description = escapeString($_POST['description']);
    $storages = "../../../storages/achievements/";

    // Pastikan folder ada
    if (!is_dir($storages)) {
        mkdir($storages, 0777, true);
    }

    // Validasi upload file
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . $_FILES['image']['error']);
    }

    $tmpName = $_FILES['image']['tmp_name'];
    $originalName = $_FILES['image']['name'];
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

   
    // Bikin nama unik
    $imageNew = time() . "_" . uniqid() . "." . $ext;

    if (move_uploaded_file($tmpName, $storages . $imageNew)) {
        $qInsert = "INSERT INTO achievements(image, title, description, created_at, updated_at) 
                    VALUES('$imageNew', '$title', '$description', NOW(), NOW())";

        $result = mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

        if ($result) {
            $userId = $_SESSION['user_id'];
            saveActivity($connect, $userId, 'create', "Menambah data achievements");
            echo "
                <script>
                    alert('Data berhasil ditambah');
                    window.location.href='../../pages/achievements/index.php';
                </script>
            ";
        }
    } else {
        echo "
            <script>
                alert('Data gagal ditambah (upload error)');
                window.location.href='../../pages/achievements/create.php';
            </script>
        ";
    }
}
