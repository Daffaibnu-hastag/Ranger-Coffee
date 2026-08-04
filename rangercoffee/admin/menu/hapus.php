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

$id_menu = (int)($_GET['id'] ?? 0);

if ($id_menu > 0) {
    // 1. Ambil nama file gambar menu untuk dihapus dari folder uploads
    $menu = query("SELECT gambar FROM menu WHERE id_menu = $id_menu");
    
    if (!empty($menu)) {
        $gambar = $menu[0]['gambar'];
        if (!empty($gambar) && $gambar !== 'kopi.png' && file_exists(__DIR__ . '/../../uploads/menu/' . $gambar)) {
            unlink(__DIR__ . '/../../uploads/menu/' . $gambar);
        }

        // 2. Hapus relasi detail pesanan yang menggunakan id_menu ini (agar tidak error Foreign Key)
        mysqli_query($conn, "DELETE FROM pesanan_detail WHERE id_menu = $id_menu");
        
        // Jaga-jaga jika nama tabelmu detail_pesanan
        mysqli_query($conn, "DELETE FROM detail_pesanan WHERE id_menu = $id_menu");

        // 3. Hapus data menu utama
        $query_hapus = "DELETE FROM menu WHERE id_menu = $id_menu";

        if (mysqli_query($conn, $query_hapus)) {
            header("Location: ../dashboard.php?pesan=sukses_hapus");
            exit;
        } else {
            echo "<script>
                    alert('Gagal menghapus menu: " . mysqli_error($conn) . "');
                    window.location.href = '../dashboard.php';
                  </script>";
            exit;
        }
    }
}

header("Location: ../dashboard.php");
exit;