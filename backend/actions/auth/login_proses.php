<?php
session_start();
include '../../app.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email    = escapeString($_POST['email']);
    $password = $_POST['password'];

    $qLogin = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($connect, $qLogin) or die(mysqli_error($connect));

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // VALIDASI PASSWORD TEXT
        if ($password === $user['password']) {

            // SIMPAN SESSION
            $_SESSION['logged_in'] = true;
            $_SESSION['admin_logged_in'] = true; // <- penting

            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role']  = $user['role'];

            $_SESSION['admin_name']  = $user['name'];
            $_SESSION['admin_role']  = $user['role'];
            $_SESSION['admin_email'] = $user['email'];

            // CATAT LOG
            $userId = $user['id'];
            $ip     = $_SERVER['REMOTE_ADDR'];

            $qLog = "INSERT INTO user_activity
                    (user_id, activity, description, ip_address, login_at, logout_at)
                    VALUES ('$userId', 'login', 'User berhasil login', '$ip', NOW(), NULL)";
            mysqli_query($connect, $qLog);

            header('Location: ../../pages/dashboard/index.php');
            exit();
        }

        // PASSWORD SALAH
        echo "<script>
        alert('Email atau password salah');
        window.location.href='../../pages/users/login.php';
        </script>";
        exit();
    }

    // EMAIL TIDAK DITEMUKAN
    echo "<script>
        alert('Email tidak ditemukan');
        window.location.href='../../pages/users/login.php';
    </script>";
}
