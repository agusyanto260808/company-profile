<?php
session_start();
include '../../app.php';

include '../../activity_log/get_activity_detail.php';

if (isset($_POST['tombol'])) {
    
    $contact = escapeString($_POST['contact']);
    $link_url = escapeString($_POST['link_url']);
    $icon = escapeString($_POST['icon']);
    $email = escapeString($_POST['email']);
    $phone = escapeString($_POST['phone']);

    $storages = "../../../storages/contact/"; // perbaiki path juga
   
        $qInsert = "INSERT INTO contacts( contact, link_url, icon, email, phone, created_at, updated_at) 
            VALUES( '$contact', '$link_url', '$icon','$email', '$phone',  NOW(), NOW())";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
    $id = mysqli_insert_id($connect);
    $userId = $_SESSION['user_id'];
    saveActivity($connect, $userId, 'create', "menambah data contacts");
        echo "
        <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/contact/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data gagal ditambah');
        window.location.href = '../../pages/contact/create.php';
        </script>
        ";
    }

