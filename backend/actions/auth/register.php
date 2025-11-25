<?php
session_start();
include '../../app.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = escapeString($_POST['name']); // ganti username ke name
    $email = escapeString($_POST['email']);
    $password = $_POST['password'];

    // cek apakah email sudah terdaftar
    $cekQuery = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($connect, $cekQuery) or die(mysqli_error($connect));

    if (mysqli_num_rows($result) > 0) {
        echo "<script>
              alert('Email sudah terdaftar');
              window.location.href = '../../pages/users/register.php';
        </script>";
        exit();
    }

    // hash password
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

    // simpan data pengguna baru
    $insertQuery = "INSERT INTO users (name, email, password) VALUES ('$name','$email','$hashPassword')";
    if (mysqli_query($connect, $insertQuery)) {
        echo "<script>
              alert('Register berhasil, silakan login!');
              window.location.href = '../../pages/users/login.php';
        </script>";
    } else {
        echo "<script>
              alert('Register gagal: " . mysqli_error($connect) . "');
              window.location.href = '../../pages/users/register.php';
        </script>";
    }
}
