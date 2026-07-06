<?php

/**
 * =============================================================
 * ArenaBook - Database Configuration
 * =============================================================
 * File    : config/database.php
 * Desc    : Konfigurasi koneksi ke PostgreSQL via Supabase
 *           menggunakan ekstensi pg_connect() native PHP.
 * Author  : ArenaBook Dev Team
 * Version : 1.1.0
 * =============================================================
 */

// ---------------------------------------------------------------
// Inisialisasi Session (Harus paling awal)
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------------
// Deteksi Base URL Otomatis (Portable untuk XAMPP & Hosting)
// ---------------------------------------------------------------
// Di XAMPP lokal: BASE_URL = "/ArenaBook"
// Di hosting (root domain): BASE_URL = ""
// ---------------------------------------------------------------

if (!defined('BASE_URL')) {
    // Deteksi base path dari lokasi file config ini
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $configDir = str_replace('\\', '/', __DIR__);
    $docRoot   = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

    // Hitung base path relatif terhadap document root
    $projectRoot = str_replace($docRoot, '', str_replace('\\', '/', dirname($configDir)));

    // Pastikan tidak ada trailing slash
    $projectRoot = rtrim($projectRoot, '/');

    define('BASE_URL', $projectRoot);
}

// ---------------------------------------------------------------
// Konfigurasi Koneksi Supabase PostgreSQL
// ---------------------------------------------------------------
// Ganti nilai-nilai di bawah ini dengan kredensial Supabase Anda.
// Kredensial dapat ditemukan di:
// Supabase Dashboard > Project Settings > Database > Connection String
// ---------------------------------------------------------------

define('DB_HOST', 'aws-0-ap-northeast-1.pooler.supabase.com');
define('DB_PORT', '5432');
define('DB_NAME', 'postgres');
define('DB_USER', 'postgres.xwqqwxomhenyblgzkizv');
define('DB_PASSWORD', 'Arenabooktubes'); // password database Supabase
define('DB_SSLMODE', 'require');                              // SSL wajib untuk Supabase

// ---------------------------------------------------------------
// Fungsi Koneksi Database
// ---------------------------------------------------------------

function getConnection()
{
    $connectionString = sprintf(
        "host=%s port=%s dbname=%s user=%s password=%s sslmode=%s",
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_USER,
        DB_PASSWORD,
        DB_SSLMODE
    );

    $conn = pg_connect($connectionString);

    if (!$conn) {
        die(json_encode([
            'status'  => 'error',
            'message' => 'Koneksi ke database gagal. Periksa konfigurasi database Anda.'
        ]));
    }

    pg_query($conn, "SET client_encoding TO 'UTF8'");

    return $conn;
}

// ---------------------------------------------------------------
// Fungsi Helper: Eksekusi Query (Prepared Statement)
// ---------------------------------------------------------------

function dbQuery($conn, $query, $params = [])
{
    if (empty($params)) {
        $result = pg_query($conn, $query);
    } else {
        $result = pg_query_params($conn, $query, $params);
    }

    if ($result === false) {
        error_log('[ArenaBook DB Error] ' . pg_last_error($conn) . ' | Query: ' . $query);
    }

    return $result;
}

// ---------------------------------------------------------------
// Fungsi Helper: Ambil Satu Baris Data
// ---------------------------------------------------------------

function dbFetchOne($result)
{
    if ($result && pg_num_rows($result) > 0) {
        return pg_fetch_assoc($result);
    }
    return null;
}

// ---------------------------------------------------------------
// Fungsi Helper: Ambil Semua Baris Data
// ---------------------------------------------------------------

function dbFetchAll($result)
{
    $rows = [];
    if ($result && pg_num_rows($result) > 0) {
        while ($row = pg_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

// ---------------------------------------------------------------
// Fungsi Helper: Tutup Koneksi Database
// ---------------------------------------------------------------

function dbClose($conn)
{
    if ($conn) {
        pg_close($conn);
    }
}

// ---------------------------------------------------------------
// Fungsi Helper: Escape String
// ---------------------------------------------------------------

function dbEscape($conn, $string)
{
    return pg_escape_string($conn, $string);
}

// ---------------------------------------------------------------
// Fungsi Helper: Jumlah Baris
// ---------------------------------------------------------------

function dbNumRows($result)
{
    if ($result) {
        return pg_num_rows($result);
    }
    return 0;
}

// ---------------------------------------------------------------
// Fungsi Helper: Pesan Error Terakhir
// ---------------------------------------------------------------

function dbLastError($conn)
{
    return pg_last_error($conn);
}

// ---------------------------------------------------------------
// Fungsi CSRF Token Protection
// ---------------------------------------------------------------

/**
 * Generate CSRF token dan simpan di session.
 * Panggil di setiap form: <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
 */
function generateCsrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifikasi CSRF token dari form POST.
 * Panggil di awal proses POST: if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) { ... }
 */
function verifyCsrfToken($token)
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// ---------------------------------------------------------------
// Fungsi Helper: Badge Status Booking (Reusable)
// ---------------------------------------------------------------

if (!function_exists('getBookingBadgeClass')) {
    function getBookingBadgeClass($status)
    {
        switch (strtolower($status)) {
            case 'pending': return 'bg-warning text-dark';
            case 'dibayar': return 'bg-primary';
            case 'selesai': return 'bg-success';
            case 'batal':   return 'bg-danger';
            default:        return 'bg-secondary';
        }
    }
}

// ---------------------------------------------------------------
// Inisialisasi Koneksi Global
// ---------------------------------------------------------------
// Gunakan: global $conn; di file lain yang meng-include file ini.
// ---------------------------------------------------------------

$conn = getConnection();

