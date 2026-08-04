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

// Filtering & Search
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search        = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

$query_sql = "SELECT * FROM pesanan WHERE 1=1";

if (!empty($status_filter)) {
    $query_sql .= " AND status = '$status_filter'";
}

if (!empty($search)) {
    $query_sql .= " AND (kode_pesanan LIKE '%$search%' OR nama_pelanggan LIKE '%$search%' OR no_hp LIKE '%$search%')";
}

$query_sql .= " ORDER BY id_pesanan DESC";
$pesanan_list = query($query_sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Ranger Coffee</title>
    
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

        .sidebar-brand { padding: 20px 15px; border-bottom: 1px solid var(--border-color); text-align: center; }
        .sidebar-menu { padding: 15px 10px; display: flex; flex-direction: column; gap: 6px; }
        .sidebar-menu a {
            color: #a0a0a0; text-decoration: none; padding: 12px 16px;
            display: flex; align-items: center; gap: 12px; border-radius: 12px;
            font-size: 0.88rem; font-weight: 500; transition: all 0.2s ease;
        }
        .sidebar-menu a:hover { background: rgba(255, 255, 255, 0.05); color: #ffffff; }
        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--accent-gold), #a87d52);
            color: #000000; font-weight: 600;
        }

        .main-wrapper { margin-left: 260px; padding: 30px; }
        @media (max-width: 991px) {
            .sidebar { width: 100%; position: relative; min-height: auto; }
            .main-wrapper { margin-left: 0; padding: 15px; }
        }

        .card-custom {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 18px;
        }

        .form-control-dark, .form-select-dark {
            background-color: #1c1c1c;
            border: 1px solid var(--border-color);
            color: #ffffff;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 0.88rem;
        }
        .form-control-dark:focus, .form-select-dark:focus {
            background-color: #222; border-color: var(--accent-gold); color: #fff; box-shadow: none;
        }

        .badge-pending { background-color: rgba(217, 107, 39, 0.2); color: #f39c12; border: 1px solid rgba(217, 107, 39, 0.4); }
        .badge-diproses { background-color: rgba(52, 152, 219, 0.2); color: #3498db; border: 1px solid rgba(52, 152, 219, 0.4); }
        .badge-selesai { background-color: rgba(46, 204, 113, 0.2); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.4); }
        .badge-dibatalkan { background-color: rgba(231, 76, 60, 0.2); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.4); }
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
                <a href="../logout.php" class="btn btn-sm btn-outline-danger border-0 rounded-3" onclick="return confirm('Yakin ingin keluar?');">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold m-0">Kelola Semua Pesanan</h3>
                <small class="text-white-50">Daftar transaksi masuk dari pelanggan</small>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card card-custom p-3 mb-4 shadow-sm">
            <form action="" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-white-50"><i class="fas fa-search"></i></span>
                        <input type="text" name="q" class="form-control form-control-dark" placeholder="Cari Kode / Nama Pelanggan / No. HP..." value="<?= htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="status" class="form-select form-select-dark" onchange="this.form.submit()">
                        <option value="">-- Filter Semua Status --</option>
                        <option value="pending" <?= $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="diproses" <?= $status_filter == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                        <option value="selesai" <?= $status_filter == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                        <option value="dibatalkan" <?= $status_filter == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-warning fw-semibold px-3 w-100" style="background-color: var(--accent-gold); border: none; color: #000;">Filter</button>
                    <a href="index.php" class="btn btn-sm btn-outline-light px-3"><i class="fas fa-redo"></i></a>
                </div>
            </form>
        </div>

        <!-- Tabel Pesanan -->
        <div class="card card-custom overflow-hidden shadow-lg">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-uppercase small text-white-50">
                            <th class="ps-3 py-3">Kode</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">No. WhatsApp</th>
                            <th class="py-3">Tanggal / Waktu</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pesanan_list)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-white-50">Tidak ada data pesanan ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pesanan_list as $p): 
                                $st = strtolower($p['status']);
                                $badgeClass = [
                                    'pending'   => 'badge-pending',
                                    'diproses'  => 'badge-diproses',
                                    'selesai'   => 'badge-selesai',
                                    'dibatalkan'=> 'badge-dibatalkan'
                                ][$st] ?? 'bg-secondary';
                            ?>
                                <tr>
                                    <td class="ps-3 fw-bold" style="color: var(--accent-gold);"><?= $p['kode_pesanan']; ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($p['nama_pelanggan']); ?></td>
                                    <td class="text-white-50"><?= $p['no_hp']; ?></td>
                                    <td class="small text-white-50"><i class="far fa-clock me-1"></i><?= date('d M Y, H:i', strtotime($p['created_at'])); ?></td>
                                    <td class="fw-semibold text-white"><?= rupiah($p['total_harga']); ?></td>
                                    <td><span class="badge <?= $badgeClass; ?> px-2 py-1"><?= strtoupper($st); ?></span></td>
                                    <td class="text-center pe-3">
                                        <a href="detail.php?id=<?= $p['id_pesanan']; ?>" class="btn btn-sm btn-outline-light border-secondary rounded-3">
                                            <i class="fas fa-eye me-1"></i> Detail / Status
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html> 