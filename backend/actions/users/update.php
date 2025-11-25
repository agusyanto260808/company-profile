<?php
session_start();
include '../../app.php';
include './show.php'; // ini ambil data $users lama

if (isset($_POST['tombol'])) {
    $id = intval($_GET['id']); // ambil id dari URL
    $name = escapeString($_POST['name']);
    $email = escapeString($_POST['email']);
    $role = escapeString($_POST['role']);
    $password = trim($_POST['password']);

    // kalau password kosong -> jangan update password
    if (!empty($password)) {
        $password = escapeString($password);
        $qUpdate = "UPDATE users 
                    SET name='$name', email='$email', password='$password', role='$role' 
                    WHERE id='$id'";
    } else {
        $qUpdate = "UPDATE users 
                    SET name='$name', email='$email', role='$role' 
                    WHERE id='$id'";
    }

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));

    if ($result) {
        echo "
        <script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/users/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal diubah');
            history.back();
        </script>
        ";
    }
}
