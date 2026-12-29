<?php
session_start();

// Jika sudah login, langsung menuju dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental Kendaraan</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <div class="login-brand">SISTEM RENTAL KENDARAAN</div>
            <img src="assets/img/banner-rental.jpg" alt="Armada Rental Kendaraan" class="login-banner">
            <h2>Login</h2>
            <p class="login-sub">Harap Masukkan Data Akun Anda</p>

            <!-- Menampilkan pesan jika login gagal -->
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') { ?>
                <div class="pesan-error">
                    Username atau password tidak valid.
                </div>
            <?php } ?>

            <!-- Form login -->
            <form action="proses_login.php" method="POST">
                <label>Username</label>
                <input type="text" name="username" required autofocus>

                <label>Password</label>
                <input type="password" name="password" required>

                <button type="submit">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>