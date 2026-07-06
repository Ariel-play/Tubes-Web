<?php
/**
 * =============================================================
 * ArenaBook - Logout
 * =============================================================
 * File    : auth/logout.php
 * Desc    : Mengakhiri sesi pengguna secara aman, menghapus 
 *           semua data session, lalu redirect ke halaman Login.
 * =============================================================
 */

// 1. Memulai session agar bisa diakses untuk dihancurkan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Kosongkan semua variabel $_SESSION
$_SESSION = array();

// 3. Hapus Cookie Session (Langkah keamanan ekstra)
// Ini memastikan ID sesi di browser pengguna benar-benar mati
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hancurkan session di server
session_destroy();

// 5. Mulai session baru yang bersih HANYA untuk mengirim pesan notifikasi
session_start();
$_SESSION['success_msg'] = "Anda telah berhasil logout. Sampai jumpa lagi!";

// 6. Redirect kembali ke halaman Login (atau bisa ke index.php)
header("Location: login.php");
exit;
