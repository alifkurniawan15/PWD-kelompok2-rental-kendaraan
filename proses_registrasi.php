<?php
session_start();
require_once 'koneksi.php';

// Wajib sudah login & role admin
if (!isset($_SESSION['id_user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Akses ditolak. Hanya Admin yang dapat membuat akun.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: petugas.php");
    exit;
}

$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$username     = trim($_POST['username'] ?? '');
$password     = $_POST['password'] ?? '';
$role         = 'petugas';

if ($nama_lengkap === '' || $username === '' || $password === '') {
    $_SESSION['reg_error'] = "Semua kolom wajib diisi.";
    header("Location: petugas.php");
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['reg_error'] = "Password minimal 6 karakter.";
    header("Location: petugas.php");
    exit;
}

// Cek username sudah ada atau belum
$cekStmt = mysqli_prepare($koneksi, "SELECT id_user FROM `user` WHERE username = ?");
mysqli_stmt_bind_param($cekStmt, "s", $username);
mysqli_stmt_execute($cekStmt);
mysqli_stmt_store_result($cekStmt);

if (mysqli_stmt_num_rows($cekStmt) > 0) {
    mysqli_stmt_close($cekStmt);
    $_SESSION['reg_error'] = "Username '$username' sudah digunakan.";
    header("Location: petugas.php");
    exit;
}
mysqli_stmt_close($cekStmt);

// Hash password & simpan ke tabel user
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($koneksi, "INSERT INTO `user` (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");

if (!$stmt) {
    $_SESSION['reg_error'] = "Query error: " . mysqli_error($koneksi);
    header("Location: petugas.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "ssss", $username, $hash, $nama_lengkap, $role);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['reg_sukses'] = "Akun petugas '$username' berhasil dibuat.";
} else {
    $_SESSION['reg_error'] = "Gagal menyimpan: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
header("Location: petugas.php");
exit;
?>
