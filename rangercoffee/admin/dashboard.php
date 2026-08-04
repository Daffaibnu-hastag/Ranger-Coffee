<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: index.php");
    exit;
}

/** @var mysqli $conn */
global $conn;

$start_shift = getStartOfShift();

// Fetch Data Shift
$total_pending  = query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'pending' AND created_at >= '$start_shift'")[0]['total'] ?? 0;
$total_diproses = query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'diproses' AND created_at >= '$start_shift'")[0]['total'] ?? 0;
$total_selesai  = query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai' AND created_at >= '$start_shift'")[0]['total'] ?? 0;
$total_batal    = query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'dibatalkan' AND created_at >= '$start_shift'")[0]['total'] ?? 0;
$total_omset    = query("SELECT SUM(total_harga) as omset FROM pesanan WHERE status = 'selesai' AND created_at >= '$start_shift'")[0]['omset'] ?? 0;

$list_kategori = query("SELECT * FROM kategori ORDER BY id_kategori DESC");
$list_menu     = query("SELECT m.*, k.nama_kategori FROM menu m LEFT JOIN kategori k ON m.id_kategori = k.id_kategori ORDER BY m.id_menu DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ranger Coffee</title>
    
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

        body {
            background-color: var(--bg-black);
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            min-height: 100vh;
            background-color: var(--bg-card);
            border-right: 1px solid var(--border-color);
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 20px 15px;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }

        .sidebar-menu {
            padding: 15px 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-menu button.nav-link-custom {
            color: #a0a0a0;
            background: none;
            border: none;
            text-align: left;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 500;
            width: 100%;
            transition: all 0.2s ease;
        }

        .sidebar-menu button.nav-link-custom:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }

        .sidebar-menu button.nav-link-custom.active {
            background: linear-gradient(135deg, var(--accent-gold), #a87d52);
            color: #000000;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(196, 154, 108, 0.25);
        }

        .main-wrapper {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        @media (max-width: 991px) {
            .sidebar { width: 100%; position: relative; min-height: auto; }
            .main-wrapper { margin-left: 0; padding: 15px; }
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 20px;
        }

        .table-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 18px;
        }

        .nav-tabs-custom {
            border-bottom: 1px solid var(--border-color);
            gap: 8px;
        }

        .nav-tabs-custom .nav-link {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            color: #a0a0a0;
            border-radius: 12px 12px 0 0;
            font-weight: 500;
            font-size: 0.88rem;
            padding: 10px 20px;
        }

        .nav-tabs-custom .nav-link.active {
            background: var(--bg-card) !important;
            color: var(--accent-gold) !important;
            border-color: var(--accent-gold) var(--accent-gold) transparent var(--accent-gold) !important;
            font-weight: 600;
        }

        .btn-gold-modal {
            background: linear-gradient(135deg, var(--accent-gold), #a87d52);
            color: #000;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 10px 18px;
        }
        
        .form-control-dark {
            background-color: #1a1a1a;
            border: 1px solid var(--border-color);
            color: #fff;
            border-radius: 10px;
        }
        .form-control-dark:focus {
            background-color: #222;
            border-color: var(--accent-gold);
            color: #fff;
            box-shadow: none;
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation SPA -->
    <div class="sidebar d-flex flex-column">
        <div class="sidebar-brand">
            <h4 class="fw-bold m-0" style="color: var(--accent-gold);">Ranger Coffee</h4>
            <small class="text-white-50" style="font-size: 0.75rem;">Unified Admin System</small>
        </div>

        <div class="sidebar-menu flex-fill" id="mainSidebarTabs" role="tablist">
            <button class="nav-link-custom active" id="tab-btn-overview" data-bs-toggle="tab" data-bs-target="#view-overview" type="button">
                <i class="fas fa-chart-line"></i> Dashboard
            </button>
            <button class="nav-link-custom" id="tab-btn-pesanan" data-bs-toggle="tab" data-bs-target="#view-pesanan" type="button">
                <i class="fas fa-history"></i> Kelola Pesanan
            </button>
            <button class="nav-link-custom" id="tab-btn-menu" data-bs-toggle="tab" data-bs-target="#view-menu" type="button">
                <i class="fas fa-coffee"></i> Kelola Menu
            </button>
            <button class="nav-link-custom" id="tab-btn-kategori" data-bs-toggle="tab" data-bs-target="#view-kategori" type="button">
                <i class="fas fa-tags"></i> Kelola Kategori
            </button>
        </div>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="d-flex align-items-center justify-content-between">
                <div class="overflow-hidden me-2">
                    <div class="fw-bold small text-truncate"><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?></div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Administrator</small>
                </div>
                <a href="logout.php" class="btn btn-sm btn-outline-danger border-0 rounded-3" onclick="return confirm('Yakin ingin keluar?');">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-wrapper">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold m-0" id="currentViewTitle">Dashboard Overview</h3>
                <small class="text-white-50"><i class="fas fa-clock text-warning me-1"></i> Shift Aktif sejak Jam 06.00 WIB Pagi</small>
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <span id="audioStatusBadge" class="badge bg-danger bg-opacity-25 text-danger border border-danger px-3 py-2 rounded-3" style="font-size: 0.8rem;">
                    <i class="fas fa-volume-mute me-1"></i> Audio Belum Aktif
                </span>
                <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm rounded-3 px-3">
                    <i class="fas fa-external-link-alt me-1"></i> Buka Toko
                </a>
            </div>
        </div>

        <div class="tab-content" id="mainAdminTabContent">
            
            <!-- VIEW 1: OVERVIEW DASHBOARD -->
            <div class="tab-pane fade show active" id="view-overview" role="tabpanel">
                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <span class="text-white-50 small fw-medium">Pesanan Pending</span>
                            <h3 id="statTotalPending" class="fw-bold m-0 text-warning mt-2"><?= number_format($total_pending); ?></h3>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <span class="text-white-50 small fw-medium">Pesanan Diproses</span>
                            <h3 id="statTotalDiproses" class="fw-bold m-0 text-info mt-2"><?= number_format($total_diproses); ?></h3>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <span class="text-white-50 small fw-medium">Pesanan Selesai</span>
                            <h3 id="statTotalSelesai" class="fw-bold m-0 text-success mt-2"><?= number_format($total_selesai); ?></h3>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <span class="text-white-50 small fw-medium">Pendapatan Shift Ini</span>
                            <h4 id="statTotalOmset" class="fw-bold m-0 mt-2" style="color: var(--accent-gold);"><?= rupiah($total_omset); ?></h4>
                        </div>
                    </div>
                </div>

                <ul class="nav nav-tabs nav-tabs-custom mb-0" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-pending" type="button">
                            Pending (<span id="cntPending"><?= $total_pending; ?></span>)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-diproses" type="button">
                            Diproses (<span id="cntDiproses"><?= $total_diproses; ?></span>)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-selesai" type="button">
                            Selesai (<span id="cntSelesai"><?= $total_selesai; ?></span>)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-batal" type="button">
                            Dibatalkan (<span id="cntBatal"><?= $total_batal; ?></span>)
                        </button>
                    </li>
                </ul>

                <div class="table-card p-3 shadow-lg" style="border-top-left-radius: 0;">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-pending">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle mb-0">
                                    <thead>
                                        <tr class="text-uppercase small text-white-50">
                                            <th class="ps-3 py-3">Kode</th><th class="py-3">Pelanggan</th><th class="py-3">No. WA</th><th class="py-3">Waktu</th><th class="py-3">Total</th><th class="py-3 text-center">Bukti QRIS</th><th class="py-3 text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyPending"><tr><td colspan="7" class="text-center py-4 text-white-50">Memuat data...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-diproses">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle mb-0">
                                    <thead>
                                        <tr class="text-uppercase small text-white-50">
                                            <th class="ps-3 py-3">Kode</th><th class="py-3">Pelanggan</th><th class="py-3">No. WA</th><th class="py-3">Waktu</th><th class="py-3">Total</th><th class="py-3 text-center">Bukti QRIS</th><th class="py-3 text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyDiproses"><tr><td colspan="7" class="text-center py-4 text-white-50">Memuat data...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-selesai">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle mb-0">
                                    <thead>
                                        <tr class="text-uppercase small text-white-50">
                                            <th class="ps-3 py-3">Kode</th><th class="py-3">Pelanggan</th><th class="py-3">No. WA</th><th class="py-3">Waktu</th><th class="py-3">Total</th><th class="py-3 text-center">Bukti QRIS</th><th class="py-3 text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodySelesai"><tr><td colspan="7" class="text-center py-4 text-white-50">Memuat data...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-batal">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle mb-0">
                                    <thead>
                                        <tr class="text-uppercase small text-white-50">
                                            <th class="ps-3 py-3">Kode</th><th class="py-3">Pelanggan</th><th class="py-3">No. WA</th><th class="py-3">Waktu</th><th class="py-3">Total</th><th class="py-3 text-center">Bukti QRIS</th><th class="py-3 text-center pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyBatal"><tr><td colspan="7" class="text-center py-4 text-white-50">Memuat data...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- VIEW 2: KELOLA PESANAN LENGKAP -->
            <div class="tab-pane fade" id="view-pesanan" role="tabpanel">
                <div class="table-card p-4 shadow-lg">
                    <div class="mb-3">
                        <h5 class="fw-bold m-0" style="color: var(--accent-gold);"><i class="fas fa-history me-2"></i>Arsip Riwayat Pesanan Lengkap</h5>
                        <small class="text-white-50">Seluruh riwayat transaksi dikelompokkan secara rapi berdasarkan tanggal pemesanan.</small>
                    </div>

                    <?php
                    $all_orders_grouped = query("SELECT DATE(created_at) as tgl_transaksi, COUNT(*) as total_order, SUM(total_harga) as omset_tgl 
                                                 FROM pesanan 
                                                 GROUP BY DATE(created_at) 
                                                 ORDER BY tgl_transaksi DESC");
                    ?>

                    <?php if (empty($all_orders_grouped)): ?>
                        <div class="text-center py-5 text-white-50">Belum ada riwayat transaksi.</div>
                    <?php else: ?>
                        <div class="accordion accordion-flush" id="accordionHistoryOrders">
                            <?php foreach ($all_orders_grouped as $index => $group): 
                                $tgl = $group['tgl_transaksi'];
                                $tgl_formatted = date('d F Y', strtotime($tgl));
                                $orders_on_date = query("SELECT * FROM pesanan WHERE DATE(created_at) = '$tgl' ORDER BY id_pesanan DESC");
                            ?>
                                <div class="accordion-item bg-dark text-white border-secondary mb-3 rounded-3 overflow-hidden">
                                    <h2 class="accordion-header" id="heading_<?= $index; ?>">
                                        <button class="accordion-button bg-secondary bg-opacity-25 text-white fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_<?= $index; ?>">
                                            <div class="d-flex justify-content-between align-items-center w-100 pe-3">
                                                <span><i class="fas fa-calendar-alt text-warning me-2"></i> <?= $tgl_formatted; ?></span>
                                                <div>
                                                    <span class="badge bg-primary me-2"><?= $group['total_order']; ?> Transaksi</span>
                                                    <span class="badge bg-success" style="color: #000; font-weight: 700;">Omset: <?= rupiah($group['omset_tgl'] ?? 0); ?></span>
                                                </div>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse_<?= $index; ?>" class="accordion-collapse collapse" data-bs-parent="#accordionHistoryOrders">
                                        <div class="accordion-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-dark table-hover align-middle mb-0">
                                                    <thead>
                                                        <tr class="text-uppercase small text-white-50">
                                                            <th class="ps-3 py-3">Kode</th>
                                                            <th class="py-3">Pelanggan</th>
                                                            <th class="py-3">No. WA</th>
                                                            <th class="py-3">Jam Masuk</th>
                                                            <th class="py-3">Total</th>
                                                            <th class="py-3">Status</th>
                                                            <th class="py-3 text-center pe-3">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($orders_on_date as $p): ?>
                                                            <tr>
                                                                <td class="ps-3 fw-bold" style="color: var(--accent-gold);"><?= $p['kode_pesanan']; ?></td>
                                                                <td class="fw-medium"><?= htmlspecialchars($p['nama_pelanggan']); ?></td>
                                                                <td class="text-white-50"><?= htmlspecialchars($p['no_hp']); ?></td>
                                                                <td class="text-white-50 small"><?= date('H:i', strtotime($p['created_at'])); ?> WIB</td>
                                                                <td class="fw-semibold text-white"><?= rupiah($p['total_harga']); ?></td>
                                                                <td>
                                                                    <?php
                                                                        $st = strtolower($p['status']);
                                                                        if ($st == 'pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
                                                                        elseif ($st == 'diproses') echo '<span class="badge bg-info text-dark">Diproses</span>';
                                                                        elseif ($st == 'selesai') echo '<span class="badge bg-success">Selesai</span>';
                                                                        else echo '<span class="badge bg-danger">Dibatalkan</span>';
                                                                    ?>
                                                                </td>
                                                                <td class="text-center pe-3">
                                                                    <a href="pesanan/detail.php?id=<?= $p['id_pesanan']; ?>" class="btn btn-sm btn-outline-light border-secondary">
                                                                        <i class="fas fa-eye me-1"></i> Detail / Ubah
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- VIEW 3: KELOLA MENU KOPI -->
            <div class="tab-pane fade" id="view-menu" role="tabpanel">
                <div class="table-card p-4 shadow-lg">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="fw-bold m-0" style="color: var(--accent-gold);"><i class="fas fa-coffee me-2"></i>Daftar Katalog Menu Kopi</h5>
                            <small class="text-white-50">Tambah, edit harga, atau ubah status ketersediaan kopi secara instan.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-gold-modal px-3" id="btnOpenTambahMenu"><i class="fas fa-plus me-1"></i> Tambah Menu Baru</button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-uppercase small text-white-50">
                                    <th class="ps-3 py-3">Menu</th>
                                    <th class="py-3">Kategori</th>
                                    <th class="py-3">Harga</th>
                                    <th class="py-3">Status Stok</th>
                                    <th class="py-3 text-center pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyMenuMaster">
                                <?php foreach ($list_menu as $m): ?>
                                    <tr id="menuRow_<?= $m['id_menu']; ?>">
                                        <td class="ps-3 fw-bold">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="../uploads/menu/<?= !empty($m['gambar']) ? $m['gambar'] : 'kopi.png'; ?>" class="rounded-3 menu-img-cell" style="width: 45px; height: 45px; object-fit: cover;" onerror="this.src='../uploads/menu/kopi.png'">
                                                <span class="menu-nama-cell"><?= htmlspecialchars($m['nama_menu']); ?></span>
                                            </div>
                                        </td>
                                        <td class="text-white-50 menu-kat-cell"><?= htmlspecialchars($m['nama_kategori'] ?? '-'); ?></td>
                                        <td class="fw-semibold text-warning menu-harga-cell"><?= rupiah($m['harga']); ?></td>
                                        <td class="menu-status-cell">
                                            <?php if (strtolower($m['status']) == 'tersedia'): ?>
                                                <span class="badge bg-success bg-opacity-25 text-success border border-success">Tersedia</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger bg-opacity-25 text-danger border border-danger">Habis</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-warning me-1 btn-edit-menu"
                                                    data-id="<?= $m['id_menu']; ?>"
                                                    data-kat="<?= $m['id_kategori']; ?>"
                                                    data-nama="<?= htmlspecialchars($m['nama_menu']); ?>"
                                                    data-desc="<?= htmlspecialchars($m['deskripsi'] ?? ''); ?>"
                                                    data-harga="<?= $m['harga']; ?>"
                                                    data-status="<?= $m['status']; ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-menu" data-id="<?= $m['id_menu']; ?>">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- VIEW 4: KELOLA KATEGORI -->
            <div class="tab-pane fade" id="view-kategori" role="tabpanel">
                <div class="table-card p-4 shadow-lg">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="fw-bold m-0" style="color: var(--accent-gold);"><i class="fas fa-tags me-2"></i>Daftar Kategori Menu</h5>
                            <small class="text-white-50">Atur pengelompokan menu kopi dan minuman toko.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-gold-modal px-3" id="btnOpenTambahKat"><i class="fas fa-plus me-1"></i> Tambah Kategori</button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-uppercase small text-white-50">
                                    <th class="ps-3 py-3">No</th>
                                    <th class="py-3">Nama Kategori</th>
                                    <th class="py-3">Icon FontAwesome</th>
                                    <th class="py-3 text-center pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyKatMaster">
                                <?php $no = 1; foreach ($list_kategori as $k): ?>
                                    <tr id="katRow_<?= $k['id_kategori']; ?>">
                                        <td class="ps-3 text-white-50"><?= $no++; ?></td>
                                        <td class="fw-bold kat-nama"><?= htmlspecialchars($k['nama_kategori']); ?></td>
                                        <td class="kat-icon"><i class="fas <?= !empty($k['icon']) ? $k['icon'] : 'fa-coffee'; ?> me-2 text-warning"></i><span><?= htmlspecialchars($k['icon'] ?? 'fa-coffee'); ?></span></td>
                                        <td class="text-center pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-warning me-1 btn-edit-kategori" 
                                                    data-id="<?= $k['id_kategori']; ?>" 
                                                    data-nama="<?= htmlspecialchars($k['nama_kategori']); ?>" 
                                                    data-icon="<?= htmlspecialchars($k['icon'] ?? 'fa-coffee'); ?>">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-kategori" data-id="<?= $k['id_kategori']; ?>">
                                                <i class="fas fa-trash me-1"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL FORM TAMBAH / EDIT MENU (AJAX) -->
    <div class="modal fade" id="modalMenuForm" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary rounded-4 shadow-lg">
                <div class="modal-header border-bottom border-secondary">
                    <h6 class="modal-title fw-bold" style="color: var(--accent-gold);" id="modalMenuTitle">Tambah Menu Baru</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formMenuAction" enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <input type="hidden" name="action" id="menuActionType" value="tambah_menu">
                        <input type="hidden" name="id_menu" id="menuIdField">
                        
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Nama Menu Kopi</label>
                            <input type="text" name="nama_menu" id="menuNamaField" class="form-control form-control-dark" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Kategori Menu</label>
                            <select name="id_kategori" id="menuKatField" class="form-control form-control-dark" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach($list_kategori as $k): ?>
                                    <option value="<?= $k['id_kategori']; ?>"><?= htmlspecialchars($k['nama_kategori']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Harga (Rp)</label>
                            <input type="number" name="harga" id="menuHargaField" class="form-control form-control-dark" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" id="menuDescField" class="form-control form-control-dark" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Status Stok</label>
                            <select name="status" id="menuStatusField" class="form-control form-control-dark">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Habis">Habis</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Foto Gambar Menu</label>
                            <input type="file" name="gambar" class="form-control form-control-dark" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary p-3">
                        <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-gold-modal px-4"><i class="fas fa-save me-1"></i> Simpan Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL FORM TAMBAH / EDIT KATEGORI (AJAX) -->
    <div class="modal fade" id="modalKatForm" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary rounded-4 shadow-lg">
                <div class="modal-header border-bottom border-secondary">
                    <h6 class="modal-title fw-bold" style="color: var(--accent-gold);" id="modalKatTitle">Tambah Kategori</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formKatAction">
                    <div class="modal-body p-4">
                        <input type="hidden" name="action" id="katActionType" value="tambah_kategori">
                        <input type="hidden" name="id_kategori" id="katIdField">
                        
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Nama Kategori</label>
                            <input type="text" name="nama_kategori" id="katNamaField" class="form-control form-control-dark" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50 fw-semibold">Ikon FontAwesome (Contoh: fa-coffee, fa-glass-martini)</label>
                            <input type="text" name="icon" id="katIconField" class="form-control form-control-dark" placeholder="fa-coffee" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary p-3">
                        <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-gold-modal px-4"><i class="fas fa-save me-1"></i> Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL UNMUTE AUDIO -->
    <div class="modal fade" id="modalAudioSetup" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary rounded-4 shadow-lg text-center p-4">
                <div class="mb-3 text-warning">
                    <i class="fas fa-bell fa-4x"></i>
                </div>
                <h4 class="fw-bold mb-2" style="color: var(--accent-gold);">Aktifkan Bel Notifikasi Admin</h4>
                <p class="text-white-50 small mb-4">
                    Sistem memerlukan izin audio agar bel kasir otomatis berbunyi kencang saat ada pesanan baru. <br><strong class="text-white">Suara akan aktif terus tanpa mati meski Anda berpindah-pindah menu!</strong>
                </p>
                <button id="btnStartAdminSystem" type="button" class="btn btn-gold-modal w-100 py-3 text-uppercase">
                    <i class="fas fa-volume-up me-2"></i> Masuk & Aktifkan Notifikasi Suara
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Preview Bukti Transfer -->
    <div class="modal fade" id="modalPreviewBukti" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border border-secondary rounded-4">
                <div class="modal-header border-bottom border-secondary">
                    <h6 class="modal-title fw-bold">Bukti Transfer Pembayaran</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-3">
                    <img id="imgBuktiPreview" src="" class="img-fluid rounded-3 shadow" style="max-height: 450px; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- ENGINE AUDIO & CRUD AJAX -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        let lastPendingCount = null;
        let audioCtx = null;
        const modalAudio = new bootstrap.Modal(document.getElementById('modalAudioSetup'));
        const btnStart = document.getElementById('btnStartAdminSystem');
        const audioBadge = document.getElementById('audioStatusBadge');

        modalAudio.show();

        function playOrderBellSound() {
            try {
                if (!audioCtx) return;
                if (audioCtx.state === 'suspended') audioCtx.resume();

                const osc1 = audioCtx.createOscillator();
                const gain1 = audioCtx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(520, audioCtx.currentTime);
                gain1.gain.setValueAtTime(0.4, audioCtx.currentTime);
                gain1.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.35);
                osc1.connect(gain1);
                gain1.connect(audioCtx.destination);
                osc1.start();
                osc1.stop(audioCtx.currentTime + 0.35);

                setTimeout(() => {
                    if(!audioCtx) return;
                    const osc2 = audioCtx.createOscillator();
                    const gain2 = audioCtx.createGain();
                    osc2.type = 'sine';
                    osc2.frequency.setValueAtTime(880, audioCtx.currentTime);
                    gain2.gain.setValueAtTime(0.5, audioCtx.currentTime);
                    gain2.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.65);
                    osc2.connect(gain2);
                    gain2.connect(audioCtx.destination);
                    osc2.start();
                    osc2.stop(audioCtx.currentTime + 0.65);
                }, 160);
            } catch (e) { console.error("Audio Error:", e); }
        }

        if (btnStart) {
            btnStart.addEventListener('click', function () {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                audioCtx.resume().then(() => {
                    playOrderBellSound();
                    modalAudio.hide();
                    if (audioBadge) {
                        audioBadge.className = "badge bg-success bg-opacity-25 text-success border border-success px-3 py-2 rounded-3";
                        audioBadge.innerHTML = `<i class="fas fa-volume-up me-1"></i> Bel Notifikasi Aktif`;
                    }
                });
            });
        }

        function renderTableRows(items) {
            if (!items || items.length === 0) {
                return `<tr><td colspan="7" class="text-center py-4 text-white-50">Tidak ada pesanan pada shift ini.</td></tr>`;
            }
            let html = '';
            items.forEach(p => {
                let buktiBtn = p.bukti_transfer 
                    ? `<button class="btn btn-sm btn-outline-success border-0 bg-success bg-opacity-10 text-success fw-semibold btn-preview-tf" data-img="../uploads/bukti/${p.bukti_transfer}"><i class="fas fa-image me-1"></i> Ada Bukti</button>` 
                    : `<span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary">Belum TF</span>`;

                html += `
                    <tr>
                        <td class="ps-3 fw-bold" style="color: var(--accent-gold);">${p.kode_pesanan}</td>
                        <td class="fw-medium">${p.nama_pelanggan}</td>
                        <td class="text-white-50">${p.no_hp}</td>
                        <td class="text-white-50 small">${p.formatted_date}</td>
                        <td class="fw-semibold text-white">${p.total_harga_rp}</td>
                        <td class="text-center">${buktiBtn}</td>
                        <td class="text-center pe-3">
                            <a href="pesanan/detail.php?id=${p.id_pesanan}" class="btn btn-sm btn-outline-light border-secondary">
                                <i class="fas fa-eye me-1"></i> Detail / Ubah
                            </a>
                        </td>
                    </tr>
                `;
            });
            return html;
        }

        function checkNewOrders() {
            fetch('api-cek-pesanan.php')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'unauthorized') return;

                    document.getElementById('statTotalPending').textContent  = data.total_pending;
                    document.getElementById('statTotalDiproses').textContent = data.total_diproses;
                    document.getElementById('statTotalSelesai').textContent  = data.total_selesai;
                    document.getElementById('statTotalOmset').textContent    = data.total_omset;

                    document.getElementById('cntPending').textContent  = data.total_pending;
                    document.getElementById('cntDiproses').textContent = data.total_diproses;
                    document.getElementById('cntSelesai').textContent  = data.total_selesai;
                    document.getElementById('cntBatal').textContent    = data.total_batal;

                    const currentPending = parseInt(data.total_pending) || 0;
                    if (lastPendingCount !== null && currentPending > lastPendingCount) {
                        playOrderBellSound();
                    }
                    lastPendingCount = currentPending;

                    document.getElementById('tbodyPending').innerHTML  = renderTableRows(data.pesanan_pending);
                    document.getElementById('tbodyDiproses').innerHTML = renderTableRows(data.pesanan_diproses);
                    document.getElementById('tbodySelesai').innerHTML  = renderTableRows(data.pesanan_selesai);
                    document.getElementById('tbodyBatal').innerHTML    = renderTableRows(data.pesanan_batal);
                })
                .catch(error => console.error('Error Polling Dashboard:', error));
        }

        // --- HANDLER MODAL KELOLA KATEGORI ---
        const modalKat = new bootstrap.Modal(document.getElementById('modalKatForm'));
        
        document.getElementById('btnOpenTambahKat').addEventListener('click', function() {
            document.getElementById('modalKatTitle').textContent = "Tambah Kategori Baru";
            document.getElementById('katActionType').value = "tambah_kategori";
            document.getElementById('katIdField').value = "";
            document.getElementById('katNamaField').value = "";
            document.getElementById('katIconField').value = "fa-coffee";
            modalKat.show();
        });

        document.addEventListener('click', function(e) {
            const btnEdit = e.target.closest('.btn-edit-kategori');
            if (btnEdit) {
                document.getElementById('modalKatTitle').textContent = "Edit Kategori";
                document.getElementById('katActionType').value = "edit_kategori";
                document.getElementById('katIdField').value = btnEdit.getAttribute('data-id');
                document.getElementById('katNamaField').value = btnEdit.getAttribute('data-nama');
                document.getElementById('katIconField').value = btnEdit.getAttribute('data-icon');
                modalKat.show();
            }

            const btnHapus = e.target.closest('.btn-hapus-kategori');
            if (btnHapus) {
                if (confirm('Yakin ingin menghapus kategori ini beserta menu di dalamnya?')) {
                    const id = btnHapus.getAttribute('data-id');
                    const fd = new FormData();
                    fd.append('action', 'hapus_kategori');
                    fd.append('id_kategori', id);

                    fetch('api-kelola.php', { method: 'POST', body: fd })
                        .then(res => res.json())
                        .then(res => {
                            alert(res.message);
                            if (res.status === 'success') window.location.reload();
                        });
                }
            }
        });

        document.getElementById('formKatAction').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fetch('api-kelola.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(res => {
                    alert(res.message);
                    if (res.status === 'success') window.location.reload();
                });
        });

        // --- HANDLER MODAL KELOLA MENU ---
        const modalMenu = new bootstrap.Modal(document.getElementById('modalMenuForm'));

        document.getElementById('btnOpenTambahMenu').addEventListener('click', function() {
            document.getElementById('modalMenuTitle').textContent = "Tambah Menu Kopi Baru";
            document.getElementById('menuActionType').value = "tambah_menu";
            document.getElementById('menuIdField').value = "";
            document.getElementById('menuNamaField').value = "";
            document.getElementById('menuHargaField').value = "";
            document.getElementById('menuDescField').value = "";
            document.getElementById('menuKatField').value = "";
            document.getElementById('menuStatusField').value = "Tersedia";
            modalMenu.show();
        });

        document.addEventListener('click', function(e) {
            const btnEdit = e.target.closest('.btn-edit-menu');
            if (btnEdit) {
                document.getElementById('modalMenuTitle').textContent = "Edit Menu Kopi";
                document.getElementById('menuActionType').value = "edit_menu";
                document.getElementById('menuIdField').value = btnEdit.getAttribute('data-id');
                document.getElementById('menuNamaField').value = btnEdit.getAttribute('data-nama');
                document.getElementById('menuHargaField').value = btnEdit.getAttribute('data-harga');
                document.getElementById('menuDescField').value = btnEdit.getAttribute('data-desc');
                document.getElementById('menuKatField').value = btnEdit.getAttribute('data-kat');
                document.getElementById('menuStatusField').value = btnEdit.getAttribute('data-status');
                modalMenu.show();
            }

            const btnHapus = e.target.closest('.btn-hapus-menu');
            if (btnHapus) {
                if (confirm('Yakin ingin menghapus menu ini?')) {
                    const id = btnHapus.getAttribute('data-id');
                    const fd = new FormData();
                    fd.append('action', 'hapus_menu');
                    fd.append('id_menu', id);

                    fetch('api-kelola.php', { method: 'POST', body: fd })
                        .then(res => res.json())
                        .then(res => {
                            alert(res.message);
                            if (res.status === 'success') window.location.reload();
                        });
                }
            }
        });

        document.getElementById('formMenuAction').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fetch('api-kelola.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(res => {
                    alert(res.message);
                    if (res.status === 'success') window.location.reload();
                });
        });

        // Title Switcher
        document.querySelectorAll('#mainSidebarTabs button').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('currentViewTitle').textContent = this.innerText.trim();
            });
        });

        // Modal Preview TF Listener
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-preview-tf');
            if (btn) {
                const imgUrl = btn.getAttribute('data-img');
                const modalImg = document.getElementById('imgBuktiPreview');
                if (modalImg && imgUrl) {
                    modalImg.src = imgUrl;
                    const modal = new bootstrap.Modal(document.getElementById('modalPreviewBukti'));
                    modal.show();
                }
            }
        });

        checkNewOrders();
        setInterval(checkNewOrders, 3000);
    });
    </script>
</body>
</html> 