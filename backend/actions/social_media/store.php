<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    $icon = escapeString($_POST['icon']);
    $title = escapeString($_POST['title']);
    $link_url = escapeString($_POST['link_url']);

    $qInsert = "INSERT INTO social_media (icon, title, link_url, created_at, updated_at) 
            VALUES ('$icon', '$title', '$link_url', NOW(), NOW())";
    $result = mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
    if ($result) {
        $id = mysqli_insert_id($connect);
        $userId = $_SESSION['user_id'];
        saveActivity($connect, $userId, 'create', "menambah data social_media");
        echo "<script>alert('Data berhasil ditambahkan'); window.location.href = '../../pages/social_media/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambah'); window.location.href = '../../pages/social_media/create.php';</script>";
    }
}
