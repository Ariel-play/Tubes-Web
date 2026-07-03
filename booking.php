<?php
/**
 * =============================================================
 * ArenaBook - Form Booking Lapangan
 * =============================================================
 * File    : user/booking.php
 * Desc    : Halaman form pemesanan lapangan (pilih tanggal, jam, durasi).
 *           Termasuk backend logic (POST) di dalam file yang sama.
 * =============================================================
 */

require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_msg'] = "Silakan login terlebih dahulu untuk melakukan booking.";
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$lapangan_id = isset($_GET['lapangan_id']) ? (int)$_GET['lapangan_id'] : 0;

$lapangan = null;
$is_dummy = false;
$error_msg = '';
$success_msg = '';

// Ambil data lapangan beserta nama arenanya
if ($lapangan_id > 0) {
    $query_lap = "SELECT l.*, a.nama_arena, a.alamat 
                  FROM lapangan l 
                  JOIN arena a ON l.arena_id = a.id 
                  WHERE l.id = $1";
    $result_lap = @pg_query_params($conn, $query_lap, [$lapangan_id]);
    
    if ($result_lap && pg_num_rows($result_lap) > 0) {
        $lapangan = pg_fetch_assoc($result_lap);
    }
}

// Fallback dummy jika data database kosong (untuk visual development)
if (!$lapangan) {
    $is_dummy = true;
    $lapangan = [
        'id' => $lapangan_id > 0 ? $lapangan_id : 1,
        'nama_lapangan' => 'Lapangan Futsal Sintetis (Preview)',
        'jenis_lapangan' => 'Futsal',
        'harga_per_jam' => 150000,
        'nama_arena' => 'Arena Sport Center (Preview)',
        'alamat' => 'Jl. Jenderal Sudirman No. 1, Jakarta'
    ];
}

// ==========================================
// Proses Submit Form Booking
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    
    $tanggal_main = trim($_POST['tanggal_main'] ?? '');
    $jam_mulai    = trim($_POST['jam_mulai'] ?? '');
    $durasi       = isset($_POST['durasi']) ? (int)$_POST['durasi'] : 1;
    
    if (empty($tanggal_main) || empty($jam_mulai) || $durasi < 1) {
        $error_msg = "Harap lengkapi tanggal, jam main, dan durasi.";
    } else {
        // Kalkulasi Total Harga
        $total_harga = $durasi * $lapangan['harga_per_jam'];
        
        // Asumsi format tabel booking:
        // id, user_id, lapangan_id, tanggal_main, jam_mulai, durasi, total_harga, status, created_at
        
        $query_insert = "INSERT INTO booking 
                        (user_id, lapangan_id, tanggal_main, jam_mulai, durasi, total_harga, status) 
                        VALUES ($1, $2, $3, $4, $5, $6, 'Pending')";
                        
        $result_insert = @pg_query_params($conn, $query_insert, [
            $user_id, $lapangan['id'], $tanggal_main, $jam_mulai, $durasi, $total_harga
        ]);
        
        if ($result_insert) {
            // Jika berhasil, arahkan ke riwayat booking
            $_SESSION['success_msg'] = "Booking berhasil dibuat! Silakan segera lakukan pembayaran.";
            header("Location: riwayat.php");
            exit;
        } else {
            $error_msg = "Gagal memproses booking. Mungkin jadwal bentrok atau tabel database belum siap.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Lapangan - ArenaBook</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        
        /* Header Banner Singkat */
        .page-header {
            background: linear-gradient(135deg, rgba(20, 108, 67, 0.9) 0%, rgba(32, 201, 151, 0.9) 100%);
            padding: 40px 0 80px; /* Padding bawah dibuat besar agar card bisa overlapping */
            color: white;
        }
        
        /* Card Form Booking yang melayang */
        .booking-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            margin-top: -60px;
            position: relative;
            z-index: 10;
            overflow: hidden;
            border: none;
        }
        
        .info-panel {
            background-color: #f8f9fa;
            border-right: 1px solid #eee;
            padding: 40px;
            height: 100%;
        }
        
        .form-panel {
            padding: 40px;
        }

        .price-badge {
            background-color: #e8f5e9;
            color: #198754;
            padding: 10px 20px;
            border-radius: 12px;
            display: inline-block;
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        .form-control, .form-select {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
            border-color: #198754;
        }
        
        .btn-submit {
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(25, 135, 84, 0.3);
        }
        
        /* Total Harga Box */
        .total-box {
            background: #212529;
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <?php include '../includes/navbar.php'; ?>

    <!-- Header -->
    <div class="page-header text-center">
        <div class="container">
            <h2 class="fw-bold mb-2">Form Pemesanan Lapangan</h2>
            <p class="opacity-75 mb-0">Lengkapi detail jadwal permainan Anda di bawah ini</p>
        </div>
    </div>

    <!-- Booking Content -->
    <div class="container mb-5 flex-grow-1">
        
        <?php if(!empty($error_msg)): ?>
            <div class="alert alert-danger shadow-sm border-0 rounded-3 mb-4 mt-3">
                <i class="fas fa-exclamation-triangle me-2"></i> <?= htmlspecialchars($error_msg) ?>
            </div>
        <?php endif; ?>

        <div class="card booking-card">
            <div class="row g-0">
                
                <!-- Left Panel: Informasi Lapangan -->
                <div class="col-md-5 info-panel d-none d-md-block">
                    <span class="badge bg-success px-3 py-2 rounded-pill mb-3">Detail Lapangan</span>
                    <h3 class="fw-bold text-dark mb-1"><?= htmlspecialchars($lapangan['nama_lapangan']) ?></h3>
                    <p class="text-muted fw-semibold mb-4"><i class="fas fa-building me-2"></i> <?= htmlspecialchars($lapangan['nama_arena']) ?></p>
                    
                    <p class="text-secondary small mb-4">
                        <i class="fas fa-map-marker-alt me-2 text-danger"></i><?= htmlspecialchars($lapangan['alamat']) ?>
                    </p>
                    
                    <div class="price-badge mb-4">
                        Rp <?= number_format($lapangan['harga_per_jam'], 0, ',', '.') ?> <span class="fs-6 text-secondary fw-normal">/ jam</span>
                    </div>
                    
                    <hr class="mb-4">
                    
                    <h6 class="fw-bold mb-3">Syarat & Ketentuan:</h6>
                    <ul class="text-secondary small" style="line-height: 1.8; padding-left: 15px;">
                        <li>Booking yang sudah dibayar tidak dapat dibatalkan.</li>
                        <li>Harap datang 15 menit sebelum jadwal dimulai.</li>
                        <li>Dilarang merokok di area lapangan.</li>
                        <li>Wajib menggunakan sepatu olahraga khusus.</li>
                    </ul>
                </div>
                
                <!-- Right Panel: Form Input -->
                <div class="col-md-7 form-panel">
                    <h4 class="fw-bold mb-4 border-bottom pb-3">Pilih Jadwal Main</h4>
                    
                    <form action="" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Pilih Tanggal</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-success"></i></span>
                                <!-- Minimal hari ini -->
                                <input type="date" name="tanggal_main" class="form-control" required min="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Jam Mulai</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-clock text-success"></i></span>
                                    <input type="time" name="jam_mulai" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Durasi Main</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-stopwatch text-success"></i></span>
                                    <select name="durasi" id="durasiSelect" class="form-select" required onchange="hitungTotal()">
                                        <option value="1">1 Jam</option>
                                        <option value="2">2 Jam</option>
                                        <option value="3">3 Jam</option>
                                        <option value="4">4 Jam</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Box Kalkulasi Harga Live -->
                        <div class="total-box d-flex justify-content-between align-items-center">
                            <div>
                                <span class="d-block text-secondary small">Total Pembayaran</span>
                                <span class="fs-3 fw-bold text-success" id="labelTotal">Rp <?= number_format($lapangan['harga_per_jam'], 0, ',', '.') ?></span>
                            </div>
                            <i class="fas fa-wallet fa-2x text-secondary opacity-50"></i>
                        </div>
                        
                        <button type="submit" name="submit_booking" class="btn btn-success btn-submit w-100 mt-4">
                            Buat Pesanan Sekarang <i class="fas fa-check-circle ms-2"></i>
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>

    <!-- Script Javascript untuk menghitung harga live -->
    <script>
        const hargaPerJam = <?= (int)$lapangan['harga_per_jam'] ?>;
        
        function hitungTotal() {
            const durasi = document.getElementById('durasiSelect').value;
            const total = durasi * hargaPerJam;
            // Format to Rupiah
            const formatter = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            });
            document.getElementById('labelTotal').innerText = formatter.format(total);
        }
    </script>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
</body>
</html>
