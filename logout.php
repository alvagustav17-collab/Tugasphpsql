<?php
// Gunakan config.php yang sudah ada session_start()
include 'includes/config.php';

// Hapus semua session
$_SESSION = array();

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// Redirect ke login dengan pesan logout
header('Location: index.php?logout=1');
exit();
?>