<?php
/**
 * =============================================================
 * ArenaBook - Riwayat Booking
 * =============================================================
 * File    : user/riwayat.php
 * Desc    : Halaman menampilkan daftar riwayat pemesanan lapangan 
 *           milik user yang sedang login.
 * =============================================================
 */

require_once '../config/database.php';

// Pastikan session berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi Halaman: Wajib login sebagai 'user'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error_msg'] = "Silakan login terlebih dahulu untuk melihat riwayat.";
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$riwayat = [];
$is_dummy = false;

// Query mengambil data booking yang di-JOIN dengan tabel lapangan dan arena
$query = "
    SELECT b.*, l.nama_lapangan, a.nama_arena 
    FROM booking b
    JOIN lapangan l ON b.lapangan_id = l.id
    JOIN arena a ON l.arena_id = a.id
    WHERE b.user_id = $1
    ORDER BY b.id DESC
";

$result = @pg_query_params($conn, $query, [$user_id]);

if ($result && pg_num_rows($result) > 0) {
    $riwayat = dbFetchAll($result);
} else {
    // Jika tidak ada data atau tabel belum terstruktur di DB, gunakan Data Dummy untuk tampilan
    $is_dummy = true;
    
    // Kita cek dulu apakah error karena tabel beneran belum ada, atau memang kosong
    $check_error = pg_last_error($conn);
    if(empty($check_error)) {
        // Artinya tabel ada tapi data kosong, jadi jangan tampilkan dummy
        $riwayat = [];
        $is_dummy = false; 
    } else {
        // Tampilkan dummy karena tabel belum ada (masa development)
        $riwayat = [
            [
                'id' => 1002,
                'nama_arena' => 'Arena Sport Center (Dummy)',
                'nama_lapangan' => 'Lapangan Futsal A (Vinyl)',
                'tanggal_main' => date('Y-m-d', strtotime('+2 days')),
                'jam_mulai' => '19:00',
                'durasi' => 2,
                'total_harga' => 300000,
                'status' => 'Pending',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => 1001,
                'nama_arena' => 'Arena Sport Center (Dummy)',
                'nama_lapangan' => 'Lapangan Bulutangkis 1',
                'tanggal_main' => date('Y-m-d', strtotime('-1 days')),
                'jam_mulai' => '15:00',
                'durasi' => 1,
                'total_harga' => 80000,
                'status' => 'Selesai',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
            ]
        ];
    }
}

// Fungsi helper untuk menentukan warna badge status
function getStatusBadgeClass($status) {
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
    <title>Riwayat Booking - ArenaBook</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        
        .page-header {
            background-color: white;
            padding: 40px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }
        
        .history-card {
            background: white;
            border-radius: 15px;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            transition: all 0.3s;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .history-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transform: translateY(-3px);
        }
        
        .card-header-custom {
            background-color: #f8f9fa;
            border-bottom: 1px dashed #dee2e6;
            padding: 15px 25px;
        }
        
        .card-body-custom {
            padding: 25px;
        }
        
        .info-label {
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .status-badge {
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        /* Tombol Bayar */
        .btn-bayar {
            background-color: #198754;
            color: white;
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
        }
        .btn-bayar:hover {
            background-color: #146c43;
            color: white;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <?php include '../includes/navbar.php'; ?>

    <!-- Header -->
    <div class="page-header shadow-sm">
        <div class="container">
            <h3 class="fw-bold mb-1">Riwayat Booking</h3>
            <p class="text-muted mb-0">Kelola dan pantau status penyewaan lapangan Anda.</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container flex-grow-1 mb-5">
        
        <!-- Pesan Sukses jika baru selesai booking -->
        <?php if(isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($_SESSION['success_msg']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_msg']); ?>
        <?php endif; ?>

        <?php if($is_dummy): ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
                <i class="fas fa-info-circle me-2"></i> Menampilkan Data Dummy karena tabel database belum disiapkan.
            </div>
        <?php endif; ?>

        <?php if(empty($riwayat)): ?>
            <!-- Tampilan Kosong -->
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-light">
                <i class="fas fa-clipboard-list text-muted mb-3 opacity-50" style="font-size: 4rem;"></i>
                <h4 class="fw-bold text-dark">Belum Ada Riwayat</h4>
                <p class="text-muted">Anda belum pernah melakukan booking lapangan sama sekali.</p>
                <a href="../arena.php" class="btn btn-success fw-bold rounded-pill px-4 mt-2">Cari Lapangan Sekarang</a>
            </div>
        <?php else: ?>
            
            <!-- Looping Data Riwayat -->
            <div class="row">
                <?php foreach($riwayat as $item): ?>
                <div class="col-12">
                    <div class="history-card">
                        
                        <!-- Header Card -->
                        <div class="card-header-custom d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small fw-semibold me-2">Order ID: #<?= str_pad($item['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                <span class="text-muted small"><i class="fas fa-clock me-1"></i> Dibuat: <?= date('d M Y H:i', strtotime($item['created_at'] ?? 'now')) ?></span>
                            </div>
                            <span class="badge status-badge <?= getStatusBadgeClass($item['status']) ?>">
                                <?= strtoupper($item['status']) ?>
                            </span>
                        </div>
                        
                        <!-- Body Card -->
                        <div class="card-body-custom">
                            <div class="row align-items-center">
                                
                                <div class="col-md-5 mb-3 mb-md-0">
                                    <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($item['nama_lapangan']) ?></h5>
                                    <p class="text-muted mb-0"><i class="fas fa-building me-2"></i><?= htmlspecialchars($item['nama_arena']) ?></p>
                                </div>
                                
                                <div class="col-md-4 mb-3 mb-md-0 border-start ps-md-4">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="info-label">Tanggal Main</div>
                                            <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($item['tanggal_main'])) ?></div>
                                        </div>
                                        <div class="col-6">
                                            <div class="info-label">Jam & Durasi</div>
                                            <div class="fw-semibold text-dark"><?= substr($item['jam_mulai'], 0, 5) ?> (<?= $item['durasi'] ?> Jam)</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 text-md-end border-start ps-md-4">
                                    <div class="info-label">Total Pembayaran</div>
                                    <div class="fs-4 fw-bold text-success mb-2">Rp <?= number_format($item['total_harga'], 0, ',', '.') ?></div>
                                    
                                    <!-- Jika Status masih Pending, tampilkan tombol aksi (Contoh) -->
                                    <?php if(strtolower($item['status']) === 'pending'): ?>
                                        <button class="btn btn-sm btn-bayar w-100" onclick="alert('Fitur Payment Gateway (Midtrans/Xendit) akan diproses oleh Admin.')">
                                            Cara Bayar <i class="fas fa-chevron-right ms-1"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
        <?php endif; ?>

    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
</body>
</html>
