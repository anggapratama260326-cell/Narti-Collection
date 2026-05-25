<?php
session_start();
if (!isset($_SESSION['login_pelanggan'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_produk = intval($_GET['id']);

    // Jika keranjang belum ada di session, buat array baru
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = array();
    }

    // Jika produk sudah ada di keranjang, tambah jumlahnya (+1). Jika belum, set ke 1
    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += 1;
    } else {
        $_SESSION['keranjang'][$id_produk] = 1;
    }

    echo "<script>
            alert('Sukses! Produk berhasil ditambahkan ke keranjang belanja.');
            window.location='index.php';
          </script>";
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>