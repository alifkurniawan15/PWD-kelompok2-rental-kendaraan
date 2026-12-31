<?php
session_start();

// mengecek sesi mengguanakan cookie
if (ini_get("session.use_cookies")) {
    // mengambil aturan cookie saat ini
    $p = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $p['path'],
        $p['domain'],
        $p['secure'],
        $p['httponly']
    );
}

// membuang data sesi di server
session_destroy();

// kemnbali ke halaman login
header('Location: login.php');
exit;