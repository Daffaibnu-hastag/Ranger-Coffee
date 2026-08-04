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

$pesan_sukses = '';
$pesan_error  = '';

// Handle CRUD Kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // TAMBAH KATEGORI
    if ($action === 'tambah') {
        $nama_kategori = mysqli_real_escape_string($conn, trim($_POST['nama_kategori']));
        $icon          = mysqli_real_escape_string($conn, trim($_POST['icon']));

        if (!empty($nama_kategori)) {
            mysqli_query($conn, "INSERT INTO kategori (nama_kategori, icon) VALUES ('$nama_kategori', '$icon')");
            $pesan_sukses = 'Kategori berhasil ditambahkan!';
        } else {
            $pesan_error = 'Nama kategori wajib diisi!';
        }
    }

    // EDIT KATEGORI
    if ($action === 'edit') {
        $id_kategori   = (int)$_POST['id_kategori'];
        $nama_kategori = mysqli_real_escape_string($conn, trim($_POST['nama_kategori']));
        $icon          = mysqli_real_escape_string($conn, trim($_POST['icon']));

        if ($id_kategori > 0 && !empty($nama_kategori)) {
            mysqli_query($conn, "UPDATE kategori SET nama_kategori = '$nama_kategori', icon = '$icon' WHERE id_kategori = $id_kategori");
            $pesan_sukses = 'Kategori berhasil diperbarui!';
        }
    }

    // HAPUS KATEGORI
    if ($action === 'hapus') {
        $id_kategori = (int)$_POST['id_kategori'];
        if ($id_kategori > 0) {
            mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id_kategori");
            $pesan_sukses = 'Kategori berhasil dihapus!';
        }
    }
}

$kategori_list = query("SELECT k.*, COUNT(m.id_menu) as total_menu FROM kategori k LEFT JOIN menu m ON k.id_kategori = m.id_kategori GROUP BY k.id_kategori ORDER BY k.id_kategori DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Ranger Coffee</title>
    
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
        .btn-gold:hover { background: linear-gradient(135deg, #d6ab7d, var(--accent-gold)); color: #000; }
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
            <a href="../pesanan/index.php"><i class="fas fa-shopping-bag"></i> Kelola Pesanan</a>
            <a href="../menu/index.php"><i class="fas fa-coffee"></i> Kelola Menu</a>
            <a href="index.php" class="active"><i class="fas fa-tags"></i> Kelola Kategori</a>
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
                <h3 class="fw-bold m-0">Kelola Kategori Menu</h3>
                <small class="text-white-50">Pengelompokan jenis produk kopi & minuman</small>
            </div>
            <button class="btn btn-gold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Tambah Kategori
            </button>
        </div>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success bg-success bg-opacity-25 text-success border-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= $pesan_sukses; ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tabel Kategori -->
        <div class="card card-custom overflow-hidden shadow-lg">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-uppercase small text-white-50">
                            <th class="ps-3 py-3">No</th>
                            <th class="py-3">Icon</th>
                            <th class="py-3">Nama Kategori</th>
                            <th class="py-3">Jumlah Item Menu</th>
                            <th class="py-3 text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kategori_list)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-white-50">Belum ada kategori ditambahkan.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($kategori_list as $k): ?>
                                <tr>
                                    <td class="ps-3 text-white-50"><?= $no++; ?></td>
                                    <td><i class="fas <?= !empty($k['icon']) ? $k['icon'] : 'fa-coffee'; ?> fs-5" style="color: var(--accent-gold);"></i></td>
                                    <td class="fw-bold text-white"><?= htmlspecialchars($k['nama_kategori']); ?></td>
                                    <td><span class="badge bg-secondary px-2 py-1"><?= $k['total_menu']; ?> Menu</span></td>
                                    <td class="text-center pe-3">
                                        <button class="btn btn-sm btn-outline-warning border-secondary me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $k['id_kategori']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form action="" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kategori ini?');">
                                            <input type="hidden" name="action" value="hapus">
                                            <input type="hidden" name="id_kategori" value="<?= $k['id_kategori']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-secondary">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Kategori -->
                                <div class="modal fade" id="modalEdit<?= $k['id_kategori']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content bg-dark text-white border border-secondary rounded-4">
                                            <div class="modal-header border-bottom border-secondary">
                                                <h6 class="modal-title fw-bold">Edit Kategori #<?= $k['id_kategori']; ?></h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="" method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="action" value="edit">
                                                    <input type="hidden" name="id_kategori" value="<?= $k['id_kategori']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label small text-white-50">Nama Kategori</label>
                                                        <input type="text" name="nama_kategori" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" value="<?= htmlspecialchars($k['nama_kategori']); ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small text-white-50">Class FontAwesome Icon (Contoh: fa-mug-hot)</label>
                                                        <input type="text" name="icon" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" value="<?= htmlspecialchars($k['icon']); ?>">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top border-secondary">
                                                    <button type="submit" class="btn btn-gold px-4 fw-bold">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kategori -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border border-secondary rounded-4">
                <div class="modal-header border-bottom border-secondary">
                    <h6 class="modal-title fw-bold">Tambah Kategori Baru</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="tambah">
                        <div class="mb-3">
                            <label class="form-label small text-white-50">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" placeholder="Contoh: Espresso Based" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50">Class FontAwesome Icon (Opsional)</label>
                            <input type="text" name="icon" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" placeholder="Contoh: fa-coffee">
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="submit" class="btn btn-gold px-4 fw-bold">Tambah Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>