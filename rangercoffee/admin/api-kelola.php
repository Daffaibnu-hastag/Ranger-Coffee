<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

/** @var mysqli $conn */
global $conn;

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// --- KELOLA KATEGORI ---
if ($action === 'tambah_kategori') {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_kategori'] ?? ''));
    $icon = mysqli_real_escape_string($conn, trim($_POST['icon'] ?? 'fa-coffee'));

    if (empty($nama)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama kategori wajib diisi!']);
        exit;
    }

    if (mysqli_query($conn, "INSERT INTO kategori (nama_kategori, icon) VALUES ('$nama', '$icon')")) {
        echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menambah kategori!']);
    }
    exit;
}

if ($action === 'edit_kategori') {
    $id   = (int)($_POST['id_kategori'] ?? 0);
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_kategori'] ?? ''));
    $icon = mysqli_real_escape_string($conn, trim($_POST['icon'] ?? 'fa-coffee'));

    if ($id <= 0 || empty($nama)) {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak valid!']);
        exit;
    }

    if (mysqli_query($conn, "UPDATE kategori SET nama_kategori = '$nama', icon = '$icon' WHERE id_kategori = $id")) {
        echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil diperbarui!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui kategori!']);
    }
    exit;
}

if ($action === 'hapus_kategori') {
    $id = (int)($_POST['id_kategori'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID Kategori tidak valid!']);
        exit;
    }

    // Bersihkan menu terkait
    $menu_list = query("SELECT id_menu, gambar FROM menu WHERE id_kategori = $id");
    foreach ($menu_list as $m) {
        $id_m = $m['id_menu'];
        $gambar = $m['gambar'];
        if (!empty($gambar) && $gambar !== 'kopi.png' && file_exists(__DIR__ . '/../uploads/menu/' . $gambar)) {
            @unlink(__DIR__ . '/../uploads/menu/' . $gambar);
        }
        mysqli_query($conn, "DELETE FROM pesanan_detail WHERE id_menu = $id_m");
        mysqli_query($conn, "DELETE FROM menu WHERE id_menu = $id_m");
    }

    if (mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id")) {
        echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus kategori!']);
    }
    exit;
}

// --- KELOLA MENU ---
if ($action === 'tambah_menu' || $action === 'edit_menu') {
    $id_menu     = (int)($_POST['id_menu'] ?? 0);
    $id_kategori = (int)($_POST['id_kategori'] ?? 0);
    $nama_menu   = mysqli_real_escape_string($conn, trim($_POST['nama_menu'] ?? ''));
    $deskripsi   = mysqli_real_escape_string($conn, trim($_POST['deskripsi'] ?? ''));
    $harga       = (int)($_POST['harga'] ?? 0);
    $status      = mysqli_real_escape_string($conn, trim($_POST['status'] ?? 'Tersedia'));

    if (empty($nama_menu) || $harga <= 0 || $id_kategori <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Nama, Kategori, dan Harga wajib diisi!']);
        exit;
    }

    // Process Upload Gambar
    $gambar_nama = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $gambar_nama = 'MENU_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $target = __DIR__ . '/../uploads/menu/' . $gambar_nama;
            if (!is_dir(__DIR__ . '/../uploads/menu')) {
                mkdir(__DIR__ . '/../uploads/menu', 0777, true);
            }
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        }
    }

    if ($action === 'tambah_menu') {
        $img_final = !empty($gambar_nama) ? $gambar_nama : 'kopi.png';
        $q = "INSERT INTO menu (id_kategori, nama_menu, deskripsi, harga, gambar, status) 
              VALUES ($id_kategori, '$nama_menu', '$deskripsi', $harga, '$img_final', '$status')";
        if (mysqli_query($conn, $q)) {
            echo json_encode(['status' => 'success', 'message' => 'Menu baru berhasil ditambahkan!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan menu baru!']);
        }
    } else {
        // Edit Menu
        $img_sql = !empty($gambar_nama) ? ", gambar = '$gambar_nama'" : "";
        $q = "UPDATE menu SET id_kategori = $id_kategori, nama_menu = '$nama_menu', deskripsi = '$deskripsi', harga = $harga, status = '$status' $img_sql WHERE id_menu = $id_menu";
        if (mysqli_query($conn, $q)) {
            echo json_encode(['status' => 'success', 'message' => 'Data menu berhasil diperbarui!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui menu!']);
        }
    }
    exit;
}

if ($action === 'hapus_menu') {
    $id = (int)($_POST['id_menu'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID Menu tidak valid!']);
        exit;
    }

    $m = query("SELECT gambar FROM menu WHERE id_menu = $id");
    if (!empty($m)) {
        $gambar = $m[0]['gambar'];
        if (!empty($gambar) && $gambar !== 'kopi.png' && file_exists(__DIR__ . '/../uploads/menu/' . $gambar)) {
            @unlink(__DIR__ . '/../uploads/menu/' . $gambar);
        }
    }

    mysqli_query($conn, "DELETE FROM pesanan_detail WHERE id_menu = $id");
    if (mysqli_query($conn, "DELETE FROM menu WHERE id_menu = $id")) {
        echo json_encode(['status' => 'success', 'message' => 'Menu berhasil dihapus!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus menu!']);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenali']);
exit;