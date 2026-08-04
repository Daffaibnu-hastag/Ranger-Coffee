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

// Handle CRUD Menu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // TAMBAH / EDIT MENU
    if ($action === 'simpan') {
        $id_menu     = (int)($_POST['id_menu'] ?? 0);
        $nama_menu   = mysqli_real_escape_string($conn, trim($_POST['nama_menu']));
        $id_kategori = (int)$_POST['id_kategori'];
        $harga       = (int)$_POST['harga'];
        $deskripsi   = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
        
        // Proteksi Nilai Status (Hanya Boleh 'tersedia' atau 'habis')
        $status_input = strtolower(trim($_POST['status'] ?? ''));
        $status       = in_array($status_input, ['tersedia', 'habis']) ? $status_input : 'tersedia';

        // Upload Gambar
        $nama_gambar_db = $_POST['gambar_lama'] ?? '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES['gambar']['tmp_name'];
            $file_name = $_FILES['gambar']['name'];
            $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $ext_allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $ext_allowed)) {
                $nama_gambar_db = time() . '_' . uniqid() . '.' . $ext;
                $target_upload  = __DIR__ . '/../../uploads/menu/' . $nama_gambar_db;
                move_uploaded_file($file_tmp, $target_upload);
            }
        }

        if ($id_menu > 0) {
            // Update
            $query_update = "UPDATE menu SET 
                             nama_menu = '$nama_menu', 
                             id_kategori = $id_kategori, 
                             harga = $harga, 
                             deskripsi = '$deskripsi', 
                             status = '$status', 
                             gambar = '$nama_gambar_db' 
                             WHERE id_menu = $id_menu";
            mysqli_query($conn, $query_update);
            $pesan_sukses = 'Menu berhasil diperbarui!';
        } else {
            // Insert Baru
            $query_insert = "INSERT INTO menu (nama_menu, id_kategori, harga, deskripsi, status, gambar) 
                             VALUES ('$nama_menu', $id_kategori, $harga, '$deskripsi', '$status', '$nama_gambar_db')";
            mysqli_query($conn, $query_insert);
            $pesan_sukses = 'Menu baru berhasil ditambahkan!';
        }
    }

    // HAPUS MENU
    if ($action === 'hapus') {
        $id_menu = (int)$_POST['id_menu'];
        if ($id_menu > 0) {
            mysqli_query($conn, "DELETE FROM menu WHERE id_menu = $id_menu");
            $pesan_sukses = 'Menu berhasil dihapus!';
        }
    }
}

$kategori_opt = query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$menu_list    = query("SELECT m.*, k.nama_kategori FROM menu m LEFT JOIN kategori k ON m.id_kategori = k.id_kategori ORDER BY m.id_menu DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Ranger Coffee</title>
    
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

        /* Custom Radio Buttons Status Stok */
        .btn-status-pill {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #a0a0a0;
            border-radius: 12px;
            padding: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        /* Status Tersedia Checked (Hijau Glow) */
        .btn-check-ready:checked + .btn-status-ready {
            background: rgba(46, 204, 113, 0.18) !important;
            border-color: #2ecc71 !important;
            color: #2ecc71 !important;
            box-shadow: 0 0 12px rgba(46, 204, 113, 0.25);
        }

        /* Status Habis Checked (Merah Glow) */
        .btn-check-empty:checked + .btn-status-empty {
            background: rgba(231, 76, 60, 0.18) !important;
            border-color: #e74c3c !important;
            color: #e74c3c !important;
            box-shadow: 0 0 12px rgba(231, 76, 60, 0.25);
        }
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
            <a href="index.php" class="active"><i class="fas fa-coffee"></i> Kelola Menu</a>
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
                <h3 class="fw-bold m-0">Kelola Menu Kopi</h3>
                <small class="text-white-50">Daftar produk minuman & makanan yang dijual</small>
            </div>
            <button class="btn btn-gold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Tambah Menu Baru
            </button>
        </div>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success bg-success bg-opacity-25 text-success border-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= $pesan_sukses; ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tabel Menu -->
        <div class="card card-custom overflow-hidden shadow-lg">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-uppercase small text-white-50">
                            <th class="ps-3 py-3">Produk</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($menu_list)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-white-50">Belum ada menu kopi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($menu_list as $m): 
                                $gambar = !empty($m['gambar']) ? $m['gambar'] : 'kopi.png';
                            ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="../../uploads/menu/<?= $gambar; ?>" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;" onerror="this.src='../../uploads/menu/kopi.png'">
                                            <div>
                                                <div class="fw-bold text-white"><?= htmlspecialchars($m['nama_menu']); ?></div>
                                                <small class="text-white-50"><?= htmlspecialchars(mb_strimwidth($m['deskripsi'] ?? '', 0, 35, '...')); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary px-2 py-1"><?= htmlspecialchars($m['nama_kategori'] ?? 'Umum'); ?></span></td>
                                    <td class="fw-semibold" style="color: var(--accent-gold);"><?= rupiah($m['harga']); ?></td>
                                    <td>
                                        <span class="badge <?= $m['status'] == 'tersedia' ? 'bg-success bg-opacity-25 text-success border border-success' : 'bg-danger bg-opacity-25 text-danger border border-danger'; ?> px-2 py-1">
                                            <?= strtoupper($m['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center pe-3">
                                        <button class="btn btn-sm btn-outline-warning border-secondary me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $m['id_menu']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form action="" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?');">
                                            <input type="hidden" name="action" value="hapus">
                                            <input type="hidden" name="id_menu" value="<?= $m['id_menu']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-secondary">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Menu -->
                                <div class="modal fade" id="modalEdit<?= $m['id_menu']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content bg-dark text-white border border-secondary rounded-4">
                                            <div class="modal-header border-bottom border-secondary">
                                                <h6 class="modal-title fw-bold">Edit Menu #<?= $m['id_menu']; ?></h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <input type="hidden" name="action" value="simpan">
                                                    <input type="hidden" name="id_menu" value="<?= $m['id_menu']; ?>">
                                                    <input type="hidden" name="gambar_lama" value="<?= $m['gambar']; ?>">

                                                    <div class="mb-3">
                                                        <label class="form-label small text-white-50">Nama Menu Kopi</label>
                                                        <input type="text" name="nama_menu" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" value="<?= htmlspecialchars($m['nama_menu']); ?>" required>
                                                    </div>
                                                    <div class="row g-2 mb-3">
                                                        <div class="col-6">
                                                            <label class="form-label small text-white-50">Kategori</label>
                                                            <select name="id_kategori" class="form-select bg-secondary bg-opacity-25 text-white border-secondary">
                                                                <?php foreach ($kategori_opt as $k): ?>
                                                                    <option value="<?= $k['id_kategori']; ?>" <?= $m['id_kategori'] == $k['id_kategori'] ? 'selected' : ''; ?>><?= $k['nama_kategori']; ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label small text-white-50">Harga (Rp)</label>
                                                            <input type="number" name="harga" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" value="<?= $m['harga']; ?>" required>
                                                        </div>
                                                    </div>

                                                    <!-- Custom Radio Buttons Status Stok (Bukan Dropdown) -->
                                                    <div class="mb-3">
                                                        <label class="form-label small text-white-50 d-block">Status Ketersediaan Stok:</label>
                                                        <div class="row g-2">
                                                            <div class="col-6">
                                                                <input type="radio" class="btn-check btn-check-ready" name="status" id="st_ready_edit_<?= $m['id_menu']; ?>" value="tersedia" <?= strtolower($m['status']) === 'tersedia' ? 'checked' : ''; ?>>
                                                                <label class="btn btn-status-pill btn-status-ready w-100 text-center" for="st_ready_edit_<?= $m['id_menu']; ?>">
                                                                    <i class="fas fa-check-circle me-1"></i> Tersedia
                                                                </label>
                                                            </div>
                                                            <div class="col-6">
                                                                <input type="radio" class="btn-check btn-check-empty" name="status" id="st_empty_edit_<?= $m['id_menu']; ?>" value="habis" <?= strtolower($m['status']) === 'habis' ? 'checked' : ''; ?>>
                                                                <label class="btn btn-status-pill btn-status-empty w-100 text-center" for="st_empty_edit_<?= $m['id_menu']; ?>">
                                                                    <i class="fas fa-ban me-1"></i> Stok Habis
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label small text-white-50">Deskripsi Menu</label>
                                                        <textarea name="deskripsi" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" rows="2"><?= htmlspecialchars($m['deskripsi']); ?></textarea>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label small text-white-50">Ganti Foto Menu (Opsional)</label>
                                                        <input type="file" name="gambar" class="form-control bg-secondary bg-opacity-25 text-white border-secondary">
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

    <!-- Modal Tambah Menu Baru -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border border-secondary rounded-4">
                <div class="modal-header border-bottom border-secondary">
                    <h6 class="modal-title fw-bold">Tambah Menu Kopi Baru</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="simpan">
                        <div class="mb-3">
                            <label class="form-label small text-white-50">Nama Menu Kopi</label>
                            <input type="text" name="nama_menu" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" placeholder="Contoh: Ice Caramel Macchiato" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small text-white-50">Kategori</label>
                                <select name="id_kategori" class="form-select bg-secondary bg-opacity-25 text-white border-secondary" required>
                                    <?php foreach ($kategori_opt as $k): ?>
                                        <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-white-50">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" placeholder="25000" required>
                            </div>
                        </div>

                        <!-- Custom Radio Buttons Status Stok Modal Tambah -->
                        <div class="mb-3">
                            <label class="form-label small text-white-50 d-block">Status Ketersediaan Stok:</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="radio" class="btn-check btn-check-ready" name="status" id="st_ready_add" value="tersedia" checked>
                                    <label class="btn btn-status-pill btn-status-ready w-100 text-center" for="st_ready_add">
                                        <i class="fas fa-check-circle me-1"></i> Tersedia
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check btn-check-empty" name="status" id="st_empty_add" value="habis">
                                    <label class="btn btn-status-pill btn-status-empty w-100 text-center" for="st_empty_add">
                                        <i class="fas fa-ban me-1"></i> Stok Habis
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-white-50">Deskripsi Ringkas</label>
                            <textarea name="deskripsi" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" rows="2" placeholder="Komposisi espresso, susu segar, dan karamel..."></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small text-white-50">Foto Produk</label>
                            <input type="file" name="gambar" class="form-control bg-secondary bg-opacity-25 text-white border-secondary">
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="submit" class="btn btn-gold px-4 fw-bold">Tambah Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>