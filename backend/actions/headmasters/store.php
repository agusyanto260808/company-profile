<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {

    // Ambil input dari form, aman dari undefined index
    $headmaster_name = escapeString($_POST['headmaster_name'] ?? '');
    $headmaster_description = escapeString($_POST['headmaster_description'] ?? '');
    $storages = "../../../storages/headmasters/";

    // Cek file upload
    if (!isset($_FILES['headmaster_photo']) || $_FILES['headmaster_photo']['error'] !== UPLOAD_ERR_OK) {
        die("Upload error: " . ($_FILES['headmaster_photo']['error'] ?? 'File tidak diupload'));
    }

    // Ambil file sementara dan extension asli
    $tmp_name = $_FILES['headmaster_photo']['tmp_name'];
    $ext = pathinfo($_FILES['headmaster_photo']['name'], PATHINFO_EXTENSION);
    $headmaster_photoNew = time() . "." . $ext;

    // Pastikan folder storages ada
    if (!is_dir($storages)) {
        mkdir($storages, 0777, true);
    }

    // Pindahkan file ke folder storages
    if (move_uploaded_file($tmp_name, $storages . $headmaster_photoNew)) {

        // Insert data ke database (nama tabel benar: headmasters)
        $qInsert = "INSERT INTO headmasters(
                        headmaster_photo, 
                        headmaster_name, 
                        headmaster_description, 
                        created_at, 
                        updated_at
                    ) VALUES(
                        '$headmaster_photoNew', 
                        '$headmaster_name', 
                        '$headmaster_description', 
                        NOW(), 
                        NOW()
                    )";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data headmasters");
        echo "<script>
            alert('Data berhasil ditambah');
            window.location.href='../../pages/headmasters/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal ditambah');
            window.location.href='../../pages/headmasters/create.php';
        </script>";
    }
}
