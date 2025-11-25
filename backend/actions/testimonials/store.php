<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $name = escapeString($_POST['name']);
    $status = escapeString($_POST['status']);
    $message = escapeString($_POST['message']);
    $rating = intval($_POST['rating']); // rating dari form
    // Folder storage
    $storages = "../../../storages/testimonials/";
    if (!file_exists($storages)) {
        mkdir($storages, 0755, true);
    }

    // File upload
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . ($_FILES['image']['error'] ?? 'No file uploaded'));
    }

    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";

     if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $stmt = $connect->prepare("INSERT INTO testimonials (image, name, status, message, rating, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("ssssi", $imageNew, $name, $status, $message, $rating);
        $result = $stmt->execute();
        if ($result) {
            $id = mysqli_insert_id($connect);
            $userId = $_SESSION['user_id'];
            saveActivity($connect, $userId, 'create', "menambah data testimonials");
            echo "<script>
                    alert('Data berhasil ditambah');
                    window.location.href = '../../pages/testimonials/index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Data gagal ditambah: " . $connect->error . "');
                    window.location.href = '../../pages/testimonials/create.php';
                  </script>";
        }
    } else {
        die("Gagal memindahkan file ke folder storage");
    }
}
