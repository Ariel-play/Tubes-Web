<?php
/**
 * =============================================================
 * ArenaBook - Admin Dashboard
 * =============================================================
 * File    : admin/dashboard.php
 * Desc    : Halaman ringkasan statistik untuk Admin
 * =============================================================
 */

require_once '../config/database.php';

// Proteksi akses hanya admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$nama_admin = $_SESSION['nama'];

// ==========================================
// Ambil Statistik (Read)
// ==========================================
$total_arena = 0;
$total_lapangan = 0;
$total_booking = 0;
$total_pendapatan = 0;
$total_user = 0;

$res1 = @pg_query($conn, "SELECT COUNT(*) as count FROM arena");
if ($res1) $total_arena = (int)pg_fetch_assoc($res1)['count'];

$res2 = @pg_query($conn, "SELECT COUNT(*) as count FROM lapangan");
if ($res2) $total_lapangan = (int)pg_fetch_assoc($res2)['count'];

$res3 = @pg_query($conn, "SELECT COUNT(*) as count, SUM(total_harga) as sum FROM booking WHERE status != 'Batal'");
if ($res3) {
    $row = pg_fetch_assoc($res3);
    $total_booking = (int)$row['count'];
    $total_pendapatan = (float)$row['sum'];
}

$res4 = @pg_query($conn, "SELECT COUNT(*) as count FROM users");
if ($res4) $total_user = (int)pg_fetch_assoc($res4)['count'];

// 5 Booking Terakhir (Read)
$recent_bookings = [];
$query_recent = "SELECT b.*, u.nama as nama_user, l.nama_lapangan 
                 FROM booking b 
                 JOIN users u ON b.user_id = u.id 
                 JOIN lapangan l ON b.lapangan_id = l.id 
                 ORDER BY b.id DESC LIMIT 5";
$res_recent = @pg_query($conn, $query_recent);
if ($res_recent && pg_num_rows($res_recent) > 0) {
    $recent_bookings = dbFetchAll($res_recent);
}

// Set active page untuk sidebar
$active_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ArenaBook</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        .content {
            width: 100%;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-container {
            padding: 2rem;
            flex-grow: 1;
        }
        
        /* Header */
        .header-title {
            font-weight: 700;
            color: #198754;
        }
        .header-subtitle {
            color: #6c757d;
        }
        .admin-profile {
            text-align: right;
        }
        .admin-profile h6 {
            margin-bottom: 0;
            font-weight: 600;
            color: #333;
        }
        .admin-profile small {
            color: #6c757d;
        }

        /* Stat Cards */
        .stat-card {
            background: #fff;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            border: none;
            transition: all 0.3s ease;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #198754;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 1.25rem;
            flex-shrink: 0;
        }
        .stat-details h3 {
            font-weight: 800;
            margin-bottom: 0;
            color: #212529;
            font-size: 1.8rem;
        }
        .stat-details span {
            color: #6c757d;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Quick Menu */
        .quick-menu-section {
            margin-top: 2rem;
            margin-bottom: 2.5rem;
        }
        .quick-menu-section h5 {
            font-weight: 700;
            color: #212529;
            margin-bottom: 1.25rem;
        }
        .btn-quick {
            background: #fff;
            border-radius: 1rem;
            padding: 1.5rem 1rem;
            font-weight: 600;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            color: #495057;
            border: 1px solid rgba(0,0,0,0.05);
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            height: 100%;
            text-align: center;
        }
        .btn-quick i {
            font-size: 1.8rem;
            color: #198754;
            transition: all 0.3s ease;
        }
        .btn-quick:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(25, 135, 84, 0.15);
            border-color: #198754;
            color: #198754;
        }

        /* Table Card */
        .table-card {
            background: #fff;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 2rem;
        }
        .table-card h5 {
            font-weight: 700;
            color: #212529;
            margin-bottom: 1.5rem;
        }
        .table-hover tbody tr {
            transition: all 0.2s ease;
        }
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
        .badge {
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 1.5rem;
            color: #adb5bd;
            font-size: 0.9rem;
            margin-top: auto;
        }

        /* Responsive Settings */
        @media (max-width: 991.98px) {
            .stat-card {
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Include Sidebar Component -->
        <?php include '../includes/admin_sidebar.php'; ?>

        <!-- Content -->
        <div class="content">
            <!-- Main Container -->
            <div class="main-container">
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h2 class="header-title mb-1">Dashboard Admin</h2>
                        <p class="header-subtitle mb-0">Kelola seluruh data ArenaBook dengan mudah.</p>
                    </div>
                    <div class="admin-profile text-end">
                        <h6 class="mb-0">Halo, <?= htmlspecialchars($nama_admin) ?> 👋</h6>
                        <small>Administrator</small>
                    </div>
                </div>

                <!-- Statistics Section -->
                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="bi bi-building"></i></div>
                            <div class="stat-details">
                                <h3><?= $total_arena ?></h3>
                                <span>Total Arena</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="bi bi-layers"></i></div>
                            <div class="stat-details">
                                <h3><?= $total_lapangan ?></h3>
                                <span>Total Lapangan</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                            <div class="stat-details">
                                <h3><?= $total_booking ?></h3>
                                <span>Total Booking</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="bi bi-people"></i></div>
                            <div class="stat-details">
                                <h3><?= $total_user ?></h3>
                                <span>Total User</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Menu Section -->
                <div class="quick-menu-section">
                    <h5>Menu Cepat</h5>
                    <div class="row g-3">
                        <div class="col-6 col-md-4 col-lg">
                            <a href="manage_arena.php" class="btn-quick">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Arena</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-lg">
                            <a href="manage_arena.php" class="btn-quick">
                                <i class="bi bi-building-gear"></i>
                                <span>Kelola Arena</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-lg">
                            <a href="manage_lapangan.php" class="btn-quick">
                                <i class="bi bi-layers"></i>
                                <span>Kelola Lapangan</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-lg">
                            <a href="manage_booking.php" class="btn-quick">
                                <i class="bi bi-calendar2-check"></i>
                                <span>Kelola Booking</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-lg">
                            <a href="manage_user.php" class="btn-quick">
                                <i class="bi bi-person-gear"></i>
                                <span>Kelola User</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Bookings Section -->
                <div class="table-card">
                    <h5>Booking Terbaru</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Nama User</th>
                                    <th class="border-0">Arena</th>
                                    <th class="border-0">Tanggal</th>
                                    <th class="border-0">Status</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <?php if(empty($recent_bookings)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data booking.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($recent_bookings as $b): 
                                        $statusStr = strtolower($b['status']);
                                        $badgeBg = '#6c757d';
                                        $badgeColor = '#fff';
                                        
                                        if ($statusStr == 'pending') {
                                            $badgeBg = '#ffc107'; // kuning
                                            $badgeColor = '#000';
                                        } elseif ($statusStr == 'dibayar') {
                                            $badgeBg = '#0d6efd'; // biru
                                        } elseif ($statusStr == 'selesai') {
                                            $badgeBg = '#198754'; // hijau
                                        } elseif ($statusStr == 'batal') {
                                            $badgeBg = '#dc3545'; // merah
                                        }
                                    ?>
                                    <tr>
                                        <td class="fw-medium text-dark"><?= htmlspecialchars($b['nama_user']) ?></td>
                                        <td class="text-secondary"><?= htmlspecialchars($b['nama_lapangan']) ?></td>
                                        <td class="text-secondary"><?= date('d M Y', strtotime($b['tanggal_main'])) ?></td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-2" style="background-color: <?= $badgeBg ?>; color: <?= $badgeColor ?>;">
                                                <?= ucfirst($b['status']) ?>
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

            <!-- Footer -->
            <footer class="footer">
                ArenaBook Admin Panel &copy; 2026
            </footer>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
