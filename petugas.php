<?php
session_start();

// 1. Wajib sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// 2. Wajib role admin
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Akses ditolak. Hanya Admin yang dapat membuat akun.");
}

$error  = $_SESSION['reg_error'] ?? '';
$sukses = $_SESSION['reg_sukses'] ?? '';
unset($_SESSION['reg_error'], $_SESSION['reg_sukses']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun Petugas - Rental Kendaraan</title>
    <link rel="stylesheet" href="css/registrasi.css">
</head>
<body>
<body>

    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">SISTEM RENTAL KENDARAAN</a>
        <div class="navbar-menu">
            <a href="transaksi.php">Tabel Transaksi</a>
            <a href="pelanggan.php">Tabel Pelanggan</a>
            <a href="kendaraan.php">Tabel Kendaraan</a>
            <a href="petugas.php">Buat Akun Petugas</a>
            <a href="logout.php" class="tombol-logout">Logout</a>
        </div>
    </nav>

        <main class="main-content">
            <section class="panel form-card" >
                <h2>Buat Akun Petugas</h2>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($sukses !== ''): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div>
                <?php endif; ?>

                <form action="proses_registrasi.php" method="POST"  class="form-grid">
                    <div class="form-field">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" required>
                    </div>

                    <div class="form-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" maxlength="50" required>
                    </div>

                    <div class="form-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" minlength="6" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Simpan Akun</button>
                        <a href="dashboard.php" class="btn-secondary">Kembali</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
