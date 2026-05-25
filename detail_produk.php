<?php 
session_start();

// PROTEKSI: User harus login
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// 1. Ambil ID Produk yang sedang diklik dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id_produk_utama = (int)$_GET['id'];

// 2. Query data produk utama (Yang diklik)
$query_utama = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $id_produk_utama");
$produk_utama = mysqli_fetch_assoc($query_utama);

// Jika produk tidak ditemukan di database, kembalikan ke indeks
if (!$produk_utama) {
    header("Location: index.php");
    exit;
}

// Ambil gambar utama produk ini
$q_thumb_utama = mysqli_query($koneksi, "SELECT gambar FROM produk_gambar WHERE id_produk = $id_produk_utama LIMIT 1");
$thumb_utama = mysqli_fetch_assoc($q_thumb_utama);
$gambar_paling_atas = $thumb_utama ? $thumb_utama['gambar'] : 'default.jpg';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk_utama['nama_produk']); ?> - NARTI COLLECTION</title>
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
        
        /* Tampilan Utama Produk Atas */
        .main-product-card { background: #fff; border-radius: 24px; border: none; padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .main-product-img { width: 100%; height: 480px; object-fit: cover; border-radius: 18px; }
        
        /* Produk Lainnya di Bawah */
        .product-card { background: #fff; border-radius: 20px; border: none; overflow: hidden; transition: all 0.3s ease; cursor: pointer; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 25px rgba(27, 42, 74, 0.05) !important; }
        .img-container { position: relative; background-color: #f7fafc; overflow: hidden; }
        .carousel-item img { width: 100%; height: 280px; object-fit: cover; }
        .product-info { padding: 15px; }
        .product-name { font-size: 15px; font-weight: 600; color: var(--primary-dark); margin-bottom: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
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
                    <li><a href="index.php"><i class="bi bi-grid-1x2-fill"></i> Beranda</a></li>
                    <li><a href="pesanan.php"><i class="bi bi-bag-dash"></i> Pesanan</a></li>
                    <li><a href="pesan.php"><i class="bi bi-chat-left-text"></i> Pesan Masuk</a></li>
                    <li><a href="favorit.php"><i class="bi bi-heart"></i> Favorit</a></li>
                    <li><a href="ubah_profil.php"><i class="bi bi-person-gear"></i> Pengaturan Profil</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin_produk.php"><i class="bi bi-sliders"></i> Kelola Stok (Admin)</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <a href="logout.php" class="btn-logout-sidebar" style="color: #e53e3e; text-decoration: none; font-weight:600; padding: 14px 20px;"><i class="bi bi-box-arrow-left"></i> Keluar Akun</a>
        </nav>

        <div id="content">
            
            <div class="mb-4">
                <a href="index.php" class="btn btn-sm btn-outline-dark px-3 rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Utama
                </a>
            </div>

            <div class="main-product-card shadow-sm mb-5">
                <div class="row g-4 align-items-center">
                    <div class="col-md-5">
                        <div id="carouselUtama" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner" style="border-radius: 18px;">
                                <?php 
                                $q_img_utama = mysqli_query($koneksi, "SELECT * FROM produk_gambar WHERE id_produk = $id_produk_utama");
                                $aktif = true;
                                while($img_u = mysqli_fetch_assoc($q_img_utama)) {
                                    echo '<div class="carousel-item '.($aktif ? 'active' : '').'"><img src="img/'.$img_u['gambar'].'" class="main-product-img"></div>';
                                    $aktif = false;
                                }
                                ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselUtama" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselUtama" data-bs-slide="next">
                                <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-md-7 ps-md-4">
                        <span class="badge bg-danger mb-2 px-3 py-2 rounded-pill" style="font-size: 11px;">PRODUK PILIHAN ANDA</span>
                        <h2 class="fw-bold mb-2" style="color: var(--primary-dark); font-size: 32px;"><?= htmlspecialchars($produk_utama['nama_produk']); ?></h2>
                        <h3 class="text-danger fw-bold mb-4" style="font-size: 28px;">Rp <?= number_format($produk_utama['harga'], 0, ',', '.'); ?></h3>
                        
                        <p class="small fw-bold text-muted mb-1">KATEGORI BUSANA</p>
                        <p class="text-dark mb-4"><span class="badge bg-secondary px-3 py-1"><?= htmlspecialchars($produk_utama['kategori']); ?></span></p>

                        <p class="small fw-bold text-muted mb-1">STOK UKURAN TERSEDIA</p>
                        <div class="d-flex gap-2 flex-wrap mb-4">
                            <?php 
                            $q_stok_utama = mysqli_query($koneksi, "SELECT * FROM produk_stok WHERE id_produk = $id_produk_utama AND stok > 0");
                            if(mysqli_num_rows($q_stok_utama) > 0) {
                                while($st_u = mysqli_fetch_assoc($q_stok_utama)) {
                                    echo "<span class='btn btn-sm btn-light border px-3 rounded-pill cursor-default'>Size ".$st_u['ukuran']." (".$st_u['stok'].")</span>";
                                }
                            } else {
                                echo "<span class='text-danger small fw-bold'>Maaf, Stok Habis</span>";
                            }
                            ?>
                        </div>

                        <p class="small fw-bold text-muted mb-1">DESKRIPSI PRODUK</p>
                        <p class="text-muted mb-5" style="line-height: 1.7;"><?= nl2br(htmlspecialchars($produk_utama['deskripsi'])); ?></p>
                        
                        <div class="d-flex gap-3">
                            <a href="favorit.php?id=<?= $id_produk_utama; ?>&aksi=tambah" class="btn btn-outline-danger py-3 px-4" style="border-radius: 16px;">
                                <i class="bi bi-heart-fill me-2"></i> Favorit
                            </a>
                            <a href="beli.php?id=<?= $id_produk_utama; ?>" class="btn btn-dark flex-grow-1 py-3 fw-bold" style="background-color: var(--primary-dark); border-radius: 16px; font-size: 18px;">
                                🛒 Masukkan Keranjang Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-5 opacity-25">
            <h4 class="fw-bold mb-4" style="color: var(--primary-dark);"><i class="bi bi-bag-check-fill text-warning me-2"></i>Koleksi Busana Narti Collection Lainnya</h4>
            
            <div class="row g-4">
                <?php 
                // Mengambil produk selain produk utama di atas
                $query_lainnya = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk != $id_produk_utama ORDER BY id_produk DESC LIMIT 6");
                if (mysqli_num_rows($query_lainnya) > 0):
                    while($row_l = mysqli_fetch_assoc($query_lainnya)):
                        $id_l = $row_l['id_produk'];
                        $q_thumb_l = mysqli_query($koneksi, "SELECT gambar FROM produk_gambar WHERE id_produk = $id_l LIMIT 1");
                        $thumb_l = mysqli_fetch_assoc($q_thumb_l);
                        $gambar_l = $thumb_l ? $thumb_l['gambar'] : 'default.jpg';
                ?>
                <div class="col-md-3">
                    <div class="product-card shadow-sm h-100" onclick="window.location='detail_produk.php?id=<?= $id_l; ?>'">
                        <div class="img-container">
                            <img src="img/<?= $gambar_l; ?>" class="w-100" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h6 class="product-name m-0"><?= htmlspecialchars($row_l['nama_produk']); ?></h6>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <p class="product-price text-danger fw-bold m-0" style="font-size: 15px;">Rp <?= number_format($row_l['harga'], 0, ',', '.'); ?></p>
                                <span class="btn btn-sm btn-outline-dark p-1 rounded-circle" style="font-size: 11px;"><i class="bi bi-eye"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <p class="text-muted small">Tidak ada produk lainnya.</p>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>