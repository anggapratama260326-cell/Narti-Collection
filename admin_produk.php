<?php
session_start();
include 'koneksi.php';

// PERBAIKAN PROTEKSI ADMIN: Disinkronkan dengan $_SESSION['role'] dari login.php
if (!isset($_SESSION['id_pelanggan']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
            alert('Akses Ditolak! Halaman ini khusus untuk Admin Narti Collection.');
            window.location='login.php';
          </script>";
    exit;
}

$target_dir = "img/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// LOGIKA AJAX: HAPUS SATU FOTO TERTENTU
if (isset($_POST['action']) && $_POST['action'] == 'hapus_foto_tunggal') {
    $id_gbr = (int)$_POST['id_gambar'];
    $q_cari = mysqli_query($koneksi, "SELECT gambar FROM produk_gambar WHERE id_gambar = $id_gbr");
    if ($dt = mysqli_fetch_assoc($q_cari)) {
        if (file_exists($target_dir . $dt['gambar'])) {
            unlink($target_dir . $dt['gambar']);
        }
        mysqli_query($koneksi, "DELETE FROM produk_gambar WHERE id_gambar = $id_gbr");
        echo "sukses";
    }
    exit;
}

// LOGIKA AJAX: TAMBAH FOTO BARU
if (isset($_POST['action']) && $_POST['action'] == 'tambah_foto_tunggal') {
    $id_p = (int)$_POST['id_produk'];
    if (!empty($_FILES['foto_baru']['name'])) {
        $nama_file = $_FILES['foto_baru']['name'];
        $tmp_name  = $_FILES['foto_baru']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ekstensi, $ekstensi_valid)) {
            $nama_file_baru = uniqid() . '_update.' . $ekstensi;
            if (move_uploaded_file($tmp_name, $target_dir . $nama_file_baru)) {
                mysqli_query($koneksi, "INSERT INTO produk_gambar (id_produk, gambar) VALUES ($id_p, '$nama_file_baru')");
                echo "sukses";
            }
        }
    }
    exit;
}

// LOGIKA AJAX: AMBIL DAFTAR FOTO
if (isset($_POST['action']) && $_POST['action'] == 'get_foto_produk') {
    $id_p = (int)$_POST['id_produk'];
    $q_gbr = mysqli_query($koneksi, "SELECT * FROM produk_gambar WHERE id_produk = $id_p");
    if (mysqli_num_rows($q_gbr) > 0) {
        while ($g = mysqli_fetch_assoc($q_gbr)) {
            echo '
            <div class="col-4 mb-3 text-center position-relative gbr-box" id="box_gbr_'.$g['id_gambar'].'">
                <img src="img/'.$g['gambar'].'" class="img-thumbnail w-100 mb-1" style="height:100px; object-fit:cover;">
                <button type="button" class="btn btn-danger btn-sm w-100" onclick="hapusFotoTunggal('.$g['id_gambar'].')">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>';
        }
    } else {
        echo '<p class="text-muted text-center col-12">Belum ada foto untuk produk ini.</p>';
    }
    exit;
}

// LOGIKA TAMBAH PRODUK BARU
if (isset($_POST['tambah'])) {
    $nama            = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $kategori        = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga           = $_POST['harga'];
    $deskripsi_input = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    $insert_produk = "INSERT INTO produk (nama_produk, kategori, harga, deskripsi) VALUES ('$nama', '$kategori', '$harga', '$deskripsi_input')";
    
    if (mysqli_query($koneksi, $insert_produk)) {
        $id_produk_baru = mysqli_insert_id($koneksi);
        
        if (isset($_POST['stok_ukuran']) && is_array($_POST['stok_ukuran'])) {
            foreach ($_POST['stok_ukuran'] as $ukuran => $stok_baju) {
                $stok_baju = (int)$stok_baju;
                if ($stok_baju > 0) {
                    mysqli_query($koneksi, "INSERT INTO produk_stok (id_produk, ukuran, stok) VALUES ($id_produk_baru, '$ukuran', $stok_baju)");
                }
            }
        }

        if (!empty($_FILES['gambar']['name'][0])) {
            $files = $_FILES['gambar'];
            foreach ($files['name'] as $key => $nama_file) {
                $tmp_name = $files['tmp_name'][$key];
                $error_file  = $files['error'][$key];
                if ($error_file === 0) {
                    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
                    $nama_file_baru = uniqid() . '_' . $key . '.' . $ekstensi;
                    if (move_uploaded_file($tmp_name, $target_dir . $nama_file_baru)) {
                        mysqli_query($koneksi, "INSERT INTO produk_gambar (id_produk, gambar) VALUES ($id_produk_baru, '$nama_file_baru')");
                    }
                }
            }
        }
        header("Location: admin_produk.php?status=sukses");
        exit;
    }
}

// LOGIKA HAPUS PRODUK TOTAL
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $cari_gambar = mysqli_query($koneksi, "SELECT gambar FROM produk_gambar WHERE id_produk = $id");
    while ($data_gambar = mysqli_fetch_assoc($cari_gambar)) {
        if (file_exists('img/' . $data_gambar['gambar'])) {
            unlink('img/' . $data_gambar['gambar']);
        }
    }
    mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk = $id");
    header("Location: admin_produk.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Stok & Foto Admin - NARTI COLLECTION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6f9; color: #2d3748; }
        .admin-navbar { background-color: #1b2a4a; color: #fff; }
        .admin-navbar .navbar-brand { color: #e8a7a1; font-weight: 700; }
        .card-custom { border: none; border-radius: 16px; background: #fff; }
        .table img { width: 45px; height: 45px; object-fit: cover; border-radius: 6px; margin-right: 4px; }
        .input-stok-box { max-width: 70px; text-align: center; }
        .scroll-stok { max-height: 220px; overflow-y: auto; }
    </style>
</head>
<body>

    <nav class="navbar admin-navbar shadow-sm mb-4">
        <div class="container py-2">
            <a class="navbar-brand" href="admin_produk.php">
                <i class="bi bi-sliders me-2"></i>NARTI COLLECTION <span class="badge bg-danger ms-2" style="font-size: 11px;">PANEL ADMIN</span>
            </a>
            <a href="index.php" class="text-white fs-6 btn btn-sm btn-outline-light rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda Toko
            </a>
        </div>
    </nav>

    <div class="container-fluid px-4 my-5">
        <div class="row g-4">
            <div class="col-xl-4 col-lg-5">
                <div class="card card-custom shadow-sm p-4">
                    <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-plus-circle-fill me-2 text-primary"></i>Tambah Produk Baru</h5>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA PRODUK</label>
                            <input type="text" name="nama_produk" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">KATEGORI</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Atasan">Atasan</option>
                                <option value="Dress">Dress</option>
                                <option value="Hijab">Hijab</option>
                                <option value="Bawahan">Bawahan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">HARGA (RP)</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                        <div class="mb-3 p-3 bg-light rounded-3">
                            <label class="form-label small fw-bold mb-2 d-block">INPUT STOK</label>
                            <div class="scroll-stok pe-2">
                                <h6 class="text-primary small fw-bold">Pakaian (S - XL)</h6>
                                <?php foreach(['S','M','L','XL'] as $sz): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small"><?= $sz; ?>:</span>
                                        <input type="number" name="stok_ukuran[<?= $sz; ?>]" class="form-control input-stok-box form-control-sm" value="0" min="0">
                                    </div>
                                <?php endforeach; ?>
                                <h6 class="text-success small fw-bold mt-2">Celana (27 - 34)</h6>
                                <?php foreach(range(27, 34) as $cz): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small"><?= $cz; ?>:</span>
                                        <input type="number" name="stok_ukuran[<?= $cz; ?>]" class="form-control input-stok-box form-control-sm" value="0" min="0">
                                    </div>
                                <?php endforeach; ?>
                                <h6 class="text-warning small fw-bold mt-2">Sandal (36 - 43)</h6>
                                <?php foreach(range(36, 43) as $sd): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small"><?= $sd; ?>:</span>
                                        <input type="number" name="stok_ukuran[<?= $sd; ?>]" class="form-control input-stok-box form-control-sm" value="0" min="0">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">FOTO PRODUK</label>
                            <input type="file" name="gambar[]" class="form-control" accept="image/*" multiple required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">DESKRIPSI</label>
                            <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-dark w-100 fw-bold">Simpan Produk</button>
                    </form>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7">
                <div class="card card-custom shadow-sm p-4">
                    <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-table me-2 text-success"></i>Daftar Manajemen Toko</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama Produk</th>
                                    <th>Ukuran (Stok)</th>
                                    <th>Harga</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($result) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <?php $id_p = $row['id_produk']; ?>
                                    <tr id="row_produk_<?= $id_p; ?>">
                                        <td>
                                            <div class="d-flex flex-wrap align-items-center container_foto_row_<?= $id_p; ?>" style="max-width: 140px; gap: 4px;">
                                                <?php 
                                                $q_img = mysqli_query($koneksi, "SELECT * FROM produk_gambar WHERE id_produk = $id_p");
                                                while($img = mysqli_fetch_assoc($q_img)) {
                                                    echo '<img src="img/'.$img['gambar'].'" alt="Foto">';
                                                }
                                                ?>
                                            </div>
                                        </td>
                                        <td><div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_produk']); ?></div></td>
                                        <td>
                                            <div style="max-height: 90px; overflow-y: auto; max-width: 220px;">
                                                <?php 
                                                $q_stok = mysqli_query($koneksi, "SELECT * FROM produk_stok WHERE id_produk = $id_p ORDER BY ukuran ASC");
                                                if(mysqli_num_rows($q_stok) > 0) {
                                                    while($st = mysqli_fetch_assoc($q_stok)) {
                                                        $badge_cls = is_numeric($st['ukuran']) ? ($st['ukuran'] > 35 ? 'bg-warning text-dark' : 'bg-success') : 'bg-primary';
                                                        echo "<span class='badge {$badge_cls} me-1 mb-1' style='font-size:11px;'>Size ".$st['ukuran'].": ".$st['stok']."</span>";
                                                    }
                                                } else {
                                                    echo "<span class='text-danger small fw-bold'>Stok Habis</span>";
                                                }
                                                ?>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-danger">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-primary me-1" onclick="bukaModalFoto(<?= $id_p; ?>, '<?= addslashes($row['nama_produk']); ?>')">
                                                <i class="bi bi-images"></i> Foto
                                            </button>
                                            <a href="admin_produk.php?hapus=<?= $id_p; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus produk?')">
                                                <i class="bi bi-trash3-fill"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalFoto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius:16px;">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="modalTitle">Kelola Foto Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.location.reload()"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formTambahFoto" enctype="multipart/form-data" class="mb-4 p-3 bg-light rounded-3 border">
                        <input type="hidden" id="modal_id_produk" name="id_produk">
                        <input type="hidden" name="action" value="tambah_foto_tunggal">
                        <label class="form-label small fw-bold text-muted">UNGGAH/TAMBAH FOTO BARU</label>
                        <div class="input-group">
                            <input type="file" name="foto_baru" id="input_foto_baru" class="form-control" accept="image/*" required>
                            <button class="btn btn-dark fw-bold" type="submit"><i class="bi bi-upload me-1"></i> Upload</button>
                        </div>
                    </form>

                    <label class="form-label small fw-bold text-muted d-block mb-3">DAFTAR FOTO SAAT INI (BISA DIHAPUS)</label>
                    <div class="row" id="container_foto_modal"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary w-100 fw-bold" data-bs-dismiss="modal" onclick="window.location.reload()">Selesai & Refresh Halaman</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalBst = new bootstrap.Modal(document.getElementById('modalFoto'));

        function bukaModalFoto(idProduk, namaProduk) {
            document.getElementById('modalTitle').innerText = "Kelola Foto: " + namaProduk;
            document.getElementById('modal_id_produk').value = idProduk;
            document.getElementById('input_foto_baru').value = "";
            muatFotoModal(idProduk);
            modalBst.show();
        }

        function muatFotoModal(idProduk) {
            let formData = new FormData();
            formData.append('action', 'get_foto_produk');
            formData.append('id_produk', idProduk);

            fetch('admin_produk.php', { method: 'POST', body: formData })
            .then(res => res.text())
            .then(html => {
                document.getElementById('container_foto_modal').innerHTML = html;
            });
        }

        document.getElementById('formTambahFoto').addEventListener('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            let idProduk = document.getElementById('modal_id_produk').value;

            fetch('admin_produk.php', { method: 'POST', body: formData })
            .then(res => res.text())
            .then(respon => {
                if(respon.trim() === 'sukses') {
                    alert('Foto baru berhasil ditambahkan!');
                    document.getElementById('input_foto_baru').value = "";
                    muatFotoModal(idProduk);
                } else {
                    alert('Gagal mengunggah foto!');
                }
            });
        });

        function hapusFotoTunggal(idGambar) {
            if(confirm('Apakah Anda yakin ingin menghapus foto spesifik ini?')) {
                let formData = new FormData();
                formData.append('action', 'hapus_foto_tunggal');
                formData.append('id_gambar', idGambar);

                fetch('admin_produk.php', { method: 'POST', body: formData })
                .then(res => res.text())
                .then(respon => {
                    if(respon.trim() === 'sukses') {
                        document.getElementById('box_gbr_' + idGambar).remove();
                    } else {
                        alert('Gagal menghapus foto.');
                    }
                });
            }
        }
    </script>
</body>
</html>