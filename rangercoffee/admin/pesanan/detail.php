<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: ../index.php");
    exit;
}

/** @var mysqli $conn */
global $conn;

$id_pesanan = (int)($_GET['id'] ?? 0);
$pesanan = query("SELECT * FROM pesanan WHERE id_pesanan = $id_pesanan");

if (empty($pesanan)) {
    header("Location: index.php");
    exit;
}

$p = $pesanan[0];
$pesan_sukses = '';

// Update Status Pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE pesanan SET status = '$status_baru' WHERE id_pesanan = $id_pesanan");
    $pesan_sukses = "Status pesanan berhasil diperbarui menjadi " . strtoupper($status_baru);
    
    // Refresh Data
    $pesanan = query("SELECT * FROM pesanan WHERE id_pesanan = $id_pesanan");
    $p = $pesanan[0];
}

$detail_items = query("SELECT d.*, m.nama_menu, m.gambar FROM detail_pesanan d JOIN menu m ON d.id_menu = m.id_menu WHERE d.id_pesanan = $id_pesanan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $p['kode_pesanan']; ?> - Ranger Coffee</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-black: #0a0a0a;
            --bg-card: #141414;
            --accent-gold: #c49a6c;
            --border-color: rgba(255, 255, 255, 0.08);
        }

        body { background-color: var(--bg-black); color: #ffffff; font-family: 'Poppins', sans-serif; min-height: 100vh; }
        .sidebar { min-height: 100vh; background-color: var(--bg-card); border-right: 1px solid var(--border-color); width: 260px; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar-brand { padding: 20px 15px; border-bottom: 1px solid var(--border-color); text-align: center; }
        .sidebar-menu { padding: 15px 10px; display: flex; flex-direction: column; gap: 6px; }
        .sidebar-menu a { color: #a0a0a0; text-decoration: none; padding: 12px 16px; display: flex; align-items: center; gap: 12px; border-radius: 12px; font-size: 0.88rem; font-weight: 500; transition: all 0.2s; }
        .sidebar-menu a:hover { background: rgba(255, 255, 255, 0.05); color: #ffffff; }
        .sidebar-menu a.active { background: linear-gradient(135deg, var(--accent-gold), #a87d52); color: #000000; font-weight: 600; }
        .main-wrapper { margin-left: 260px; padding: 30px; }
        @media (max-width: 991px) { .sidebar { width: 100%; position: relative; min-height: auto; } .main-wrapper { margin-left: 0; padding: 15px; } }
        .card-custom { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 18px; }
        .btn-gold { background: linear-gradient(135deg, var(--accent-gold), #a87d52); color: #000; font-weight: 600; border: none; border-radius: 10px; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column">
        <div class="sidebar-brand">
            <h4 class="fw-bold m-0" style="color: var(--accent-gold);">Ranger Coffee</h4>
            <small class="text-white-50" style="font-size: 0.75rem;">Admin Management System</small>
        </div>
        <div class="sidebar-menu flex-fill">
            <a href="../dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="index.php" class="active"><i class="fas fa-shopping-bag"></i> Kelola Pesanan</a>
            <a href="../menu/index.php"><i class="fas fa-coffee"></i> Kelola Menu</a>
            <a href="../kategori/index.php"><i class="fas fa-tags"></i> Kelola Kategori</a>
        </div>
        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="d-flex align-items-center justify-content-between">
                <div class="overflow-hidden me-2">
                    <div class="fw-bold small text-truncate"><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?></div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Administrator</small>
                </div>
                <a href="../logout.php" class="btn btn-sm btn-outline-danger border-0 rounded-3" onclick="return confirm('Yakin ingin keluar?');"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="index.php" class="btn btn-sm btn-outline-light border-secondary mb-2 rounded-3"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                <h3 class="fw-bold m-0">Detail Pesanan #<?= $p['kode_pesanan']; ?></h3>
            </div>
        </div>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success bg-success bg-opacity-25 text-success border-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= $pesan_sukses; ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            
            <!-- Information & Status Form -->
            <div class="col-12 col-lg-7">
                <div class="card card-custom p-4 shadow-lg mb-4">
                    <h5 class="fw-bold mb-3" style="color: var(--accent-gold);"><i class="fas fa-user me-2"></i>Informasi Pelanggan</h5>
                    <div class="row g-2 mb-3 text-white-50 small">
                        <div class="col-4">Nama Pelanggan</div>
                        <div class="col-8 text-white fw-bold">: <?= htmlspecialchars($p['nama_pelanggan']); ?></div>
                        
                        <div class="col-4">No. WhatsApp</div>
                        <div class="col-8 text-white">: <?= $p['no_hp']; ?></div>

                        <div class="col-4">Waktu Pesan</div>
                        <div class="col-8 text-white">: <?= date('d M Y, H:i', strtotime($p['created_at'])); ?></div>

                        <div class="col-4">Catatan</div>
                        <div class="col-8 text-white">: <?= htmlspecialchars($p['catatan'] ?? '-'); ?></div>
                    </div>

                    <hr class="border-secondary opacity-25">

                    <!-- Form Ubah Status -->
                    <form action="" method="POST" class="mt-3">
                        <label class="form-label fw-bold text-white small mb-2">Ubah Status Pesanan Ini:</label>
                        <div class="d-flex gap-2">
                            <select name="status" class="form-select bg-dark text-white border-secondary">
                                <option value="pending" <?= strtolower($p['status']) == 'pending' ? 'selected' : ''; ?>>PENDING (Menunggu Konfirmasi)</option>
                                <option value="diproses" <?= strtolower($p['status']) == 'diproses' ? 'selected' : ''; ?>>DIPROSES (Kopi Sedang Dibuat)</option>
                                <option value="selesai" <?= strtolower($p['status']) == 'selesai' ? 'selected' : ''; ?>>SELESAI (Transaksi Lunas)</option>
                                <option value="dibatalkan" <?= strtolower($p['status']) == 'dibatalkan' ? 'selected' : ''; ?>>DIBATALKAN</option>
                            </select>
                            <button type="submit" class="btn btn-gold px-4 text-nowrap"><i class="fas fa-save me-1"></i> Simpan Status</button>
                        </div>
                    </form>
                </div>

                <!-- Table Item Pesanan -->
                <div class="card card-custom overflow-hidden shadow-lg">
                    <div class="p-3 border-bottom border-secondary border-opacity-25">
                        <h6 class="fw-bold m-0" style="color: var(--accent-gold);"><i class="fas fa-coffee me-2"></i>Daftar Item Kopi</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-dark align-middle mb-0">
                            <thead>
                                <tr class="text-uppercase small text-white-50">
                                    <th class="ps-3 py-2">Item</th>
                                    <th class="py-2">Level Gula</th>
                                    <th class="py-2">Qty</th>
                                    <th class="py-2 text-end pe-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($detail_items as $d): ?>
                                    <tr>
                                        <td class="ps-3 fw-medium"><?= htmlspecialchars($d['nama_menu']); ?></td>
                                        <td><span class="badge bg-secondary px-2"><?= $d['level_gula']; ?></span></td>
                                        <td><?= $d['jumlah']; ?>x</td>
                                        <td class="text-end pe-3 fw-bold" style="color: var(--accent-gold);"><?= rupiah($d['harga'] * $d['jumlah']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="border-top border-secondary">
                                    <td colspan="3" class="ps-3 fw-bold text-uppercase">Total Pembayaran</td>
                                    <td class="text-end pe-3 fw-bold fs-5 text-success"><?= rupiah($p['total_harga']); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Evidence / Bukti TF -->
            <div class="col-12 col-lg-5">
                <div class="card card-custom p-4 shadow-lg text-center">
                    <h5 class="fw-bold mb-3" style="color: var(--accent-gold);"><i class="fas fa-receipt me-2"></i>Bukti Transfer QRIS</h5>
                    
                    <?php if (!empty($p['bukti_transfer'])): ?>
                        <div class="bg-dark p-2 rounded-3 border border-secondary mb-3">
                            <a href="../../uploads/bukti/<?= $p['bukti_transfer']; ?>" target="_blank">
                                <img src="../../uploads/bukti/<?= $p['bukti_transfer']; ?>" class="img-fluid rounded-3" style="max-height: 380px; object-fit: contain;">
                            </a>
                        </div>
                        <small class="text-white-50 d-block mb-3">*Klik gambar untuk melihat ukuran penuh</small>
                    <?php else: ?>
                        <div class="py-5 text-white-50">
                            <i class="fas fa-exclamation-circle fa-3x text-secondary mb-2"></i>
                            <p class="mb-0">Pelanggan belum mengunggah bukti transfer.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</body>
</html>