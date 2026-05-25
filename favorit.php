<?php
session_start();
if (!isset($_SESSION['login_pelanggan'])) { 
    header("Location: login.php"); 
    exit; 
}
include 'koneksi.php';

// === LOGIKA TANGKAP DATA JIKA TOMBOL FAVORIT DI MODAL DI-KLIK ===
if (isset($_GET['id']) && isset($_GET['aksi']) && $_GET['aksi'] == 'tambah') {
    $id_produk = intval($_GET['id']);
    
    if (!isset($_SESSION['favorit'])) {
        $_SESSION['favorit'] = array();
    }
    
    // Simpan ke daftar jika belum ada
    if (!in_array($id_produk, $_SESSION['favorit'])) {
        $_SESSION['favorit'][] = $id_produk;
        echo "<script>alert('Produk berhasil disimpan ke daftar Favorit!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Produk ini sudah ada di daftar Favorit Anda.'); window.location='index.php';</script>";
    }
    exit;
}

// === LOGIKA HAPUS DARI DAFTAR FAVORIT ===
if (isset($_GET['id']) && isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id_produk = intval($_GET['id']);
    if (isset($_SESSION['favorit'])) {
        $key = array_search($id_produk, $_SESSION['favorit']);
        if ($key !== false) {
            unset($_SESSION['favorit'][$key]);
            $_SESSION['favorit'] = array_values($_SESSION['favorit']); // Reset index array
        }
    }
    echo "<script>alert('Produk berhasil dihapus dari favorit.'); window.location='favorit.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Disukai - NARTI COLLECTION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6f9; }
        .product-card { background: #fff; border-radius: 20px; border: none; overflow: hidden; transition: all 0.3s ease; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.05); }
        .fav-img { width: 100%; height: 260px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">
    <div class="container my-5">
        <a href="index.php" class="btn btn-sm btn-dark mb-4 px-3 py-2 rounded-3"><i class="bi bi-arrow-left"></i> Kembali ke Toko</a>
        
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h4 class="fw-bold mb-1"><i class="bi bi-heart-fill text-danger me-2"></i>Daftar Pakaian yang Disukai</h4>
            <p class="text-muted small mb-4">Kumpulan produk busana incaran Anda.</p>
            
            <div class="row g-4">
                <?php 
                // Cek apakah ada barang di list favorit
                if (!empty($_SESSION['favorit'])) {
                    $ids = implode(',', $_SESSION['favorit']);
                    $q_fav = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk IN ($ids)");
                    
                    while ($row = mysqli_fetch_assoc($q_fav)) {
                        $id_p = $row['id_produk'];
                        
                        // Ambil gambar utama dari tabel produk_gambar
                        $q_img = mysqli_query($koneksi, "SELECT gambar FROM produk_gambar WHERE id_produk = $id_p LIMIT 1");
                        $img = mysqli_fetch_assoc($q_img);
                        $gambar = $img ? $img['gambar'] : 'default.jpg';
                ?>
                        <div class="col-md-3">
                            <div class="product-card shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <img src="img/<?= $gambar; ?>" class="fav-img" alt="Produk">
                                    <div class="p-3">
                                        <h6 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($row['nama_produk']); ?></h6>
                                        <p class="text-danger small fw-bold mb-0">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                                    </div>
                                </div>
                                <div class="p-3 pt-0 d-flex gap-2">
                                    <a href="favorit.php?id=<?= $id_p; ?>&aksi=hapus" class="btn btn-sm btn-light border text-muted px-2" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <a href="beli.php?id=<?= $id_p; ?>" class="btn btn-sm btn-dark flex-grow-1 fw-semibold" style="background-color: #1b2a4a; border-radius: 8px;">
                                        🛒 Masuk Keranjang
                                    </a>
                                </div>
                            </div>
                        </div>
                <?php 
                    }
                } else { 
                ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-heartbreak text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2 mb-0">Belum ada produk pakaian yang Anda simpan ke daftar favorit.</p>
                    </div>
                <?php 
                } 
                ?>
            </div>
        </div>
    </div>
</body>
</html>