<?php
session_start();

include './show.php';

if (isset($_POST['tombol'])) {
    // Ambil data input
    $title = escapeString($_POST['title']);
    $description = escapeString($_POST['description']);
    $storages = "../../../storages/achievements/";
    include '../../app.php';

    include '../../activity_log/get_activity_detail.php';
    // Pastikan folder ada
    if (!is_dir($storages)) {
        mkdir($storages, 0777, true);
    }

    // Ambil id
    $id = $_GET['id'] ?? $achievements->id ?? null;

    if (!$id) {
        echo "<script>
                alert('ID tidak ditemukan!');
                window.location.href='../../pages/achievements/index.php';
              </script>";
        exit;
    }

    // Default pakai gambar lama
    $imageNew = $achievements->image;

    // Cek apakah user upload gambar baru
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['image']['tmp_name'];
        $originalName = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allowedExt)) {
            // Hapus gambar lama kalau ada
            if (!empty($achievements->image) && file_exists($storages . $achievements->image)) {
                unlink($storages . $achievements->image);
            }

            // Nama unik baru
            $imageNew = time() . "_" . uniqid() . "." . $ext;
            move_uploaded_file($tmpName, $storages . $imageNew);
        }
    }

    // Query Update
    $qUpdate = "UPDATE achievements 
                SET title='$title', description='$description', image='$imageNew', updated_at=NOW() 
                WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));

    if ($result) {
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "Mengupdate achievementsID {$achievements->id}");
        echo "<script>
                alert('Data berhasil diubah');
                window.location.href='../../pages/achievements/index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah');
                window.location.href='../../pages/achievements/edit.php?id=$id';
              </script>";
    }
}
