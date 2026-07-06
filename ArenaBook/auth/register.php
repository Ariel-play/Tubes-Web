<?php
/**
 * =============================================================
 * ArenaBook - Register
 * =============================================================
 * File    : auth/register.php
 * Desc    : Halaman form registrasi pengguna baru
 * =============================================================
 */

require_once '../config/database.php';

// Jika user sudah login, arahkan kembali ke index
if (isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ArenaBook</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }
        
        /* Layout Pembungkus */
        .auth-wrapper {
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 0;
        }
        
        /* Card Utama */
        .auth-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            overflow: hidden;
            background: white;
        }
        
        /* Kolom Sebelah Kiri (Gambar & Teks) */
        .auth-bg {
            background: linear-gradient(135deg, rgba(20, 108, 67, 0.9), rgba(32, 201, 151, 0.9)), 
                        url('https://images.unsplash.com/photo-1518605368461-1ee7e1617562?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80') center/cover;
            padding: 60px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }
        
        /* Styling Input Form */
        .form-control {
            padding: 12px 20px;
            border-radius: 10px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
            border-color: #198754;
            background-color: white;
        }
        
        /* Addon Input Group (Icon) */
        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-right: none;
            color: #6c757d;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            padding-left: 20px;
        }
        .form-control.with-icon {
            border-left: none;
            padding-left: 10px;
        }
        
        /* Tombol */
        .btn-register {
            background-color: #198754;
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s;
            border: none;
        }
        .btn-register:hover {
            background-color: #146c43;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Include Navbar (Gunakan path mundur '../') -->
    <?php include '../includes/navbar.php'; ?>

    <!-- Bagian Form -->
    <div class="auth-wrapper flex-grow-1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10 col-lg-11">
                    <div class="auth-card row g-0">
                        
                        <!-- Left Side: Visual / Benefit -->
                        <div class="col-md-5 d-none d-md-block">
                            <div class="auth-bg">
                                <div class="mb-5">
                                    <i class="fas fa-futbol fa-3x mb-3 text-white"></i>
                                </div>
                                <h2 class="fw-bold mb-4" style="letter-spacing: -0.5px;">Bergabung dengan ArenaBook</h2>
                                <p class="lead" style="font-size: 1.1rem; opacity: 0.9;">Booking lapangan olahraga favoritmu lebih cepat, mudah, dan aman tanpa harus datang ke lokasi.</p>
                                
                                <ul class="list-unstyled mt-5" style="opacity: 0.9;">
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-check-circle me-3 fs-5"></i> Akses ke ratusan arena
                                    </li>
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-bolt me-3 fs-5"></i> Booking Real-time
                                    </li>
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-history me-3 fs-5"></i> Cek riwayat pemesanan
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- Right Side: Form Input -->
                        <div class="col-md-7 col-12 p-4 p-lg-5 p-xl-5">
                            <div class="text-center mb-5 mt-2">
                                <h3 class="fw-bold text-dark">Daftar Akun Baru</h3>
                                <p class="text-muted">Lengkapi form di bawah ini untuk memulai</p>
                            </div>
                            
                            <!-- Pesan Error / Notifikasi dari proses_register.php -->
                            <?php if(isset($_SESSION['error_msg'])): ?>
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($_SESSION['error_msg']) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php unset($_SESSION['error_msg']); ?>
                            <?php endif; ?>
                            
                            <?php if(isset($_SESSION['success_msg'])): ?>
                                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                                    <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($_SESSION['success_msg']) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php unset($_SESSION['success_msg']); ?>
                            <?php endif; ?>

                            <!-- Form Action mengarah ke proses_register.php -->
                            <form action="proses_register.php" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase" style="letter-spacing: 0.5px;">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="nama" class="form-control with-icon" placeholder="Contoh: Budi Santoso" required>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase" style="letter-spacing: 0.5px;">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control with-icon" placeholder="Contoh: budi@email.com" required>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase" style="letter-spacing: 0.5px;">Nomor HP (WhatsApp)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="text" name="no_hp" class="form-control with-icon" placeholder="Contoh: 081234567890" required>
                                    </div>
                                </div>
                                
                                <div class="mb-5">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase" style="letter-spacing: 0.5px;">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" class="form-control with-icon" placeholder="Minimal 6 karakter" required minlength="6">
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-register w-100 mb-4">
                                    Daftar Sekarang <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                                
                                <p class="text-center text-muted mb-0">
                                    Sudah punya akun? <a href="login.php" class="text-success text-decoration-none fw-bold">Login di sini</a>
                                </p>
                            </form>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

</body>
</html>
