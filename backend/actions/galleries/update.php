<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $description= escapeString($_POST['description']);
    $title = escapeString($_POST['title']);

    $imageNew = $galleries->image;
    $storages = "../../../storages/galleries/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        // hapus gambar lama jika ada
        if (!empty($galleries->image) && file_exists($storages . $galleries->image)) {
            unlink($storages . $galleries->image);
        }

        // simpan gambar baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }


    $qUpdate = "UPDATE galleries SET  description='$description	', 	title='$title', image='$imageNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "mengupdate data galleries");
        echo " 
         <script>    
            alert('Data berhasil diubah');
            window.location.href='../../pages/galleries/index.php';
        </script>
            ";
    } else {
        echo "
         <script>    
            alert('Data gagal diubah');
            window.location.href='../../pages/galleries/create.php';
         </script>
     ";
    }
}
