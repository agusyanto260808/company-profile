<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {

    // Ambil data input
    $announcement_title = escapeString($_POST['announcement_title']);
    $announcement_description = escapeString($_POST['announcement_description']); // fix typo/tab

    // Lokasi penyimpanan gambar
    $storages = "../../../storages/announcements/";
    $announcement_imageNew = $announcements->announcement_image; // default pakai gambar lama

    // Cek apakah user upload gambar baru
    if (!empty($_FILES['announcement_image']['tmp_name'])) {
        $announcement_imageOld = $_FILES['announcement_image']['tmp_name'];
        $announcement_imageNew = time() . '.png';

        // Hapus gambar lama jika ada
        if (!empty($announcements->announcement_image) && file_exists($storages . $announcements->announcement_image)) {
            unlink($storages . $announcements->announcement_image);
        }

        // Simpan gambar baru
        move_uploaded_file($announcement_imageOld, $storages . $announcement_imageNew);
    }

    // Pastikan $id sudah terdefinisi (misalnya dari GET)
    if (!isset($id)) {
        $id = $_GET['id'] ?? null;
    }

    if ($id) {
        // Query Update
        $qUpdate = "UPDATE announcements 
                    SET announcement_title='$announcement_title', announcement_description='$announcement_description', announcement_image='$announcement_imageNew' 
                    WHERE id='$id'";

        $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));

        if ($result) {
            $id = mysqli_insert_id($connect);
            $userId = $_SESSION['user_id'];
            saveActivity($connect, $userId, 'update', "mengupdate data announcements");
            echo "<script>
                    alert('Data berhasil diubah');
                    window.location.href='../../pages/announcements/index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Data gagal diubah');
                    window.location.href='../../pages/announcements/create.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('ID tidak ditemukan!');
                window.location.href='../../pages/announcements/index.php';
              </script>";
    }
}
