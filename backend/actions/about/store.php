<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
if (isset($_POST['tombol'])) {
    $school_name        = mysqli_real_escape_string($connect, $_POST['school_name']);
    $school_tagline     = mysqli_real_escape_string($connect, $_POST['school_tagline']);
    $since              = mysqli_real_escape_string($connect, $_POST['since']);
    $alamat             = mysqli_real_escape_string($connect, $_POST['alamat']);
    $school_description = mysqli_real_escape_string($connect, $_POST['school_description'] ?? '');
   

    // folder penyimpanan
    $targetLogo   = "../../../storages/logo/";
    $targetBanner = "../../../storages/benner/"; // perbaiki dari 'benner'

    // pastikan folder ada
    if (!is_dir($targetLogo)) mkdir($targetLogo, 0777, true);
    if (!is_dir($targetBanner)) mkdir($targetBanner, 0777, true);

    $school_logo   = null;
    $school_banner = null;

    // === upload logo ===
    if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
        $name = $_FILES['school_logo']['name'];
        $tmp  = $_FILES['school_logo']['tmp_name'];
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $fileName = time() . "_logo." . $ext;
            if (move_uploaded_file($tmp, $targetLogo . $fileName)) {
                $school_logo = $fileName;
            }
        }
    }

    // === upload banner ===
    if (isset($_FILES['school_banner']) && $_FILES['school_banner']['error'] === UPLOAD_ERR_OK) {
        $name = $_FILES['school_banner']['name'];
        $tmp  = $_FILES['school_banner']['tmp_name'];
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $fileName = time() . "_banner." . $ext;
            if (move_uploaded_file($tmp, $targetBanner . $fileName)) {
                $school_banner = $fileName;
            }
        }
    }

    if (!preg_match("/^\d{4}(-\d{2}-\d{2})?$/", $since)) {
    echo "<script>alert('Format since salah. Gunakan YYYY atau YYYY-MM-DD');history.back();</script>";
    exit;
}
    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');

    $qInsert = "INSERT INTO abouts 
(school_logo, school_banner, school_name, school_tagline, since, alamat, school_description, created_at, updated_at) 
VALUES 
('$school_logo','$school_banner','$school_name','$school_tagline','$since','$alamat','$school_description','$created_at','$updated_at')";
    if (mysqli_query($connect, $qInsert)) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data about");
        echo "<script>
                alert('Data berhasil disimpan');
                window.location.href='../../pages/about/index.php';
              </script>";
    } else {
        $err = mysqli_error($connect);
        echo "<script>
                alert('Gagal simpan ke database');
                console.log(`Error: $err`);
                history.back();
              </script>";
    }
}
