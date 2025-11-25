
<?php
include '../../../config/connection.php';
include '../../../config/escapeString.php';

if (isset($_POST['tombol'])) {
    $name = escapeString($_POST['name']);
    $email = escapeString($_POST['email']);
    $message = escapeString($_POST['message']);
    $phone = escapeString($_POST['phone']);

    $qInsert = "INSERT INTO message (name, email, message, phone, created_at, updated_at) VALUES ('$name', '$email', '$message', '$phone', NOW(), NOW())";




    mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
    echo "
        <script>
        alert('Data Berhasil Ditambah');
        window.location.href = '../../index.php#contact';
         </script>
        ";
} else {
    echo "
        <script>
        alert('Data gagal ditambah : " . mysqli_error($connect) . "');
        window.location.href = '../../index.php#contact; 
        </script>
        ";
}


?>
