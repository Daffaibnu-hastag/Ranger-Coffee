<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

$kode = mysqli_real_escape_string($conn, $_GET['kode'] ?? '');

if (empty($kode)) {
    echo json_encode(['status' => 'error', 'message' => 'Kode pesanan tidak ditemukan']);
    exit;
}

$pesanan = query("SELECT kode_pesanan, nama_pelanggan, status, total_harga, created_at FROM pesanan WHERE kode_pesanan = '$kode'");

if (empty($pesanan)) {
    echo json_encode(['status' => 'not_found']);
    exit;
}

$p = $pesanan[0];

echo json_encode([
    'status'       => 'success',
    'kode_pesanan' => $p['kode_pesanan'],
    'nama'         => htmlspecialchars($p['nama_pelanggan']),
    'status_order' => strtolower($p['status']),
    'total_rp'     => rupiah($p['total_harga']),
    'waktu'        => date('H:i', strtotime($p['created_at']))
]);
exit;