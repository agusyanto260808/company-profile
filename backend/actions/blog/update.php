<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {
    
    $title = escapeString($_POST['title']);
    $content = escapeString($_POST['content']);

    $imageNew = $blog->image;
    $storages = "../../../storages/blog/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        // hapus gambar lama jika ada
        if (!empty($blog->image) && file_exists($storages . $blog->image)) {
            unlink($storages . $blog->image);
        }

        // simpan gambar baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }


    $qUpdate = "UPDATE blogs SET title='$title', content='$content', image='$imageNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "mengupdate data blogs");
        echo " 
         <script>    
            alert('Data berhasil diubah');
            window.location.href='../../pages/blog/index.php';
        </script>
            ";
    } else {
        echo "
         <script>    
            alert('Data gagal diubah');
            window.location.href='../../pages/blog/create.php';
         </script>
     ";
    }
}
