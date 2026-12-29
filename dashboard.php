<?php
session_start();

// Jika belum login, kembali ke halaman login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

// Mengambil satu angka dari database.
// Jika query gagal (misalnya nama tabel/kolom berbeda), tampilkan "-"
function ambil_angka($koneksi, $query)
{
    $hasil = mysqli_query($koneksi, $query);
    if (!$hasil) {
        return "-";
    }
    $baris = mysqli_fetch_row($hasil);
    return (int) $baris[0];
}

// Sesuaikan nama tabel dan kolom dengan database kamu
$total_pelanggan  = ambil_angka($koneksi, "SELECT COUNT(*) FROM pelanggan");
$stok_kendaraan   = ambil_angka($koneksi, "SELECT COALESCE(SUM(stok), 0) FROM kendaraan");
$total_transaksi  = ambil_angka($koneksi, "SELECT COUNT(*) FROM transaksi");

$is_admin = strtolower($_SESSION['role']) === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental Kendaraan</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">SISTEM RENTAL KENDARAAN</a>
        <div class="navbar-menu">
            <a href="transaksi.php">Tabel Transaksi</a>
            <a href="pelanggan.php">Tabel Pelanggan</a>
            <a href="kendaraan.php">Tabel Kendaraan</a>
            <?php if ($is_admin) { ?>
                <a href="petugas.php">Buat Akun Petugas</a>
            <?php } ?>
            <a href="logout.php" class="tombol-logout">Logout</a>
        </div>
    </nav>

    <main class="container">
        <section class="sambutan">
            <div>
                <h1>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></h1>
                <p>Anda masuk sebagai <?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?></p>
            </div>
        </section>

        <section class="ringkasan">
            <h2>Ringkasan Data</h2>
            <div class="cards">
                <div class="card-box">
                    <span>Total Transaksi</span>
                    <p><?php echo $total_transaksi; ?></p>
                </div>
                <div class="card-box">
                    <span>Jumlah Pelanggan</span>
                    <p><?php echo $total_pelanggan; ?></p>
                </div>
                <div class="card-box">
                    <span>Kendaraan Tersedia</span>
                    <p><?php echo $stok_kendaraan; ?></p>
                </div>
            </div>
        </section>
    </main>

</body>
</html>