<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if ($_SESSION['user_role'] !== 'agus') {
  echo "<script>alert('Tidak punya akses!'); window.location='../../pages/users/index.php';</script>";
  exit();
}

$name     = mysqli_real_escape_string($connect, $_POST['name']);
$email    = mysqli_real_escape_string($connect, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role     = mysqli_real_escape_string($connect, $_POST['role']);

$query = "INSERT INTO users (name, email, password, role, created_at, updated_at) 
          VALUES ('$name', '$email', '$password', '$role', NOW(), NOW())";

if (mysqli_query($connect, $query)) {
  $id = mysqli_insert_id($connect);
  $userId = $_SESSION['user_id'];
  saveActivity($connect, $userId, 'create', "menambah data users");
  echo "<script>alert('User berhasil ditambahkan!'); window.location='../../pages/users/index.php';</script>";
} else {
  echo "<script>alert('Gagal tambah user!'); window.location='../../pages/users/create.php';</script>";
}
