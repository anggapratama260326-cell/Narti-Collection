<?php
session_start();
if (!isset($_SESSION['login_pelanggan'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container my-5">
        <a href="index.php" class="btn btn-sm btn-dark mb-4"><i class="bi bi-arrow-left"></i> Kembali ke Toko</a>
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h4 class="fw-bold"><i class="bi bi-bag-check-fill text-primary me-2"></i>Status Pesanan Saya</h4>
            <table class="table mt-4 align-middle">
                <thead class="table-dark"><tr><th>No</th><th>Tanggal</th><th>Total Belanja</th><th>Status Kirim</th></tr></thead>
                <tbody><tr><td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat transaksi pesanan belanja.</td></tr></tbody>
            </table>
        </div>
    </div>
</body>
</html>