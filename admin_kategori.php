<?php
session_start();
if (!isset($_SESSION['id_pelanggan']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

// Proses Tambah Kategori
if (isset($_POST['tambah'])) {
    $nama_kat = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    // Kita simpan di tabel tersendiri (opsional) atau update langsung ke produk
    // Disarankan buat tabel 'kategori' agar lebih rapi
    mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kat')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kategori - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2>Kelola Kategori Produk</h2>
        <form method="POST" class="row g-3 my-4">
            <div class="col-auto">
                <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori Baru" required>
            </div>
            <div class="col-auto">
                <button type="submit" name="tambah" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>

        <table class="table bg-white rounded shadow-sm">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $query = mysqli_query($koneksi, "SELECT * FROM kategori");
                while($row = mysqli_fetch_assoc($query)) {
                    echo "<tr><td>{$row['nama_kategori']}</td><td><a href='?hapus={$row['id']}' class='btn btn-danger btn-sm'>Hapus</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>