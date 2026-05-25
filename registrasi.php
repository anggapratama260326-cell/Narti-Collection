<?php
session_start();
include 'koneksi.php';

// PERBAIKAN: Menyelaraskan pengecekan dengan session id_pelanggan yang baru
if (isset($_SESSION['id_pelanggan'])) {
    header("Location: index.php");
    exit;
}

$error_message = '';
$success_message = '';

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telepon  = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $password = $_POST['password'];

    // 1. Validasi apakah email sudah pernah terdaftar sebelumnya
    $cek_email = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE email='$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        $error_message = "Email pribadi tersebut sudah terdaftar! Silakan gunakan email lain atau langsung login.";
    } else {
        // 2. Mengamankan password dengan enkripsi hash
        $password_aman = password_hash($password, PASSWORD_DEFAULT);

        // 3. Memasukkan data ke tabel pelanggan
        $query_daftar = "INSERT INTO pelanggan (nama_pelanggan, email, password, telepon_pelanggan, alamat_pelanggan) 
                         VALUES ('$nama', '$email', '$password_aman', '$telepon', '$alamat')";
        
        $paling_baru = mysqli_query($koneksi, $query_daftar);

        if ($paling_baru) {
            echo "<script>alert('Pendaftaran akun berhasil! Silakan login dengan email pribadi Anda.'); window.location='login.php';</script>";
            exit;
        } else {
            $error_message = "Gagal melakukan pendaftaran: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - NARTI COLLECTION</title>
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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }
        .register-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }
        .register-card {
            background: #fff;
            border-radius: 24px;
            border: none;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(27, 42, 74, 0.05);
        }
        .brand-logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-dark);
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        .brand-logo span {
            color: var(--accent-color);
        }
        .btn-register {
            background-color: var(--primary-dark);
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            padding: 12px;
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            background-color: #111a30;
            color: #fff;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 12px;
            padding: 10px 16px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(232, 167, 161, 0.25);
        }
        .gmail-notice-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
        }
        .btn-google {
            background-color: #ffffff;
            color: #3c4043;
            border: 1px solid #dadce0;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .btn-google:hover {
            background-color: #f8f9fa;
            border-color: #cdd1d5;
            box-shadow: 0 1px 3px rgba(60,64,67, 0.15);
        }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="register-card">
            
            <div class="brand-logo">
                <i class="bi bi-bag-heart-fill text-danger"></i> NARTI<span>.COLL</span>
            </div>
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark m-0">Buat Akun Pelanggan</h4>
                <p class="text-muted small mt-1">Isi data di bawah menggunakan email pribadi Anda</p>
            </div>

            <?php if(!empty($error_message)): ?>
                <div class="alert alert-danger d-flex align-items-center small" role="alert" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div><?= $error_message; ?></div>
                </div>
            <?php endif; ?>

            <form action="registrasi.php" method="POST">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">ALAMAT EMAIL PRIBADI</label>
                    <input type="email" name="email" class="form-control" placeholder="contoh: namaanda@gmail.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NOMOR HANDPHONE / WA</label>
                    <input type="tel" name="telepon" class="form-control" placeholder="Contoh: 08123456789" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">ALAMAT LENGKAP RUMAH</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, Kecamatan" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">BUAT PASSWORD BARU</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" minlength="6" required>
                </div>

                <button type="submit" name="register" class="btn btn-register w-100 mb-3">
                    <i class="bi bi-person-check me-2"></i> Selesaikan Pendaftaran
                </button>
            </form>

            <div class="text-center my-3">
                <p class="small text-muted">
                    Sudah memiliki akun terdaftar? <a href="login.php" class="text-danger fw-bold text-decoration-none">Masuk Di Sini</a>
                </p>
            </div>

            <hr class="text-muted opacity-25 my-4">

            <div class="gmail-notice-box">
                <div class="d-flex gap-2 align-items-start mb-2">
                    <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
                    <h6 class="fw-bold m-0 text-dark align-self-center">Belum Punya Akun Email Pribadi?</h6>
                </div>
                <p class="text-muted mb-3" style="font-size: 12px; line-height: 1.6;">
                    Untuk berbelanja di Narti Collection, Anda diwajibkan memiliki kotak surat elektronik (Email) yang aktif untuk menerima bukti nota transaksi. Jika Anda belum punya, silakan buat akun <strong>Google Mail (Gmail)</strong> resmi secara gratis terlebih dahulu.
                </p>
                <a href="https://accounts.google.com/signup" target="_blank" class="btn btn-google w-100 d-flex align-items-center justify-content-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.5 24c0-1.55-.15-3.24-.47-4.77H24v9.03h12.75c-.55 2.83-2.14 5.23-4.54 6.83l7.04 5.46C43.36 36.33 46.5 30.74 46.5 24z"/>
                        <path fill="#FBBC05" d="M10.54 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.98-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.04-5.46c-1.99 1.33-4.51 2.12-8.85 2.12-6.26 0-11.57-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Buat Akun Google Mail (Gmail) Baru
                </a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>