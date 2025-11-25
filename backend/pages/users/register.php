<?php
include '../../partials/header.php';
session_start();
if (isset($_SESSION['admin_logged_in'])) {
    echo "
         <script>
            alert(' Anda sudah login');
            window.location.href = '../../pages/dashboard/index.php';
         </script>
         ";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Admin SMK Ana</title>
    <link rel="stylesheet" href="../../template-admin/src/assets/css/styles.css">
    <link rel="shortcut icon" href="../../template-admin/src/assets/img/smk_ana_logo.svg"> <!-- logo SMK Ana -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #4b79a1, #283e51);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            border-radius: 12px;
            padding: 2rem;
            background-color: #ffffff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .login-logo {
            display: block;
            margin: 0 auto 1rem auto;
            width: 100px;
            height: auto;
        }

        .login-card h4 {
            font-weight: 600;
            color: #333333;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card text-center">

                    <!-- Logo SMK Ana -->
                    <img src="../../template-admin/src/assets/images/logos/logo smk.png" alt="Logo SMK Ana" class="login-logo">

                    <h4 class="mb-4">Register Admin SMKN 3 BANJAR</h4>

                    <form action="../../actions/auth/register.php" method="POST">

                        <div class="mb-3 text-start">
                            <label for="usernameInput" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" id="usernameInput" placeholder="Masukkan username..." required>
                        </div>
                        <!-- Email -->
                        <div class="mb-3 text-start">
                            <label for="emailInput" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="emailInput" placeholder="Masukkan email..." required>
                        </div>

                        <!-- Password -->
                        <div class="mb-3 text-start">
                            <label for="passwordInput" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="passwordInput" placeholder="Masukkan password..." required>
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="d-grid mt-3">
                            <button class="btn btn-primary" type="submit">Login</button>
                        </div>
                        <p class="text-center mt-3">Sudah Punya Akun? <a href="login.php">Login di sini</a></p>
                    </form>

                    <p class="mt-3 text-muted" style="font-size:0.85rem;">© <?= date('Y') ?> SMKN 3 BANJAR. </p>

                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php include '../../partials/script.php'; ?>

</body>

</html>