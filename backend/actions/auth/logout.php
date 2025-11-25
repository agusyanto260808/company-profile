<?php
session_start();
include '../../app.php';

if (isset($_SESSION['user_id'])) {
  $userId = $_SESSION['user_id'];

  // Cari ID terakhir dari user_activity untuk user ini
  $qGet = "SELECT id FROM user_activity 
             WHERE user_id = '$userId' 
             ORDER BY id DESC 
             LIMIT 1";
  $resGet = mysqli_query($connect, $qGet);
  if ($resGet && $row = mysqli_fetch_assoc($resGet)) {
    $lastId = $row['id'];

    // Update logout_at
    $qLog = "UPDATE user_activity 
                 SET logout_at = NOW(), activity = 'logout' 
                 WHERE id = '$lastId'";
    mysqli_query($connect, $qLog) or die(mysqli_error($connect));
  }
}

session_unset();
session_destroy();

echo "<script>alert('Anda telah logout'); window.location.href='../../pages/users/login.php';</script>";
