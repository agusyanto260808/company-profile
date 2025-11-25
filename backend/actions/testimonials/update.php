<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $name = escapeString($_POST['name']);
    $status = escapeString($_POST['status']);
    $message = escapeString($_POST['message']);
    $rating = intval($_POST['rating']);
}

$imageNew = $testimonials->image;
$storages = "../../../storages/testimonials/";

//cek apakah user mengupload gambar baru
if (!empty($_FILES['image']['tmp_name'])) {
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . '.png';

    // hapus gambar lama jika ada
    if (!empty($testimonials->image) && file_exists($storages . $testimonials->image)) {
        unlink($storages . $testimonials->image);
    }

    // simpan gambar baru
    move_uploaded_file($imageOld, $storages . $imageNew);
}


$qUpdate = "UPDATE testimonials 
            SET name='$name', status='$status', message='$message', rating='$rating', image='$imageNew' 
            WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'update', "mengupdate data testimonials");
        echo " 
         <script>    
            alert('Data berhasil diubah');
            window.location.href='../../pages/testimonials/index.php';
        </script>
            ";
    } else {
        echo "
         <script>    
            alert('Data gagal diubah');
            window.location.href='../../pages/testimonials/create.php';
         </script>
     ";
    }

