<?php
/**
 * =============================================================
 * ArenaBook - Proses Login
 * =============================================================
 * File    : auth/proses_login.php
 * Desc    : Logika validasi dan autentikasi login
 * =============================================================
 */

require_once '../config/database.php';

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF Token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_msg'] = "Sesi telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.";
        header("Location: login.php");
        exit;
    }

    // Ambil data dari form dan bersihkan (sanitize)
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Validasi input kosong
    if (empty($email) || empty($password)) {
        $_SESSION['error_msg'] = "Email dan password wajib diisi!";
        header("Location: login.php");
        exit;
    }
    
    // Cari user berdasarkan email di database
    $query = "SELECT * FROM users WHERE email = $1";
    $result = @pg_query_params($conn, $query, [$email]);
    
    if ($result && pg_num_rows($result) > 0) {
        $user = pg_fetch_assoc($result);
        
        // Verifikasi password hash (bcrypt)
        if (password_verify($password, $user['password'])) {
            // Password benar, set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit;
        } else {
            // Password salah
            $_SESSION['error_msg'] = "Password yang Anda masukkan salah!";
            header("Location: login.php");
            exit;
        }
    } else {
        // Email tidak ditemukan
        $_SESSION['error_msg'] = "Email tidak terdaftar di sistem kami!";
        header("Location: login.php");
        exit;
    }
} else {
    // Jika diakses langsung tanpa POST, kembalikan ke form login
    header("Location: login.php");
    exit;
}
