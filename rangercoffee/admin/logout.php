<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Hapus semua session admin
unset($_SESSION['admin_login']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_nama']);

session_destroy();

header("Location: index.php");
exit;
?>