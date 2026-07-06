<?php
/**
 * =============================================================
 * ArenaBook - Proses Register
 * =============================================================
 * File    : auth/proses_register.php
 * Desc    : Logika validasi dan insert pendaftaran user baru
 * =============================================================
 */

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF Token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_msg'] = "Sesi telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.";
        header("Location: register.php");
        exit;
    }

    // Ambil data form
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // 1. Validasi Input Kosong
    if (empty($nama) || empty($email) || empty($no_hp) || empty($password)) {
        $_SESSION['error_msg'] = "Semua kolom (Nama, Email, No HP, Password) wajib diisi!";
        header("Location: register.php");
        exit;
    }
    
    // 2. Validasi Format Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_msg'] = "Format email tidak valid!";
        header("Location: register.php");
        exit;
    }
    
    // 3. Validasi Panjang Password Minimal (6 karakter)
    if (strlen($password) < 6) {
        $_SESSION['error_msg'] = "Password harus minimal 6 karakter!";
        header("Location: register.php");
        exit;
    }
    
    // 4. Cek apakah Email sudah terdaftar di database
    $query_cek = "SELECT id FROM users WHERE email = $1";
    $result_cek = @pg_query_params($conn, $query_cek, [$email]);
    
    // Jika result ada dan jumlah baris > 0, artinya email sudah dipakai
    if ($result_cek && pg_num_rows($result_cek) > 0) {
        $_SESSION['error_msg'] = "Email sudah terdaftar! Silakan gunakan email lain atau login.";
        header("Location: register.php");
        exit;
    }
    
    // 5. Hash Password menggunakan algoritma default PHP (Bcrypt)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // 6. Insert Data ke Database 
    // Role diset default ke 'user' langsung di query
    $query_insert = "INSERT INTO users (nama, email, no_hp, password, role) VALUES ($1, $2, $3, $4, 'user')";
    $result_insert = @pg_query_params($conn, $query_insert, [
        $nama, 
        $email, 
        $no_hp,
        $hashed_password
    ]);
    
    // 7. Cek keberhasilan insert
    if ($result_insert) {
        // Registrasi sukses, set session notifikasi dan arahkan ke halaman login
        $_SESSION['success_msg'] = "Registrasi berhasil! Silakan login dengan akun Anda.";
        header("Location: login.php");
        exit;
    } else {
        // Registrasi gagal (masalah server/database)
        $_SESSION['error_msg'] = "Terjadi kesalahan pada server. Silakan coba lagi nanti. " . pg_last_error($conn);
        header("Location: register.php");
        exit;
    }

} else {
    // Jika bukan metode POST (akses URL langsung), kembalikan ke form
    header("Location: register.php");
    exit;
}
