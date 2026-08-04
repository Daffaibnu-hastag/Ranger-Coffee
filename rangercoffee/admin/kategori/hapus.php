<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek Autentikasi Admin
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: ../index.php");
    exit;
}

/** @var mysqli $conn */
global $conn;

$id_kategori = (int)($_GET['id'] ?? 0);

if ($id_kategori > 0) {
    // 1. Ambil semua menu yang berada di dalam kategori ini
    $menu_list = query("SELECT id_menu, gambar FROM menu WHERE id_kategori = $id_kategori");
    
    foreach ($menu_list as $m) {
        $id_m = $m['id_menu'];
        $gambar = $m['gambar'];

        // Hapus file gambar dari folder
        if (!empty($gambar) && $gambar !== 'kopi.png' && file_exists(__DIR__ . '/../../uploads/menu/' . $gambar)) {
            unlink(__DIR__ . '/../../uploads/menu/' . $gambar);
        }

        // Hapus relasi detail pesanan menu ini
        mysqli_query($conn, "DELETE FROM pesanan_detail WHERE id_menu = $id_m");
        mysqli_query($conn, "DELETE FROM detail_pesanan WHERE id_menu = $id_m");

        // Hapus menu
        mysqli_query($conn, "DELETE FROM menu WHERE id_menu = $id_m");
    }

    // 2. Hapus kategorinya
    $query_hapus_kategori = "DELETE FROM kategori WHERE id_kategori = $id_kategori";

    if (mysqli_query($conn, $query_hapus_kategori)) {
        header("Location: ../dashboard.php?pesan=sukses_hapus_kategori");
        exit;
    } else {
        echo "<script>
                alert('Gagal menghapus kategori: " . mysqli_error($conn) . "');
                window.location.href = '../dashboard.php';
              </script>";
        exit;
    }
}

header("Location: ../dashboard.php");
exit;