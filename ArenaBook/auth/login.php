<?php
/**
 * =============================================================
 * ArenaBook - Login
 * =============================================================
 * File    : auth/login.php
 * Desc    : Halaman form login pengguna
 * =============================================================
 */

require_once '../config/database.php';

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: " . BASE_URL . "/admin/dashboard.php");
    } else {
        header("Location: " . BASE_URL . "/user/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ArenaBook</title>
    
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
        
        .auth-wrapper {
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 0;
        }
        
        .auth-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            overflow: hidden;
            background: white;
        }
        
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
        
        .btn-login {
            background-color: #198754;
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s;
            border: none;
        }
        .btn-login:hover {
            background-color: #146c43;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Include Navbar -->
    <?php include '../includes/navbar.php'; ?>

    <div class="auth-wrapper flex-grow-1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10">
                    <div class="auth-card row g-0">
                        
                        <!-- Left Side: Visual -->
                        <div class="col-md-5 d-none d-md-block">
                            <div class="auth-bg">
                                <div class="mb-5 text-center">
                                    <i class="fas fa-sign-in-alt fa-4x mb-3 text-white"></i>
                                </div>
                                <h2 class="fw-bold mb-4 text-center" style="letter-spacing: -0.5px;">Selamat Datang Kembali!</h2>
                                <p class="lead text-center" style="font-size: 1.1rem; opacity: 0.9;">Silakan login untuk mulai booking arena dan mengatur jadwal olahraga Anda bersama teman-teman.</p>
                            </div>
                        </div>
                        
                        <!-- Right Side: Form Input -->
                        <div class="col-md-7 col-12 p-4 p-lg-5 p-xl-5">
                            <div class="text-center mb-5 mt-2">
                                <h3 class="fw-bold text-dark">Login Akun</h3>
                                <p class="text-muted">Masukkan email dan password Anda</p>
                            </div>
                            
                            <!-- Menampilkan Pesan (Error atau Sukses) dari session -->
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

                            <!-- Form Action ke proses_login.php -->
                            <form action="proses_login.php" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase" style="letter-spacing: 0.5px;">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control with-icon" placeholder="Masukkan email terdaftar" required>
                                    </div>
                                </div>
                                
                                <div class="mb-5">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase" style="letter-spacing: 0.5px;">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" class="form-control with-icon" placeholder="Masukkan password Anda" required>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-login w-100 mb-4">
                                    Login Sekarang <i class="fas fa-sign-in-alt ms-2"></i>
                                </button>
                                
                                <p class="text-center text-muted mb-0">
                                    Belum punya akun? <a href="register.php" class="text-success text-decoration-none fw-bold">Daftar di sini</a>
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
