<?php 
session_start();
include 'koneksi.php';

// PERBAIKAN LOGIKA: Cek session spesifik id_pelanggan agar pengalihan ke beranda lebih akurat
if (isset($_SESSION['id_pelanggan'])) {
    header("Location: index.php");
    exit;
}

$error_message = '';

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $ambil = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE email='$email'");
        
        if (mysqli_num_rows($ambil) === 1) {
            $akun = mysqli_fetch_assoc($ambil);
            
            // Verifikasi password (Mendukung password terenkripsi hash & text biasa bawaan sql dummy)
            if (password_verify($password, $akun['password']) || $password === $akun['password']) {
                
                // Set semua session secara mendetail agar terbaca sempurna di index.php
                $_SESSION['login_pelanggan'] = true; 
                $_SESSION['id_pelanggan']    = $akun['id_pelanggan'];
                $_SESSION['nama_pelanggan']  = $akun['nama_pelanggan'];
                $_SESSION['email_pelanggan'] = $akun['email'];
                
                // PERBAIKAN: Menyimpan data role (admin/pelanggan) ke dalam session
                $_SESSION['role']            = $akun['role']; 
                
                echo "<script>alert('Login Berhasil! Selamat datang di Narti Collection.'); window.location='index.php';</script>";
                exit;
            } else {
                $error_message = "Password yang Anda masukkan salah.";
            }
        } else {
            $error_message = "Email pribadi Anda belum terdaftar di sistem kami.";
        }
    } else {
        $error_message = "Silakan isi semua kolom email dan password.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan - NARTI COLLECTION</title>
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
        }
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        .login-card {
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
            margin-bottom: 30px;
        }
        .brand-logo span {
            color: var(--accent-color);
        }
        .btn-login {
            background-color: var(--primary-dark);
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            padding: 12px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #111a30;
            color: #fff;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(232, 167, 161, 0.25);
        }
        .register-notice {
            background-color: #fff5f5;
            border: 1px dashed #feb2b2;
            border-radius: 12px;
            padding: 15px;
            font-size: 13px;
            color: #c53030;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            
            <div class="brand-logo">
                <i class="bi bi-bag-heart-fill text-danger"></i> NARTI<span>.COLL</span>
            </div>
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark m-0">Selamat Datang</h4>
                <p class="text-muted small mt-1">Silakan masuk menggunakan akun email pribadi Anda</p>
            </div>

            <?php if(!empty($error_message)): ?>
                <div class="alert alert-danger d-flex align-items-center small" role="alert" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div><?= $error_message; ?></div>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">ALAMAT EMAIL PRIBADI</label>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="email">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">PASSWORD</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" name="login" class="btn btn-login w-100 mb-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                </button>
            </form>

            <hr class="text-muted opacity-25 my-4">

            <div class="register-notice text-center">
                <p class="mb-2 fw-semibold"><i class="bi bi-person-plus-fill me-1"></i> Belum punya akun Narti Collection?</p>
                <p class="mb-0 text-muted text-start" style="font-size: 12px; line-height: 1.5;">
                    Sistem kami mewajibkan pendaftaran menggunakan email aktif. Jika belum terdaftar, Anda bisa membuat akun pelanggan baru terlebih dahulu.
                </p>
                <a href="registrasi.php" class="btn btn-sm btn-outline-danger w-100 mt-3 fw-bold" style="border-radius: 8px;">
                    Daftar Akun Baru Di Sini
                </a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>