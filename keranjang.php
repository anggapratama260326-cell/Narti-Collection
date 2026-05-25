<?php
session_start();
if (!isset($_SESSION['login_pelanggan'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Aksi Hapus salah satu item di keranjang
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id_hapus = intval($_GET['id']);
    unset($_SESSION['keranjang'][$id_hapus]);
    echo "<script>alert('Produk dihapus dari keranjang.'); window.location='keranjang.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja - NARTI COLLECTION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6f9; }
        .table img { width: 70px; height: 80px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body class="bg-light">
    <div class="container my-5">
        <a href="index.php" class="btn btn-sm btn-dark mb-4 px-3 py-2 rounded-3"><i class="bi bi-arrow-left"></i> Kembali Belanja</a>
        
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h4 class="fw-bold mb-1"><i class="bi bi-cart-fill text-dark me-2"></i>Keranjang Belanja Anda</h4>
            <p class="text-muted small mb-4">Periksa kembali pakaian pilihan Anda sebelum melakukan pembayaran.</p>
            
            <div class="table-responsive">
                <table class="table table-borderless align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Nama Pakaian</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_belanja = 0;
                        if (!empty($_SESSION['keranjang'])) {
                            foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
                                // Ambil data produk
                                $q_prod = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $id_produk");
                                $prod = mysqli_fetch_assoc($q_prod);
                                
                                if ($prod) {
                                    // Ambil gambar produk
                                    $q_img = mysqli_query($koneksi, "SELECT gambar FROM produk_gambar WHERE id_produk = $id_produk LIMIT 1");
                                    $img = mysqli_fetch_assoc($q_img);
                                    $gambar = $img ? $img['gambar'] : 'default.jpg';
                                    
                                    $subtotal = $prod['harga'] * $jumlah;
                                    $total_belanja += $subtotal;
                        ?>
                                    <tr>
                                        <td><img src="img/<?= $gambar; ?>" alt="Baju"></td>
                                        <td><span class="fw-semibold text-dark"><?= htmlspecialchars($prod['nama_produk']); ?></span></td>
                                        <td>Rp <?= number_format($prod['harga'], 0, ',', '.'); ?></td>
                                        <td><span class="badge bg-secondary px-3 py-2 fs-6"><?= $jumlah; ?></span></td>
                                        <td class="fw-bold text-danger">Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <a href="keranjang.php?aksi=hapus&id=<?= $id_produk; ?>" class="btn btn-sm btn-outline-danger rounded-circle">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                        <?php 
                                }
                            }
                        ?>
                            <tr class="border-top table-light">
                                <td colspan="4" class="text-end fw-bold fs-5 py-3">Total yang Harus Dibayar:</td>
                                <td colspan="2" class="fw-bold text-danger fs-5 py-3">Rp <?= number_format($total_belanja, 0, ',', '.'); ?></td>
                            </tr>
                        <?php 
                        } else { 
                        ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-cart-x fs-1"></i>
                                    <p class="mt-2 mb-0">Keranjang belanja Anda masih kosong.</p>
                                </td>
                            </tr>
                        <?php 
                        } 
                        ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($_SESSION['keranjang'])): ?>
                <div class="d-flex justify-content-end mt-4">
                    <a href="checkout.php" class="btn btn-dark btn-lg px-5 fw-bold" style="background-color: #1b2a4a; border-radius: 12px;">
                        Proceed to Checkout <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>