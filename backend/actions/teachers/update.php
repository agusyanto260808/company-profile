<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {

    $teacher_name = escapeString($_POST['teacher_name']);
    $teacher_major = escapeString($_POST['teacher_major']);
    $kelamin = escapeString($_POST['kelamin']);

    $teacher_photoNew = $teachers->teacher_photo;
    $storages = "../../../storages/teachers/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['teacher_photo']['tmp_name'])) {
        $teacher_photoOld = $_FILES['teacher_photo']['tmp_name'];
        $teacher_photoNew = time() . '.png';

        // hapus gambar lama jika ada
        if (!empty($teachers->teacher_photo) && file_exists($storages . $teachers->teacher_photo)) {
            unlink($storages . $teachers->teacher_photo);
        }

        // simpan gambar baru
        move_uploaded_file($teacher_photoOld, $storages . $teacher_photoNew);
    }


    $qUpdate = "UPDATE teachers SET teacher_name='$teacher_name', teacher_major='$teacher_major', kelamin='$kelamin', teacher_photo='$teacher_photoNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "mengupdate data teachers");
        echo " 
         <script>    
            alert('Data berhasil diubah');
            window.location.href='../../pages/teachers/index.php';
        </script>
            ";
    } else {
        echo "
         <script>    
            alert('Data gagal diubah');
            window.location.href='../../pages/teachers/create.php';
         </script>
     ";
    }
}
