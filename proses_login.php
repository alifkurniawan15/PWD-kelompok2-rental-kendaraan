<?php
session_start();

// Menghubungkan ke database
require_once 'koneksi.php';

// Memeriksa apakah form dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.php");
    exit;
}

// Mengambil data dari form
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Mencari username di tabel user
$query = "SELECT * FROM `user` WHERE username = ?";

// Menyiapkan query
$stmt = mysqli_prepare($koneksi, $query);

// Memasukkan username ke query
mysqli_stmt_bind_param($stmt, "s", $username);

// Menjalankan query
mysqli_stmt_execute($stmt);

// Mengambil hasil pencarian
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

// Memeriksa username dan password
if ($data && password_verify($password, $data['password'])) {

    // Membuat session baru setelah login berhasil
    session_regenerate_id(true);

    // Menyimpan data pengguna ke session
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['role'] = $data['role'];

    // Menuju dashboard
    header("Location: dashboard.php");
    exit;

} else {

    // Kembali ke halaman login jika data salah
    header("Location: login.php?pesan=gagal");
    exit;
}

// Menutup statement
mysqli_stmt_close($stmt);
?>