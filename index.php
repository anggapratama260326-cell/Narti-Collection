<?php 
session_start();

// PROTECTIONS - Diselaraskan dengan sistem login berbasis id_pelanggan
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil data filter dari URL
$keyword_cari    = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$urutkan_pilihan = isset($_GET['urutkan']) ? $_GET['urutkan'] : '';
$ukuran_terpilih = isset($_GET['ukuran']) ? mysqli_real_escape_string($koneksi, $_GET['ukuran']) : '';
// Ambil parameter produk yang sedang di-klik detailnya
$id_detail       = isset($_GET['id_detail']) ? (int)$_GET['id_detail'] : 0;

// ================= LOGIKA PRODUK LAINNYA =================
$query_base = "SELECT DISTINCT p.* FROM produk p";
$where_clauses = ["1=1"];

// Jika sedang melihat detail, produk utama tersebut jangan muncul lagi di daftar bawah
if ($id_detail > 0) {
    $where_clauses[] = "p.id_produk != $id_detail";
}

if (!empty($ukuran_terpilih)) {
    $query_base .= " INNER JOIN produk_stok s ON p.id_produk = s.id_produk";
    $where_clauses[] = "s.ukuran = '$ukuran_terpilih' AND s.stok > 0";
}

if (!empty($keyword_cari)) {
    $where_clauses[] = "p.nama_produk LIKE '%$keyword_cari%'";
}

$query_base .= " WHERE " . implode(" AND ", $where_clauses);

$order_by = " ORDER BY p.id_produk DESC";
if ($urutkan_pilihan == 'harga_terendah') {
    $order_by = " ORDER BY p.harga ASC";
} elseif ($urutkan_pilihan == 'harga_tertinggi') {
    $order_by = " ORDER BY p.harga DESC";
}

$query_final = $query_base . $order_by;
$query = mysqli_query($koneksi, $query_final);

if (!$query) {
    die("Gagal memuat data produk: " . mysqli_error($koneksi));
}

// ================= LOGIKA PRODUK UTAMA (YANG DI-KLIK) =================
$produk_detail = null;
if ($id_detail > 0) {
    $q_detail = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $id_detail");
    $produk_detail = mysqli_fetch_assoc($q_detail);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NARTI COLLECTION - Toko Fashion Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-dark: #1b2a4a;    
            --accent-color: #e8a7a1;    
            --bg-light: #f4f6f9;        
            --text-dark: #2d3748;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        #sidebar { min-width: 280px; max-width: 280px; background: #fff; color: var(--text-dark); min-height: 100vh; border-right: 1px solid #e2e8f0; padding: 30px 24px; position: fixed; display: flex; flex-direction: column; justify-content: space-between; }
        #content { width: calc(100% - 280px); padding: 40px; margin-left: 280px; min-height: 100vh; }
        .brand-logo { font-size: 22px; font-weight: 700; color: var(--primary-dark); letter-spacing: 1px; margin-bottom: 45px; display: flex; align-items: center; gap: 10px; }
        .brand-logo span { color: var(--accent-color); }
        .sidebar-menu { list-style: none; padding: 0; margin-bottom: auto; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 15px; padding: 14px 20px; color: #718096; text-decoration: none; font-weight: 500; border-radius: 12px; transition: all 0.3s ease; }
        .sidebar-menu a:hover, .sidebar-menu li.active a { background-color: var(--primary-dark); color: #fff !important; }
        .sidebar-menu li.active a i { color: var(--accent-color); }
        .btn-logout-sidebar { display: flex; align-items: center; gap: 15px; padding: 14px 20px; color: #e53e3e; text-decoration: none; font-weight: 600; border-radius: 12px; transition: all 0.3s ease; }
        .btn-logout-sidebar:hover { background-color: #fff5f5; color: #c53030; }
        .filter-card { background: #fff; border-radius: 20px; border: none; padding: 24px; }
        .filter-title { font-size: 16px; font-weight: 600; margin-bottom: 20px; color: var(--primary-dark); }
        
        /* Style Tambahan untuk Produk Besar di Atas */
        .main-product-card { background: #fff; border-radius: 24px; border: none; padding: 30px; }
        .main-product-img { width: 100%; height: 420px; object-fit: cover; border-radius: 16px; cursor: zoom-in; transition: opacity 0.2s; }
        .main-product-img:hover { opacity: 0.9; }
        
        .product-card { background: #fff; border-radius: 20px; border: none; overflow: hidden; transition: all 0.3s ease; cursor: pointer; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 30px rgba(27, 42, 74, 0.06) !important; }
        
        .img-container { position: relative; background-color: #f7fafc; overflow: hidden; }
        .carousel-item img { width: 100%; height: 340px; object-fit: cover; }
        .badge-sale { position: absolute; top: 15px; right: 15px; background-color: var(--accent-color); color: var(--primary-dark); font-weight: 700; padding: 6px 14px; border-radius: 30px; font-size: 12px; z-index: 10; }
        .product-info { padding: 20px; }
        .product-name { font-size: 16px; font-weight: 600; color: var(--primary-dark); margin-bottom: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-price { font-size: 18px; font-weight: 700; color: var(--primary-dark); margin-bottom: 0; }
        .welcome-text h1 { font-weight: 700; color: var(--primary-dark); font-size: 28px; }
    </style>
</head>
<body>

    <div class="wrapper">
        <nav id="sidebar">
            <div>
                <div class="brand-logo">
                    <i class="bi bi-bag-heart-fill"></i> NARTI<span>.COLL</span>
                </div>
                <ul class="sidebar-menu">
                    <li class="active"><a href="index.php"><i class="bi bi-grid-1x2-fill"></i> Beranda</a></li>
                    <li><a href="pesanan.php"><i class="bi bi-bag-dash"></i> Pesanan</a></li>
                    <li><a href="pesan.php"><i class="bi bi-chat-left-text"></i> Pesan Masuk</a></li>
                    <li><a href="favorit.php"><i class="bi bi-heart"></i> Favorit</a></li>
                    <li><a href="ubah_profil.php"><i class="bi bi-person-gear"></i> Pengaturan Profil</a></li>
                    
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin_produk.php"><i class="bi bi-sliders"></i> Kelola Stok (Admin)</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <a href="logout.php" class="btn-logout-sidebar"><i class="bi bi-box-arrow-left"></i> Keluar Akun</a>
        </nav>

        <div id="content">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div class="welcome-text">
                    <h1>Selamat Datang Kembali, <?= htmlspecialchars($_SESSION['nama_pelanggan'] ?? 'Pelanggan'); ?>!</h1>
                    <p class="text-muted mb-0">Temukan tren pakaian mewah dan kasual minggu ini.</p>
                </div>
                <div class="d-flex align-items-center gap-4">
                    <a href="keranjang.php" class="position-relative text-dark fs-4">
                        <i class="bi bi-cart3"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                            <?= isset($_SESSION['keranjang']) ? array_sum($_SESSION['keranjang']) : 0; ?>
                        </span>
                    </a>
                    <div class="bg-white p-2 rounded-circle border shadow-sm" style="width: 45px; height: 45px; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80" alt="Pengguna" class="img-fluid rounded-circle">
                    </div>
                </div>
            </div>

            <?php if ($produk_detail): ?>
                <div class="main-product-card shadow-sm mb-5 border-0">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5">
                            <div id="carouselDetailAtas" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner" style="border-radius: 16px;">
                                    <?php 
                                    $q_img_detail = mysqli_query($koneksi, "SELECT * FROM produk_gambar WHERE id_produk = $id_detail");
                                    $aktif_d = true;
                                    while($img_d = mysqli_fetch_assoc($q_img_detail)) {
                                        // PENAMBAHAN: Ditambahkan fungsi onclick="bukaKacaPembesar(this.src)" untuk memperbesar gambar saat diklik
                                        echo '<div class="carousel-item '.($aktif_d ? 'active' : '').'"><img src="img/'.$img_d['gambar'].'" class="main-product-img" onclick="bukaKacaPembesar(this.src)" title="Klik untuk memperbesar"></div>';
                                        $aktif_d = false;
                                    }
                                    ?>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDetailAtas" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselDetailAtas" data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                </button>
                            </div>
                            <div class="text-center mt-2">
                                <small class="text-muted"><i class="bi bi-search-heart"></i> Klik gambar untuk melihat ukuran penuh</small>
                            </div>
                        </div>
                        <div class="col-md-7 ps-md-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <span class="badge bg-danger mb-2 px-3 py-2 rounded-pill" style="font-size: 11px;">PRODUK YANG ANDA LIHAT</span>
                                <a href="index.php?cari=<?= urlencode($keyword_cari); ?>&urutkan=<?= $urutkan_pilihan; ?>&ukuran=<?= $ukuran_terpilih; ?>" class="btn-close" aria-label="Close"></a>
                            </div>
                            <h2 class="fw-bold mb-2" style="color: var(--primary-dark); font-size: 30px;"><?= htmlspecialchars($produk_detail['nama_produk']); ?></h2>
                            <h3 class="text-danger fw-bold mb-3" style="font-size: 24px;">Rp <?= number_format($produk_detail['harga'], 0, ',', '.'); ?></h3>
                            
                            <p class="small fw-bold text-muted mb-1">STOK UKURAN TERSEDIA</p>
                            <div class="d-flex gap-2 flex-wrap mb-3">
                                <?php 
                                $q_stok_detail = mysqli_query($koneksi, "SELECT * FROM produk_stok WHERE id_produk = $id_detail AND stok > 0");
                                if(mysqli_num_rows($q_stok_detail) > 0) {
                                    while($st_d = mysqli_fetch_assoc($q_stok_detail)) {
                                        echo "<span class='badge bg-light text-dark border px-3 py-2 rounded-pill'>Size ".$st_d['ukuran']." (".$st_d['stok'].")</span>";
                                    }
                                } else {
                                    echo "<span class='text-danger small fw-bold'>Stok Habis</span>";
                                }
                                ?>
                            </div>

                            <p class="small fw-bold text-muted mb-1">DESKRIPSI</p>
                            <p class="text-muted small mb-4" style="line-height: 1.6; max-height: 100px; overflow-y: auto;"><?= nl2br(htmlspecialchars($produk_detail['deskripsi'] ?: 'Tidak ada deskripsi produk.')); ?></p>
                            
                            <div class="d-flex gap-2">
                                <a href="favorit.php?id=<?= $id_detail; ?>&aksi=tambah" class="btn btn-outline-danger py-2 px-3" style="border-radius: 12px;">
                                    <i class="bi bi-heart-fill"></i>
                                </a>
                                <a href="beli.php?id=<?= $id_detail; ?>" class="btn btn-dark flex-grow-1 py-2 fw-semibold" style="background-color: var(--primary-dark); border-radius: 12px;">
                                    🛒 Masukkan Keranjang Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <h4 class="fw-bold mb-4" style="color: var(--primary-dark);"><i class="bi bi-bag-heart text-danger me-2"></i>Produk Lainnya Untuk Anda</h4>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-3">
                    <div class="filter-card shadow-sm mb-4">
                        <h5 class="filter-title"><i class="bi bi-funnel me-2"></i>Filter Produk</h5>
                        
                        <form action="index.php" method="GET">
                            <?php if($id_detail > 0): ?>
                                <input type="hidden" name="id_detail" value="<?= $id_detail; ?>">
                            <?php endif; ?>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">CARI PAKAIAN</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                                    <input type="text" name="cari" class="form-control bg-light border-0" placeholder="Ketik nama pakaian..." value="<?= htmlspecialchars($keyword_cari); ?>">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">URUTKAN BERDASARKAN</label>
                                <select name="urutkan" class="form-select bg-light border-0" onchange="this.form.submit()">
                                    <option value="terbaru" <?= $urutkan_pilihan == 'terbaru' ? 'selected' : ''; ?>>Produk Terbaru</option>
                                    <option value="harga_terendah" <?= $urutkan_pilihan == 'harga_terendah' ? 'selected' : ''; ?>>Harga Terendah</option>
                                    <option value="harga_tertinggi" <?= $urutkan_pilihan == 'harga_tertinggi' ? 'selected' : ''; ?>>Harga Tertinggi</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted mb-2">UKURAN TERSEDIA</label>
                                <div class="d-flex gap-2 flex-wrap" style="max-height: 180px; overflow-y: auto;">
                                    <?php 
                                    $q_ambil_ukuran = mysqli_query($koneksi, "SELECT DISTINCT ukuran FROM produk_stok WHERE stok > 0 ORDER BY ukuran ASC");
                                    if(mysqli_num_rows($q_ambil_ukuran) > 0) {
                                        while($uk = mysqli_fetch_assoc($q_ambil_ukuran)) {
                                            $size_badge = $uk['ukuran'];
                                            $btn_style = ($ukuran_terpilih == $size_badge) ? 'btn-dark' : 'btn-outline-secondary';
                                            echo "<a href='index.php?id_detail={$id_detail}&ukuran={$size_badge}&cari=".urlencode($keyword_cari)."&urutkan={$urutkan_pilihan}' class='btn btn-sm {$btn_style} px-3 rounded-pill'>{$size_badge}</a>";
                                        }
                                    } else {
                                        echo "<span class='text-muted small'>Tidak ada data ukuran</span>";
                                    }
                                    ?>
                                </div>
                            </div>

                            <?php if(!empty($keyword_cari) || !empty($urutkan_pilihan) || !empty($ukuran_terpilih) || $id_detail > 0): ?>
                                <a href="index.php" class="btn btn-sm btn-light w-100 text-danger rounded-3 fw-bold">
                                    <i class="bi bi-x-circle me-1"></i> Bersihkan Filter / Detail
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="row g-4">
                        <?php if(mysqli_num_rows($query) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query)): ?>
                            <?php 
                                $id_p = $row['id_produk']; 
                                $q_thumb = mysqli_query($koneksi, "SELECT gambar FROM produk_gambar WHERE id_produk = $id_p LIMIT 1");
                                $thumb = mysqli_fetch_assoc($q_thumb);
                                $gambar_utama = $thumb ? $thumb['gambar'] : 'default.jpg';
                            ?>
                            <div class="col-md-4">
                                <div class="product-card shadow-sm h-100" onclick="window.location='index.php?id_detail=<?= $id_p; ?>&cari=<?= urlencode($keyword_cari); ?>&urutkan=<?= $urutkan_pilihan; ?>&ukuran=<?= $ukuran_terpilih; ?>'">
                                    <div class="img-container">
                                        <span class="badge-sale">Baru</span>
                                        <div id="carouselProduk<?= $id_p; ?>" class="carousel slide" data-bs-ride="false">
                                            <div class="carousel-inner">
                                                <?php 
                                                $q_img = mysqli_query($koneksi, "SELECT * FROM produk_gambar WHERE id_produk = $id_p");
                                                $aktif = true;
                                                while($img = mysqli_fetch_assoc($q_img)) {
                                                    echo '<div class="carousel-item '.($aktif ? 'active' : '').'"><img src="img/'.$img['gambar'].'"></div>';
                                                    $aktif = false;
                                                }
                                                ?>
                                            </div>
                                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduk<?= $id_p; ?>" data-bs-slide="prev" onclick="event.stopPropagation();">
                                                <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                            </button>
                                            <button class="carousel-control-next" type="button" data-bs-target="#carouselProduk<?= $id_p; ?>" data-bs-slide="next" onclick="event.stopPropagation();">
                                                <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="product-info">
                                        <h6 class="product-name m-0"><?= htmlspecialchars($row['nama_produk']); ?></h6>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <p class="product-price text-danger">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                                            <button class="btn btn-sm btn-outline-dark rounded-circle"><i class="bi bi-eye"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center py-5">
                                <i class="bi bi-emoji-frown fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Produk busana tidak ditemukan.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalFotoFull" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 text-center">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 fs-4" data-bs-dismiss="modal" aria-label="Close" style="z-index: 999; filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.8));"></button>
                    <img id="gambarFull" src="" class="img-fluid rounded shadow-lg animate__animated animate__fadeIn" style="max-height: 85vh; width: auto; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    function bukaKacaPembesar(sumberGambar) {
        // Masukkan link source gambar ke tag img di dalam modal
        document.getElementById('gambarFull').src = sumberGambar;
        
        // Panggil dan tampilkan modal lightbox-nya
        var modalLightbox = new bootstrap.Modal(document.getElementById('modalFotoFull'));
        modalLightbox.show();
    }
    </script>
</body>
</html>