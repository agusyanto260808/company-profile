<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {

    function escape($value)
    {
        global $connect;
        return mysqli_real_escape_string($connect, trim($value));
    }

    // Ambil ID dari form
    $id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id <= 0) {
        echo "<script>alert('ID tidak valid');history.back();</script>";
        exit;
    }

    // Ambil input dari form
    $school_name        = escape($_POST['school_name'] ?? '');
    $school_tagline     = escape($_POST['school_tagline'] ?? '');
    $school_description = escape($_POST['school_description'] ?? '');
    $since              = $_POST['since'] ?? null;
    $alamat             = escape($_POST['alamat'] ?? '');

    // Validasi since
    if ($since && preg_match('/^\d{4}$/', $since)) {
        $since .= "-01-01";
    }
    if ($since && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $since)) {
        echo "<script>alert('Format tanggal since harus YYYY-MM-DD');history.back();</script>";
        exit;
    }

    // File upload folder
    $storages = "../../../storages/about/";
    if (!is_dir($storages)) {
        mkdir($storages, 0777, true);
    }

    // Ambil data lama
    $qOld = mysqli_query($connect, "SELECT school_logo, school_banner FROM abouts WHERE id='$id'");
    $old  = mysqli_fetch_assoc($qOld);

    // === LOGO ===
    $school_logoNew = $old['school_logo'];
    if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['school_logo']['name'], PATHINFO_EXTENSION);
        $school_logoNew = time() . "_logo." . $ext;
        move_uploaded_file($_FILES['school_logo']['tmp_name'], $storages . $school_logoNew);
    }

    // === BANNER ===
    $school_bannerNew = $old['school_banner'];
    if (isset($_FILES['school_banner']) && $_FILES['school_banner']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['school_banner']['name'], PATHINFO_EXTENSION);
        $school_bannerNew = time() . "_banner." . $ext;
        move_uploaded_file($_FILES['school_banner']['tmp_name'], $storages . $school_bannerNew);
    }

    // Query UPDATE
    $qUpdate = "
        UPDATE abouts SET 
            school_name='$school_name',
            school_tagline='$school_tagline',
            school_description='$school_description',
            since='$since',
            alamat='$alamat',
            school_logo='$school_logoNew',
            school_banner='$school_bannerNew'
        WHERE id='$id'
    ";

    if (mysqli_query($connect, $qUpdate)) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "mengupdate data about");
        echo "
        
        <script>
            alert('Data berhasil diperbarui');
            window.location.href = '../../pages/about/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Gagal update: " . mysqli_error($connect) . "');
            history.back();
        </script>
        ";
    }
}
