<?php
/**
 * =============================================================
 * ArenaBook - Admin Dashboard
 * =============================================================
 * File    : admin/dashboard.php
 * Desc    : Halaman utama panel kontrol untuk Administrator.
 * =============================================================
 */

require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi Ekstra: Pastikan yang mengakses HANYA ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_msg'] = "Akses ditolak! Halaman ini khusus untuk Administrator.";
    header("Location: ../auth/login.php");
    exit;
}

$nama_admin = $_SESSION['nama'];

// ==========================================
// Ambil Data Statistik untuk Dashboard
// ==========================================
$total_arena = 0;
$total_lapangan = 0;
$total_booking = 0;
$total_pendapatan = 0;

// Query Total Arena (gunakan @ agar tidak memecah UI jika tabel belum ada saat development)
$res_arena = @pg_query($conn, "SELECT COUNT(*) FROM arena");
if ($res_arena) $total_arena = pg_fetch_result($res_arena, 0, 0);

// Query Total Lapangan
$res_lapangan = @pg_query($conn, "SELECT COUNT(*) FROM lapangan");
if ($res_lapangan) $total_lapangan = pg_fetch_result($res_lapangan, 0, 0);

// Query Total Booking & Pendapatan (hanya yang statusnya 'Selesai' atau 'Dibayar')
$res_booking = @pg_query($conn, "SELECT COUNT(*), SUM(total_harga) FROM booking WHERE status IN ('Dibayar', 'Selesai')");
if ($res_booking) {
    $row = pg_fetch_row($res_booking);
    $total_booking = $row[0] ?? 0;
    $total_pendapatan = $row[1] ?? 0;
}

// Ambil 5 booking terbaru
$booking_terbaru = [];
$query_recent = "
    SELECT b.id, b.status, b.total_harga, u.nama as nama_user, l.nama_lapangan 
    FROM booking b
    JOIN users u ON b.user_id = u.id
    JOIN lapangan l ON b.lapangan_id = l.id
    ORDER BY b.id DESC LIMIT 5
";
$res_recent = @pg_query($conn, $query_recent);
if ($res_recent && pg_num_rows($res_recent) > 0) {
    $booking_terbaru = dbFetchAll($res_recent);
}

// Helper badge status
function badgeAdmin($status) {
    switch (strtolower($status)) {
        case 'pending': return 'bg-warning text-dark';
        case 'dibayar': return 'bg-primary';
        case 'selesai': return 'bg-success';
        case 'batal':   return 'bg-danger';
        default:        return 'bg-secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - ArenaBook</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f4f7f6; 
            overflow-x: hidden;
        }
        
        /* Layout CSS untuk Sidebar & Content */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* Sidebar Style */
        .sidebar {
            min-width: 280px;
            max-width: 280px;
            background: #1e293b;
            color: #fff;
            transition: all 0.3s;
            min-height: 100vh;
            z-index: 999;
        }
        .sidebar-header {
            padding: 30px 25px;
            background: #0f172a;
            text-align: center;
        }
        .sidebar ul.components {
            padding: 20px 0;
        }
        .sidebar ul li a {
            padding: 15px 25px;
            font-size: 1rem;
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }
        .sidebar ul li a:hover, .sidebar ul li.active > a {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
            border-left-color: #10b981; /* Emerald Green */
        }
        .sidebar ul li a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        /* Page Content Style */
        .content {
            width: 100%;
            padding: 0;
            min-height: 100vh;
            transition: all 0.3s;
        }
        .top-navbar {
            background: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .main-container {
            padding: 30px;
        }

        /* Admin Dashboard Cards */
        .admin-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
        }
        .icon-box {
            width: 65px;
            height: 65px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 20px;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            overflow: hidden;
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <!-- SIDEBAR -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3 class="fw-bold mb-0 text-white"><i class="fas fa-futbol text-success me-2"></i>ArenaBook</h3>
                <p class="text-muted small mb-0 mt-1">Admin Panel</p>
            </div>
            
            <div class="px-4 py-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center">
                <div class="bg-success rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                    <i class="fas fa-user-shield text-white"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-white"><?= htmlspecialchars($nama_admin) ?></h6>
                    <small class="text-success fw-bold">Administrator</small>
                </div>
            </div>

            <ul class="list-unstyled components">
                <li class="active">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                </li>
                <li>
                    <a href="manage_arena.php"><i class="fas fa-building"></i> Kelola Arena</a>
                </li>
                <li>
                    <a href="manage_booking.php"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
                </li>
                <li class="mt-5">
                    <a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </nav>

        <!-- PAGE CONTENT -->
        <div class="content bg-light">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <h5 class="fw-bold mb-0 text-dark">Dashboard Overview</h5>
                <a href="../index.php" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fas fa-external-link-alt me-1"></i> Lihat Website
                </a>
            </div>

            <!-- Main Container -->
            <div class="main-container">
                
                <h3 class="fw-bold mb-4 text-dark">Ringkasan Sistem</h3>
                
                <!-- Statistik Cards -->
                <div class="row g-4 mb-5">
                    <!-- Total Pendapatan -->
                    <div class="col-xl-3 col-md-6">
                        <div class="admin-card border-bottom border-success border-4">
                            <div class="icon-box bg-success bg-opacity-10 text-success">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div>
                                <p class="text-muted small fw-bold mb-1 text-uppercase">Pendapatan</p>
                                <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h4>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Booking -->
                    <div class="col-xl-3 col-md-6">
                        <div class="admin-card border-bottom border-primary border-4">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <p class="text-muted small fw-bold mb-1 text-uppercase">Total Booking</p>
                                <h4 class="fw-bold text-dark mb-0"><?= $total_booking ?> <span class="fs-6 text-muted fw-normal">trx</span></h4>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Arena -->
                    <div class="col-xl-3 col-md-6">
                        <div class="admin-card border-bottom border-warning border-4">
                            <div class="icon-box bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <p class="text-muted small fw-bold mb-1 text-uppercase">Total Arena</p>
                                <h4 class="fw-bold text-dark mb-0"><?= $total_arena ?> <span class="fs-6 text-muted fw-normal">lokasi</span></h4>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Lapangan -->
                    <div class="col-xl-3 col-md-6">
                        <div class="admin-card border-bottom border-info border-4">
                            <div class="icon-box bg-info bg-opacity-10 text-info">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div>
                                <p class="text-muted small fw-bold mb-1 text-uppercase">Total Lapangan</p>
                                <h4 class="fw-bold text-dark mb-0"><?= $total_lapangan ?> <span class="fs-6 text-muted fw-normal">lapangan</span></h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tabel Transaksi Terbaru -->
                <div class="row">
                    <div class="col-12">
                        <div class="table-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0">5 Booking Terbaru</h5>
                                <a href="manage_booking.php" class="btn btn-sm btn-success rounded-pill px-3">Lihat Semua</a>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border-top">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Pelanggan</th>
                                            <th>Lapangan</th>
                                            <th>Total Pembayaran</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($booking_terbaru)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi.</td>
                                        </tr>
                                        <?php else: ?>
                                            <?php foreach($booking_terbaru as $trx): ?>
                                            <tr>
                                                <td class="fw-bold">#<?= str_pad($trx['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                                <td><?= htmlspecialchars($trx['nama_user']) ?></td>
                                                <td><?= htmlspecialchars($trx['nama_lapangan']) ?></td>
                                                <td class="fw-bold text-success">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                                                <td>
                                                    <span class="badge rounded-pill px-3 <?= badgeAdmin($trx['status']) ?>">
                                                        <?= strtoupper($trx['status']) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- End Main Container -->
        </div> <!-- End Content -->
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
