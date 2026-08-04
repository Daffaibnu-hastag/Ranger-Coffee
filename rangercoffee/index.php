<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$kategori = query("SELECT * FROM kategori");
$kat_selected = isset($_GET['kat']) ? (int)$_GET['kat'] : null;

if ($kat_selected) {
    $menu = query("SELECT * FROM menu WHERE id_kategori = '$kat_selected'");
} else {
    $menu = query("SELECT * FROM menu");
}
?>

<style>
    :root {
        --bg-black: #000000;
        --bg-card: #141414;
        --accent-gold: #c49a6c;
        --accent-orange: #d96b27;
        --border-color: rgba(255, 255, 255, 0.08);
    }

    body {
        background-color: var(--bg-black);
        color: #ffffff;
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    /* Hero Section Refined */
    .hero-section-box {
        position: relative;
        background: radial-gradient(circle at 80% 20%, rgba(196, 154, 108, 0.08) 0%, transparent 60%);
        border-radius: 28px;
        padding: 30px 20px;
    }

    .hero-title {
        font-weight: 800;
        line-height: 1.25;
        font-size: 1.85rem;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #ffffff 60%, var(--accent-gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 0.92rem;
        color: #b0b0b0;
        line-height: 1.6;
    }

    @media (min-width: 768px) {
        .hero-section-box { padding: 50px 40px; }
        .hero-title { font-size: 3rem; }
        .hero-subtitle { font-size: 1.05rem; }
    }

    .hero-img-glow {
        filter: drop-shadow(0 15px 35px rgba(196, 154, 108, 0.25));
        transition: transform 0.4s ease;
    }
    .hero-img-glow:hover {
        transform: scale(1.03) rotate(1deg);
    }

    /* Kategori Filter Horizontal Scrollable Refined */
    .category-wrapper {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        white-space: nowrap;
        padding: 10px 14px;
        border-radius: 50px;
        background: rgba(20, 20, 20, 0.8);
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }
    .category-wrapper::-webkit-scrollbar { display: none; }
    
    .category-wrapper .btn {
        color: #b0b0b0;
        background: transparent;
        border: 1px solid transparent;
        font-weight: 600;
        border-radius: 30px;
        padding: 8px 18px;
        transition: all 0.25s ease;
        font-size: 0.85rem;
        white-space: nowrap;
    }
    @media (min-width: 768px) {
        .category-wrapper .btn { font-size: 0.9rem; padding: 10px 22px; }
    }
    
    .category-wrapper .btn.active, 
    .category-wrapper .btn:hover {
        background: linear-gradient(135deg, var(--accent-gold), #a87d52) !important;
        color: #000000 !important;
        border-color: var(--accent-gold) !important;
        box-shadow: 0 4px 15px rgba(196, 154, 108, 0.3);
        font-weight: 700;
    }

    /* Card Menu Premium */
    .card-menu {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 22px;
        transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .card-menu:hover:not(.menu-disabled) {
        transform: translateY(-8px);
        border-color: rgba(196, 154, 108, 0.5);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.7), 0 0 20px rgba(196, 154, 108, 0.15);
    }

    .card-menu.menu-disabled {
        opacity: 0.55;
        filter: grayscale(0.85);
    }

    .badge-habis {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(217, 30, 30, 0.9);
        backdrop-filter: blur(6px);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 800;
        padding: 8px 16px;
        border-radius: 30px;
        letter-spacing: 0.8px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.7);
        z-index: 3;
        white-space: nowrap;
        text-transform: uppercase;
    }

    .img-wrapper {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background-color: #0a0a0a;
        height: 160px;
        width: 100%;
    }

    @media (min-width: 768px) {
        .img-wrapper { height: 210px; }
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.5s ease;
    }

    .card-menu:hover:not(.menu-disabled) .img-wrapper img { transform: scale(1.08); }

    .btn-favorite {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-radius: 50%;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        cursor: pointer;
        transition: all 0.25s ease;
        z-index: 2;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-favorite:hover { 
        background: var(--accent-orange); 
        color: #fff; 
        transform: scale(1.1);
        border-color: var(--accent-orange);
    }

    .menu-title { 
        font-size: 1rem; 
        font-weight: 700; 
        color: #ffffff; 
        letter-spacing: -0.2px; 
    }
    @media (min-width: 768px) { .menu-title { font-size: 1.12rem; } }

    .menu-desc {
        font-size: 0.8rem;
        color: #a0a0a0;
        line-height: 1.4;
        min-height: 38px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .price-tag { 
        font-size: 1rem; 
        font-weight: 800; 
        color: var(--accent-gold); 
    }
    @media (min-width: 768px) { .price-tag { font-size: 1.15rem; } }

    .btn-pesan-custom {
        background: linear-gradient(135deg, var(--accent-orange), #c25310);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 8px 16px;
        box-shadow: 0 4px 15px rgba(217, 107, 39, 0.3);
        transition: all 0.25s ease;
    }

    .btn-pesan-custom:hover:not(:disabled) {
        background: linear-gradient(135deg, #e87a36, #d96b27);
        color: #fff;
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 6px 20px rgba(217, 107, 39, 0.4);
    }

    .btn-pesan-disabled {
        background: #262626 !important;
        color: #666666 !important;
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
    }

    /* Modal Styling Fixes */
    .btn-outline-custom {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #a0a0a0;
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    .btn-check:checked + .btn-outline-custom {
        background: rgba(196, 154, 108, 0.2) !important;
        border-color: var(--accent-gold) !important;
        color: var(--accent-gold) !important;
        box-shadow: 0 0 12px rgba(196, 154, 108, 0.25);
    }

    .btn-qty-counter {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .btn-qty-counter:hover { 
        background: var(--accent-gold); 
        color: #000; 
        border-color: var(--accent-gold);
    }

    .btn-gold-modal {
        background: linear-gradient(135deg, var(--accent-gold), #a87d52);
        color: #000;
        border: none;
        transition: all 0.25s ease;
    }
    .btn-gold-modal:hover {
        background: linear-gradient(135deg, #d4a778, #b88b5d);
        transform: translateY(-1px);
    }

    /* Floating Cart Button Modern */
    .floating-cart {
        position: fixed;
        bottom: 25px;
        right: 25px;
        background: linear-gradient(135deg, var(--accent-gold), #a87d52);
        color: #000000;
        font-weight: 800;
        padding: 12px 24px;
        border-radius: 50px;
        box-shadow: 0 10px 30px rgba(196, 154, 108, 0.4);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 999;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .floating-cart:hover {
        transform: translateY(-4px) scale(1.05);
        color: #000000;
        box-shadow: 0 15px 35px rgba(196, 154, 108, 0.5);
    }
    .cart-badge {
        background: #000000;
        color: var(--accent-gold);
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 800;
    }
</style>

<div class="container my-3 my-md-4 px-3">
    
    <!-- Hero Section -->
    <div class=" my-3 my-md-4">
        <div class="row align-items-center">
            <div class="col-md-7 text-center text-md-start mb-4 mb-md-0">
                <span class="badge px-3 py-2 rounded-pill mb-3" style="background: rgba(196, 154, 108, 0.15); color: var(--accent-gold); border: 1px solid rgba(196, 154, 108, 0.3); font-size: 0.78rem; font-weight: 600;">
                    <i class="fas fa-certificate me-1"></i> Biji Kopi Pilihan & Fresh Brew
                </span>
                <h1 class="hero-title">Selamat Datang!<br>Kami menyajikan kopi terbaik di Bekasi dan Sekitarnya!</h1>
                <p class="hero-subtitle my-3">Nikmati aroma khas biji kopi pilihan dengan seduhan terbaik untuk menemani harimu.</p>
                <a href="#menu" class="btn btn-gold px-4 py-2.5 mt-2" style="background: linear-gradient(135deg, var(--accent-gold), #a87d52); color: #000; font-weight: 700; border-radius: 12px; box-shadow: 0 6px 20px rgba(196, 154, 108, 0.3);">
                    <i class="fas fa-coffee me-2"></i>Pesan Sekarang
                </a>
            </div>
            
            <!-- Logo sebagai Pintu Rahasia Login Admin (Klik Gambar Logo) -->
            <div class="col-md-5 text-center">
                <a href="admin/index.php" style="text-decoration: none; display: inline-block;">
                    <img src="assets/img/logo.png" alt="Ranger Coffee Logo" class="img-fluid " style="max-height: 250px;" onerror="this.src='uploads/menu/logo.jpeg'">
                </a>
            </div>
        </div>
    </div>

    <!-- Banner Tracker Status Pesanan Pelanggan -->
    <div id="customerStatusWidget" class="d-none mb-4">
        <div class="card border-0 rounded-4 p-3 shadow-lg" style="background: linear-gradient(135deg, #1e1e1e, #141414); border: 1px solid rgba(196, 154, 108, 0.4) !important;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div id="statusIconBox" class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(196,154,108,0.15);">
                        <i id="statusIcon" class="fas fa-spinner fa-spin text-warning fs-5"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-white-50 small">Pesanan Aktif Kamu:</span>
                            <strong id="widgetKode" class="text-warning small">RNG-xxx</strong>
                        </div>
                        <h6 id="widgetStatusText" class="fw-bold text-white mb-0">Mengecek status pesanan...</h6>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 ms-auto ms-md-0">
                    <a id="btnDetailPesanan" href="#" class="btn btn-sm btn-outline-warning rounded-3 px-3">
                        <i class="fas fa-receipt me-1"></i> Rincian Nota
                    </a>
                    <button type="button" class="btn btn-sm btn-link text-white-50 p-0 ms-2" id="btnCloseWidget" title="Sembunyikan Tracker">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Filter -->
    <div class="text-center my-4 my-md-5" id="menu">
        <div class="d-inline-flex justify-content-start justify-content-md-center w-100">
            <div class="category-wrapper align-items-center">
                <a href="index.php#menu" class="btn btn-sm px-3 <?= !$kat_selected ? 'active' : '' ?>">
                    <i class="fas fa-list me-1"></i> Semua
                </a>
                <?php foreach ($kategori as $k): ?>
                    <a href="index.php?kat=<?= $k['id_kategori']; ?>#menu" class="btn btn-sm px-3 <?= $kat_selected == $k['id_kategori'] ? 'active' : '' ?>">
                        <i class="fas <?= !empty($k['icon']) ? $k['icon'] : 'fa-coffee'; ?> me-1"></i> <?= $k['nama_kategori']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Menu Spesial Header -->
    <div class="d-flex align-items-center justify-content-center gap-3 mb-4">
        <div style="height: 1px; width: 50px; background: linear-gradient(to right, transparent, var(--accent-gold));"></div>
        <h3 class="fw-bold m-0" style="color: var(--accent-gold); letter-spacing: 1.5px; font-size: 1.4rem;">MENU SPESIAL</h3>
        <div style="height: 1px; width: 50px; background: linear-gradient(to left, transparent, var(--accent-gold));"></div>
    </div>

    <!-- Grid Menu Item Container -->
    <div class="row g-3 g-md-4" id="menuGridContainer">
        <?php if (empty($menu)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">Belum ada menu yang tersedia.</p>
            </div>
        <?php else: ?>
            <?php foreach ($menu as $m):
                $gambar_menu = !empty($m['gambar']) ? $m['gambar'] : 'kopi.png';
                $is_habis    = (strtolower($m['status'] ?? '') === 'habis');
            ?>
                <div class="col-6 col-md-4 col-lg-3 menu-item-col" data-id="<?= $m['id_menu']; ?>">
                    <div class="card card-menu p-2 p-md-3 <?= $is_habis ? 'menu-disabled' : ''; ?>" id="cardMenu_<?= $m['id_menu']; ?>">
                        
                        <!-- Wrapper Gambar Menu -->
                        <div class="img-wrapper mb-2 mb-md-3">
                            <div class="badge-habis-box" id="badgeHabis_<?= $m['id_menu']; ?>" style="<?= $is_habis ? '' : 'display: none;'; ?>">
                                <span class="badge-habis"><i class="fas fa-ban me-1"></i> Stok Habis</span>
                            </div>

                            <div class="btn-favorite" id="btnFav_<?= $m['id_menu']; ?>" style="<?= $is_habis ? 'display: none;' : ''; ?>">
                                <i class="far fa-heart fs-6"></i>
                            </div>

                            <img src="uploads/menu/<?= $gambar_menu; ?>" class="img-fluid" alt="<?= htmlspecialchars($m['nama_menu']); ?>" onerror="this.src='uploads/menu/kopi.png'">
                        </div>

                        <!-- Informasi Menu -->
                        <div class="d-flex flex-column flex-grow-1">
                            <h5 class="menu-title mb-1 text-truncate"><?= htmlspecialchars($m['nama_menu']); ?></h5>
                            <p class="menu-desc mb-2 mb-md-3"><?= htmlspecialchars($m['deskripsi']); ?></p>

                            <!-- Bottom Bar (Harga + Tombol Pesan) -->
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 pt-md-3 border-top border-secondary border-opacity-25">
                                <span class="price-tag" id="priceTag_<?= $m['id_menu']; ?>" style="<?= $is_habis ? 'color: #666 !important;' : ''; ?>">
                                    <?= rupiah($m['harga']); ?>
                                </span>

                                <div id="btnActionBox_<?= $m['id_menu']; ?>">
                                    <?php if ($is_habis): ?>
                                        <button type="button" class="btn btn-pesan-custom btn-pesan-disabled" disabled>Habis</button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-pesan-custom" data-bs-toggle="modal" data-bs-target="#modalPesan<?= $m['id_menu']; ?>">Pesan</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Tambah ke Keranjang -->
                <div class="modal fade" id="modalPesan<?= $m['id_menu']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-sm modal-md-md">
                        <div class="modal-content border-0 rounded-4 overflow-hidden" style="background-color: #141414; border: 1px solid rgba(255, 255, 255, 0.1) !important;">
                            
                            <div class="modal-header border-bottom border-secondary border-opacity-25 pb-2 pt-3 px-3">
                                <h6 class="modal-title fw-bold text-white small"><i class="fas fa-sliders-h text-warning me-2"></i>Detail Pesanan</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <form action="keranjang.php" method="POST">
                                <div class="modal-body p-3">
                                    <input type="hidden" name="id_menu" value="<?= $m['id_menu']; ?>">
                                    <input type="hidden" name="action" value="tambah">

                                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 mb-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                                        <img src="uploads/menu/<?= $gambar_menu; ?>" class="rounded-3" style="width: 65px; height: 65px; object-fit: cover; border: 1px solid rgba(196, 154, 108, 0.3);" onerror="this.src='uploads/menu/kopi.png'">
                                        <div>
                                            <h6 class="fw-bold text-white mb-1"><?= htmlspecialchars($m['nama_menu']); ?></h6>
                                            <span class="fw-bold fs-6" style="color: var(--accent-gold);"><?= rupiah($m['harga']); ?></span>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-white-50 small mb-2 d-block">Pilih Level Gula / Sweetness:</label>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="level_gula" id="sugar1_<?= $m['id_menu']; ?>" value="Normal Sugar" checked>
                                                <label class="btn btn-outline-custom w-100 py-2 text-center" for="sugar1_<?= $m['id_menu']; ?>">
                                                    <span class="d-block fw-bold" style="font-size: 0.78rem;">Normal</span>
                                                    <small class="text-white-50" style="font-size: 0.65rem;">100%</small>
                                                </label>
                                            </div>
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="level_gula" id="sugar2_<?= $m['id_menu']; ?>" value="Less Sugar">
                                                <label class="btn btn-outline-custom w-100 py-2 text-center" for="sugar2_<?= $m['id_menu']; ?>">
                                                    <span class="d-block fw-bold" style="font-size: 0.78rem;">Less</span>
                                                    <small class="text-white-50" style="font-size: 0.65rem;">50%</small>
                                                </label>
                                            </div>
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="level_gula" id="sugar3_<?= $m['id_menu']; ?>" value="No Sugar">
                                                <label class="btn btn-outline-custom w-100 py-2 text-center" for="sugar3_<?= $m['id_menu']; ?>">
                                                    <span class="d-block fw-bold" style="font-size: 0.78rem;">No Sugar</span>
                                                    <small class="text-white-50" style="font-size: 0.65rem;">0%</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label fw-semibold text-white-50 small mb-2 d-block">Jumlah Pesanan:</label>
                                        <div class="d-flex align-items-center justify-content-center gap-3 p-2 rounded-3" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
                                            <button type="button" class="btn btn-qty-counter btn-minus" data-target="qty_<?= $m['id_menu']; ?>">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" name="jumlah" id="qty_<?= $m['id_menu']; ?>" class="form-control text-center bg-transparent border-0 text-white fw-bold fs-5 p-0" value="1" min="1" readonly style="width: 50px;">
                                            <button type="button" class="btn btn-qty-counter btn-plus" data-target="qty_<?= $m['id_menu']; ?>">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer border-top border-secondary border-opacity-25 p-3">
                                    <button type="submit" class="btn btn-gold-modal w-100 py-2 fw-bold rounded-3">
                                        <i class="fas fa-shopping-basket me-2"></i>Tambah Ke Keranjang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Floating Cart Button -->
<?php $total_cart_item = total_item_keranjang(); ?>
<a href="keranjang.php" class="floating-cart" id="floatingCartBtn" style="<?= $total_cart_item == 0 ? 'display: none;' : ''; ?>">
    <i class="fas fa-shopping-cart fs-5"></i>
    <span>Keranjang</span>
    <span class="cart-badge" id="cartBadgeCount"><?= $total_cart_item; ?></span>
</a>

<!-- Toast Notification -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1060;">
    <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMessage">
                <i class="fas fa-check-circle me-2"></i> Menu berhasil ditambahkan!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<!-- Script Realtime Sync, Tracker, Counter & Shortcut Login Admin -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const katSelected = <?= json_encode($kat_selected); ?>;

        // Shortcut Keyboard Rahasia: Tekan Shift + L untuk login Admin
        document.addEventListener('keydown', function(e) {
            if (e.shiftKey && (e.key === 'L' || e.key === 'l')) {
                window.location.href = 'admin/index.php'; // Sesuaikan file login kamu (misal: 'login.php' atau 'admin/login.php')
            }
        });

        // 1. Script Auto-Polling Refresh Menu Realtime
        function checkMenuRealtime() {
            let url = 'api-get-menu.php';
            if (katSelected) url += '?kat=' + katSelected;

            fetch(url)
                .then(res => res.json())
                .then(res => {
                    if (res.status === 'success' && res.data) {
                        const gridContainer = document.getElementById('menuGridContainer');
                        if (!gridContainer) return;

                        const serverMenuIds = res.data.map(m => m.id_menu);

                        document.querySelectorAll('.menu-item-col').forEach(col => {
                            const colId = parseInt(col.getAttribute('data-id'));
                            if (!serverMenuIds.includes(colId)) {
                                const modalEl = document.getElementById('modalPesan' + colId);
                                if (modalEl) modalEl.remove();
                                col.remove();
                            }
                        });

                        if (res.data.length === 0) {
                            gridContainer.innerHTML = `<div class="col-12 text-center py-5"><p class="text-muted fs-5">Belum ada menu yang tersedia.</p></div>`;
                            return;
                        }

                        const emptyMsg = gridContainer.querySelector('.col-12.text-center');
                        if (emptyMsg) emptyMsg.remove();

                        res.data.forEach(item => {
                            let cardCol = document.querySelector(`.menu-item-col[data-id="${item.id_menu}"]`);

                            if (!cardCol) {
                                const newCol = document.createElement('div');
                                newCol.className = 'col-6 col-md-4 col-lg-3 menu-item-col';
                                newCol.setAttribute('data-id', item.id_menu);

                                newCol.innerHTML = `
                                    <div class="card card-menu p-2 p-md-3 ${item.is_habis ? 'menu-disabled' : ''}" id="cardMenu_${item.id_menu}">
                                        <div class="img-wrapper mb-2 mb-md-3">
                                            <div class="badge-habis-box" id="badgeHabis_${item.id_menu}" style="${item.is_habis ? '' : 'display: none;'}">
                                                <span class="badge-habis"><i class="fas fa-ban me-1"></i> Stok Habis</span>
                                            </div>
                                            <div class="btn-favorite" id="btnFav_${item.id_menu}" style="${item.is_habis ? 'display: none;' : ''}">
                                                <i class="far fa-heart fs-6"></i>
                                            </div>
                                            <img src="uploads/menu/${item.gambar}" class="img-fluid" alt="${item.nama_menu}" onerror="this.src='uploads/menu/kopi.png'">
                                        </div>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <h5 class="menu-title mb-1 text-truncate">${item.nama_menu}</h5>
                                            <p class="menu-desc mb-2 mb-md-3">${item.deskripsi}</p>
                                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 pt-md-3 border-top border-secondary border-opacity-25">
                                                <span class="price-tag" id="priceTag_${item.id_menu}" style="${item.is_habis ? 'color: #666 !important;' : ''}">
                                                    ${item.harga_rp}
                                                </span>
                                                <div id="btnActionBox_${item.id_menu}">
                                                    ${item.is_habis ? 
                                                        `<button type="button" class="btn btn-pesan-custom btn-pesan-disabled" disabled>Habis</button>` : 
                                                        `<button type="button" class="btn btn-pesan-custom" data-bs-toggle="modal" data-bs-target="#modalPesan${item.id_menu}">Pesan</button>`
                                                    }
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;

                                gridContainer.appendChild(newCol);

                                const modalWrapper = document.createElement('div');
                                modalWrapper.innerHTML = `
                                    <div class="modal fade" id="modalPesan${item.id_menu}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm modal-md-md">
                                            <div class="modal-content border-0 rounded-4 overflow-hidden" style="background-color: #141414; border: 1px solid rgba(255, 255, 255, 0.1) !important;">
                                                <div class="modal-header border-bottom border-secondary border-opacity-25 pb-2 pt-3 px-3">
                                                    <h6 class="modal-title fw-bold text-white small"><i class="fas fa-sliders-h text-warning me-2"></i>Detail Pesanan</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="keranjang.php" method="POST">
                                                    <div class="modal-body p-3">
                                                        <input type="hidden" name="id_menu" value="${item.id_menu}">
                                                        <input type="hidden" name="action" value="tambah">
                                                        <div class="d-flex align-items-center gap-3 p-2 rounded-3 mb-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                                                            <img src="uploads/menu/${item.gambar}" class="rounded-3" style="width: 65px; height: 65px; object-fit: cover;" onerror="this.src='uploads/menu/kopi.png'">
                                                            <div>
                                                                <h6 class="fw-bold text-white mb-1">${item.nama_menu}</h6>
                                                                <span class="fw-bold fs-6" style="color: var(--accent-gold);">${item.harga_rp}</span>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold text-white-50 small mb-2 d-block">Pilih Level Gula / Sweetness:</label>
                                                            <div class="row g-2">
                                                                <div class="col-4">
                                                                    <input type="radio" class="btn-check" name="level_gula" id="sugar1_${item.id_menu}" value="Normal Sugar" checked>
                                                                    <label class="btn btn-outline-custom w-100 py-2 text-center" for="sugar1_${item.id_menu}">
                                                                        <span class="d-block fw-bold" style="font-size: 0.78rem;">Normal</span>
                                                                        <small class="text-white-50" style="font-size: 0.65rem;">100%</small>
                                                                    </label>
                                                                </div>
                                                                <div class="col-4">
                                                                    <input type="radio" class="btn-check" name="level_gula" id="sugar2_${item.id_menu}" value="Less Sugar">
                                                                    <label class="btn btn-outline-custom w-100 py-2 text-center" for="sugar2_${item.id_menu}">
                                                                        <span class="d-block fw-bold" style="font-size: 0.78rem;">Less</span>
                                                                        <small class="text-white-50" style="font-size: 0.65rem;">50%</small>
                                                                    </label>
                                                                </div>
                                                                <div class="col-4">
                                                                    <input type="radio" class="btn-check" name="level_gula" id="sugar3_${item.id_menu}" value="No Sugar">
                                                                    <label class="btn btn-outline-custom w-100 py-2 text-center" for="sugar3_${item.id_menu}">
                                                                        <span class="d-block fw-bold" style="font-size: 0.78rem;">No Sugar</span>
                                                                        <small class="text-white-50" style="font-size: 0.65rem;">0%</small>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="form-label fw-semibold text-white-50 small mb-2 d-block">Jumlah Pesanan:</label>
                                                            <div class="d-flex align-items-center justify-content-center gap-3 p-2 rounded-3" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
                                                                <button type="button" class="btn btn-qty-counter btn-minus" data-target="qty_${item.id_menu}"><i class="fas fa-minus"></i></button>
                                                                <input type="number" name="jumlah" id="qty_${item.id_menu}" class="form-control text-center bg-transparent border-0 text-white fw-bold fs-5 p-0" value="1" min="1" readonly style="width: 50px;">
                                                                <button type="button" class="btn btn-qty-counter btn-plus" data-target="qty_${item.id_menu}"><i class="fas fa-plus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top border-secondary border-opacity-25 p-3">
                                                        <button type="submit" class="btn btn-gold-modal w-100 py-2 fw-bold rounded-3">
                                                            <i class="fas fa-shopping-basket me-2"></i>Tambah Ke Keranjang
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                `;
                                gridContainer.appendChild(modalWrapper.firstElementChild);
                            } else {
                                const card = document.getElementById('cardMenu_' + item.id_menu);
                                const badgeHabis = document.getElementById('badgeHabis_' + item.id_menu);
                                const btnFav = document.getElementById('btnFav_' + item.id_menu);
                                const priceTag = document.getElementById('priceTag_' + item.id_menu);
                                const btnActionBox = document.getElementById('btnActionBox_' + item.id_menu);

                                if (card && btnActionBox) {
                                    if (item.is_habis) {
                                        card.classList.add('menu-disabled');
                                        if(badgeHabis) badgeHabis.style.display = 'block';
                                        if(btnFav) btnFav.style.display = 'none';
                                        if(priceTag) priceTag.style.color = '#666';

                                        btnActionBox.innerHTML = `<button type="button" class="btn btn-pesan-custom btn-pesan-disabled" disabled>Habis</button>`;
                                    } else {
                                        card.classList.remove('menu-disabled');
                                        if(badgeHabis) badgeHabis.style.display = 'none';
                                        if(btnFav) btnFav.style.display = 'flex';
                                        if(priceTag) priceTag.style.color = 'var(--accent-gold)';

                                        btnActionBox.innerHTML = `<button type="button" class="btn btn-pesan-custom" data-bs-toggle="modal" data-bs-target="#modalPesan${item.id_menu}">Pesan</button>`;
                                    }
                                }
                            }
                        });
                    }
                })
                .catch(err => console.error('Error Polling Menu:', err));
        }

        setInterval(checkMenuRealtime, 3000);

        // 2. Script Tracker Status Pesanan Pelanggan
        const activeOrder = localStorage.getItem('ranger_active_order');
        const widget = document.getElementById('customerStatusWidget');
        const widgetKode = document.getElementById('widgetKode');
        const widgetStatusText = document.getElementById('widgetStatusText');
        const statusIcon = document.getElementById('statusIcon');
        const btnDetail = document.getElementById('btnDetailPesanan');
        const btnClose = document.getElementById('btnCloseWidget');

        if (activeOrder && widget) {
            widget.classList.remove('d-none');
            widgetKode.textContent = activeOrder;
            if(btnDetail) btnDetail.href = "sukses-pesanan.php?kode=" + activeOrder;

            function checkMyOrder() {
                fetch('api-cek-status-pesanan.php?kode=' + activeOrder)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const st = data.status_order;
                            
                            if (st === 'pending') {
                                widgetStatusText.textContent = "Menunggu Konfirmasi Pembayaran Admin";
                                statusIcon.className = "fas fa-clock text-warning fs-5";
                            } else if (st === 'diproses') {
                                widgetStatusText.textContent = "Kopi Sedang Diseduh Barista! ☕";
                                statusIcon.className = "fas fa-fire text-info fs-5";
                            } else if (st === 'selesai') {
                                widgetStatusText.textContent = "Pesanan Selesai! Silakan Diambil 😊";
                                statusIcon.className = "fas fa-check-circle text-success fs-5";
                            } else if (st === 'dibatalkan') {
                                widgetStatusText.textContent = "Pesanan Dibatalkan";
                                statusIcon.className = "fas fa-times-circle text-danger fs-5";
                            }
                        } else if (data.status === 'not_found') {
                            localStorage.removeItem('ranger_active_order');
                            widget.classList.add('d-none');
                        }
                    })
                    .catch(err => console.error('Error Status Tracker:', err));
            }

            checkMyOrder();
            setInterval(checkMyOrder, 5000);

            if(btnClose) {
                btnClose.addEventListener('click', function() {
                    widget.classList.add('d-none');
                });
            }
        }

        // 3. Plus Minus Quantity Counter Modal
        document.addEventListener('click', function(e) {
            if (e.target.closest('.btn-plus')) {
                const btn = e.target.closest('.btn-plus');
                const targetId = btn.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (input) input.value = parseInt(input.value) + 1;
            }
            if (e.target.closest('.btn-minus')) {
                const btn = e.target.closest('.btn-minus');
                const targetId = btn.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (input && parseInt(input.value) > 1) {
                    input.value = parseInt(input.value) - 1;
                }
            }
        });

        // 4. Script AJAX Submit Keranjang
        const toastEl = document.getElementById('cartToast');
        const toast = toastEl ? new bootstrap.Toast(toastEl, { delay: 2500 }) : null;
        const cartBadge = document.getElementById('cartBadgeCount');
        const floatingCart = document.getElementById('floatingCartBtn');

        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form && form.getAttribute('action') === 'keranjang.php') {
                e.preventDefault();
                const formData = new window['FormData'](form);

                fetch('keranjang.php', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network error saat submit keranjang');
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            if (cartBadge) cartBadge.textContent = data.total_item;
                            if (floatingCart) floatingCart.style.display = 'flex';

                            const modalElement = form.closest('.modal');
                            if (modalElement) {
                                const modalInstance = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
                                if (modalInstance) modalInstance.hide();
                            }

                            const toastMsg = document.getElementById('toastMessage');
                            if (toastMsg) {
                                toastMsg.innerHTML = `<i class="fas fa-check-circle me-2"></i> ${data.message}`;
                            }
                            if (toast) toast.show();
                        }
                    })
                    .catch(error => {
                        console.error('Error Add To Cart:', error);
                        form.submit();
                    });
            }
        });
    });
</script>