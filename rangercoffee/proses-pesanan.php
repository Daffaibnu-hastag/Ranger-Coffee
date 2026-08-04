<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set header ke JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method request tidak valid!']);
    exit;
}

if (empty($_SESSION['keranjang'])) {
    echo json_encode(['status' => 'error', 'message' => 'Keranjang belanjaan kamu kosong!']);
    exit;
}

/** @var mysqli $conn */
global $conn;

$nama_pelanggan = mysqli_real_escape_string($conn, trim($_POST['nama_pelanggan'] ?? ''));
$no_hp          = mysqli_real_escape_string($conn, trim($_POST['no_hp'] ?? ''));
$catatan        = mysqli_real_escape_string($conn, trim($_POST['catatan'] ?? ''));

if (empty($nama_pelanggan) || empty($no_hp)) {
    echo json_encode(['status' => 'error', 'message' => 'Nama dan No HP wajib diisi!']);
    exit;
}

// 1. Hitung Total Bayar
$total_harga = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $id_m = (int)$item['id_menu'];
    $m_data = query("SELECT harga FROM menu WHERE id_menu = $id_m");
    if (!empty($m_data)) {
        $total_harga += ($m_data[0]['harga'] * (int)$item['jumlah']);
    }
}

$kode_pesanan = 'RNG-' . date('YmdHis') . '-' . rand(100, 999);

// 2. Simpan Pesanan Utama ke Tabel `pesanan`
$query_pesanan = "INSERT INTO pesanan (kode_pesanan, nama_pelanggan, no_hp, total_harga, status, catatan, created_at) 
                  VALUES ('$kode_pesanan', '$nama_pelanggan', '$no_hp', $total_harga, 'pending', '$catatan', NOW())";

if (mysqli_query($conn, $query_pesanan)) {
    $id_pesanan = mysqli_insert_id($conn);

    // 3. Simpan Rincian Item ke Tabel `pesanan_detail`
    foreach ($_SESSION['keranjang'] as $item) {
        $id_m  = (int)$item['id_menu'];
        $gula  = mysqli_real_escape_string($conn, $item['level_gula'] ?? 'Normal Sugar');
        $qty   = (int)$item['jumlah'];
        
        $m_data = query("SELECT harga FROM menu WHERE id_menu = $id_m");
        $harga  = $m_data[0]['harga'] ?? 0;

        $q_detail = "INSERT INTO pesanan_detail (id_pesanan, id_menu, level_gula, jumlah, harga) 
                     VALUES ($id_pesanan, $id_m, '$gula', $qty, $harga)";
        
        if (!mysqli_query($conn, $q_detail)) {
            // Jika gagal insert detail, lempar error ke JS
            echo json_encode(['status' => 'error', 'message' => 'Gagal simpan detail pesanan: ' . mysqli_error($conn)]);
            exit;
        }
    }

    // Bersihkan keranjang jika semua berhasil
    $_SESSION['keranjang'] = [];

    // Response Success
    echo json_encode([
        'status'       => 'success',
        'kode_pesanan' => $kode_pesanan
    ]);
    exit;

} else {
    // Jika gagal insert pesanan utama, lempar error MySQL ke JS
    echo json_encode(['status' => 'error', 'message' => 'Gagal simpan pesanan: ' . mysqli_error($conn)]);
    exit;
}