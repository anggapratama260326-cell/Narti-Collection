<?php
session_start();
if (!isset($_SESSION['login_pelanggan'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Kotak Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container my-5">
        <a href="index.php" class="btn btn-sm btn-dark mb-4"><i class="bi bi-arrow-left"></i> Kembali ke Toko</a>
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h4 class="fw-bold"><i class="bi bi-chat-left-text-fill text-success me-2"></i>Pesan Masuk (Konsultasi Admin)</h4>
            <div class="alert alert-info border-0 text-center py-4 mt-3">Tidak ada riwayat obrolan masuk atau konsultasi ukuran baju.</div>
        </div>
    </div>
</body>
</html>