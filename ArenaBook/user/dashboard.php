<?php
/**
 * =============================================================
 * ArenaBook - User Dashboard
 * =============================================================
 * File    : user/dashboard.php
 * Desc    : Halaman utama panel pengguna setelah login
 * =============================================================
 */

require_once '../config/database.php';

// Pastikan session aktif (sekarang ditangani database.php)
// Proteksi halaman, pastikan user login dan role adalah user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: " . BASE_URL . "/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama'];

// Ambil statistik sederhana (Total Booking, Booking Selesai)
$total_booking = 0;
$booking_selesai = 0;

$q_stat = "SELECT status, COUNT(*) as jml FROM booking WHERE user_id = $1 GROUP BY status";
$r_stat = @pg_query_params($conn, $q_stat, [$user_id]);
if ($r_stat) {
    while ($row = pg_fetch_assoc($r_stat)) {
        $total_booking += (int)$row['jml'];
        if (strtolower($row['status']) === 'selesai') {
            $booking_selesai += (int)$row['jml'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - ArenaBook</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .dashboard-header { background: #198754; color: white; padding: 40px 0; margin-bottom: -50px; padding-bottom: 90px; }
        .stat-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-box-stat { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-header">
        <div class="container">
            <h2 class="fw-bold mb-1">Halo, <?= htmlspecialchars($nama_user) ?>! 👋</h2>
            <p class="opacity-75 mb-0">Selamat datang di dashboard akun ArenaBook Anda.</p>
        </div>
    </div>

    <div class="container flex-grow-1 mb-5 position-relative z-1">
        <div class="row g-4 mb-5">
            <!-- Stat 1 -->
            <div class="col-md-4">
                <div class="card stat-card h-100 p-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-box-stat bg-primary bg-opacity-10 text-primary me-3">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0"><?= $total_booking ?></h3>
                            <span class="text-muted small text-uppercase fw-semibold">Total Booking</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Stat 2 -->
            <div class="col-md-4">
                <div class="card stat-card h-100 p-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-box-stat bg-success bg-opacity-10 text-success me-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0"><?= $booking_selesai ?></h3>
                            <span class="text-muted small text-uppercase fw-semibold">Selesai Bermain</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Action -->
            <div class="col-md-4">
                <div class="card stat-card h-100 p-4 bg-success text-white">
                    <h5 class="fw-bold mb-3">Mau Main Lagi?</h5>
                    <p class="opacity-75 small mb-4">Cari lapangan favoritmu sekarang dan ajak teman-temanmu bermain.</p>
                    <a href="<?= BASE_URL ?>/arena.php" class="btn btn-light fw-bold text-success rounded-pill mt-auto">Cari Arena <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>

        <div class="card border-0 rounded-4 shadow-sm p-4">
            <h5 class="fw-bold mb-4">Menu Cepat</h5>
            <div class="d-flex flex-wrap gap-3">
                <a href="<?= BASE_URL ?>/user/riwayat.php" class="btn btn-outline-success px-4 rounded-pill"><i class="fas fa-history me-2"></i>Riwayat Booking</a>
                <a href="<?= BASE_URL ?>/arena.php" class="btn btn-outline-success px-4 rounded-pill"><i class="fas fa-search me-2"></i>Eksplor Lapangan</a>
                <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-outline-danger px-4 rounded-pill"><i class="fas fa-sign-out-alt me-2"></i>Keluar</a>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
