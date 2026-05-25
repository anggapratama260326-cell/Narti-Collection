<?php 
session_start();

// PROTEKSI: Pastikan user sudah login
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id_pelanggan = $_SESSION['id_pelanggan'];
$error_message = '';
$success_message = '';

// 1. Ambil data alamat terbaru dari database
$ambil_data = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'");
$pelanggan  = mysqli_fetch_assoc($ambil_data);

// 2. Proses update ketika tombol simpan ditekan
if (isset($_POST['update_alamat'])) {
    $alamat_baru  = mysqli_real_escape_string($koneksi, $_POST['alamat_pelanggan']);
    $telepon_baru = mysqli_real_escape_string($koneksi, $_POST['telepon_pelanggan']);
    $nama_baru    = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);

    $query_update = "UPDATE pelanggan SET 
                     nama_pelanggan = '$nama_baru',
                     telepon_pelanggan = '$telepon_baru',
                     alamat_pelanggan = '$alamat_baru' 
                     WHERE id_pelanggan = '$id_pelanggan'";

    $update = mysqli_query($koneksi, $query_update);

    if ($update) {
        // Perbarui data session nama agar di beranda langsung berubah
        $_SESSION['nama_pelanggan'] = $nama_baru;
        $success_message = "Data profil dan alamat rumah Anda berhasil diperbarui!";
        
        // Refresh data yang tampil di form
        $ambil_data = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'");
        $pelanggan  = mysqli_fetch_assoc($ambil_data);
    } else {
        $error_message = "Gagal memperbarui alamat: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Alamat & Profil - NARTI COLLECTION</title>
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
        .form-card { background: #fff; border-radius: 24px; border: none; padding: 40px; box-shadow: 0 15px 35px rgba(27, 42, 74, 0.03); max-width: 600px; }
        .form-control { border-radius: 12px; padding: 12px 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; }
        .form-control:focus { background-color: #fff; border-color: var(--accent-color); box-shadow: 0 0 0 3px rgba(232, 167, 161, 0.25); }
        .btn-simpan { background-color: var(--primary-dark); color: #fff; font-weight: 600; border-radius: 12px; padding: 12px 25px; border: none; transition: all 0.3s ease; }
        .btn-simpan:hover { background-color: #111a30; transform: translateY(-2px); }
    </style>
</head>
<body>

    <div class="wrapper">
        <nav id="sidebar">
            <div>
                <div class="brand-logo">
                    <i class="bi bi-bag-heart-fill text-danger"></i> NARTI<span>.COLL</span>
                </div>
                <ul class="sidebar-menu">
                    <li><a href="index.php"><i class="bi bi-grid-1x2-fill"></i> Beranda</a></li>
                    <li><a href="pesanan.php"><i class="bi bi-bag-dash"></i> Pesanan</a></li>
                    <li><a href="pesan.php"><i class="bi bi-chat-left-text"></i> Pesan Masuk</a></li>
                    <li><a href="favorit.php"><i class="bi bi-heart"></i> Favorit</a></li>
                    <li class="active"><a href="ubah_profil.php"><i class="bi bi-person-gear"></i> Pengaturan Profil</a></li>
                </ul>
            </div>
            <a href="logout.php" class="btn-logout-sidebar" style="color: #e53e3e; text-decoration: none; font-weight: 600; padding: 14px 20px;"><i class="bi bi-box-arrow-left"></i> Keluar Akun</a>
        </nav>

        <div id="content">
            <div class="mb-5">
                <h1 class="fw-bold text-dark m-0">Pengaturan Akun</h1>
                <p class="text-muted mb-0">Perbarui alamat pengiriman dan data kontak pribadi Anda.</p>
            </div>

            <?php if(!empty($success_message)): ?>
                <div class="alert alert-success d-flex align-items-center small mb-4" role="alert" style="border-radius: 12px; max-width: 600px;">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div><?= $success_message; ?></div>
                </div>
            <?php endif; ?>

            <?php if(!empty($error_message)): ?>
                <div class="alert alert-danger d-flex align-items-center small mb-4" role="alert" style="border-radius: 12px; max-width: 600px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div><?= $error_message; ?></div>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <form action="ubah_profil.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ALAMAT EMAIL (Tidak Dapat Diubah)</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($pelanggan['email']); ?>" disabled style="background-color: #e2e8f0; cursor: not-allowed;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                        <input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($pelanggan['nama_pelanggan']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NOMOR HANDPHONE / WA</label>
                        <input type="tel" name="telepon_pelanggan" class="form-control" value="<?= htmlspecialchars($pelanggan['telepon_pelanggan']); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">ALAMAT LENGKAP PENGIRIMAN RUMAH</label>
                        <textarea name="alamat_pelanggan" class="form-control" rows="4" placeholder="Tulis nama jalan, nomor rumah, RT/RW, Kecamatan, dan Kota/Kabupaten" required><?= htmlspecialchars($pelanggan['alamat_pelanggan']); ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="update_alamat" class="btn btn-simpan">
                            <i class="bi bi-cloud-arrow-up me-2"></i> Simpan Perubahan Alamat
                        </button>
                        <a href="index.php" class="btn btn-light py-2 px-3 fw-semibold text-muted" style="border-radius: 12px; border: 1px solid #e2e8f0;">Batal</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>