<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {

    $headmaster_name = escapeString($_POST['headmaster_name']);
    $headmaster_description = escapeString($_POST['headmaster_description']);

    $headmaster_photoNew = $headmasters->headmaster_photo;
    $storages = "../../../storages/headmasters/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['headmaster_photo']['tmp_name'])) {
        $headmaster_photoOld = $_FILES['headmaster_photo']['tmp_name'];
        $headmaster_photoNew = time() . '.png';

        // hapus gambar lama jika ada
        if (!empty($headmasters->headmaster_photo) && file_exists($storages . $headmasters->headmaster_photo)) {
            unlink($storages . $headmasters->headmaster_photo);
        }

        // simpan gambar baru
        move_uploaded_file($headmaster_photoOld, $storages . $headmaster_photoNew);
    }


    $qUpdate = "UPDATE headmasters SET headmaster_name='$headmaster_name', headmaster_description='$headmaster_description', headmaster_photo='$headmaster_photoNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "mengupdate data headmasters");
        echo " 
         <script>    
            alert('Data berhasil diubah');
            window.location.href='../../pages/headmasters/index.php';
        </script>
            ";
    } else {
        echo "
         <script>    
            alert('Data gagal diubah');
            window.location.href='../../pages/headmasters/create.php';
         </script>
     ";
    }
}
