<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';
include './show.php';

if (isset($_POST['tombol'])) {

    $contact = escapeString($_POST['contact']);
    $link_url = escapeString($_POST['link_url']);
    $icon = escapeString($_POST['icon']);
    $email = escapeString($_POST['email']);
    $phone = escapeString($_POST['phone']);


    $qUpdate = "UPDATE contacts SET contact='$contact', link_url='$link_url', icon='$icon', email='$email',
    phone='$phone' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'update', "mengupdate data contacts");
        echo " 
         <script>    
            alert('Data berhasil diubah');
            window.location.href='../../pages/contact/index.php';
        </script>
            ";
    } else {
        echo "
         <script>    
            alert('Data gagal diubah');
            window.location.href='../../pages/contact/create.php';
         </script>
     ";
    }
}
