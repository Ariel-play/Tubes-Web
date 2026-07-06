<?php
/**
 * =============================================================
 * ArenaBook - Riwayat Booking
 * =============================================================
 * File    : user/riwayat.php
 * Desc    : Menampilkan riwayat transaksi booking spesifik user
 * =============================================================
 */

require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: " . BASE_URL . "/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$bookings = [];

// Ambil riwayat dari DB
$query = "SELECT b.*, l.nama_lapangan, a.nama_arena 
          FROM booking b 
          JOIN lapangan l ON b.lapangan_id = l.id 
          JOIN arena a ON l.arena_id = a.id 
          WHERE b.user_id = $1 
          ORDER BY b.id DESC";

$res = @pg_query_params($conn, $query, [$user_id]);
if ($res && pg_num_rows($res) > 0) {
    $bookings = dbFetchAll($res);
}

// Helper warna status (karena ini khusus user, kita bisa pakai helper yang ada di database.php atau deklarasi if not exist)
if (!function_exists('badgeUser')) {
    function badgeUser($status) {
        switch (strtolower($status)) {
            case 'pending': return 'bg-warning text-dark';
            case 'dibayar': return 'bg-primary';
            case 'selesai': return 'bg-success';
            case 'batal':   return 'bg-danger';
            default:        return 'bg-secondary';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - ArenaBook</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .page-header { background: #198754; color: white; padding: 40px 0; margin-bottom: 40px; }
        .card-history { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); margin-bottom: 20px; transition: 0.3s; }
        .card-history:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include '../includes/navbar.php'; ?>

    <div class="page-header text-center">
        <h2 class="fw-bold mb-0">Riwayat Booking Anda</h2>
    </div>

    <div class="container flex-grow-1 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <?php if (empty($bookings)): ?>
                    <div class="text-center bg-white p-5 rounded-4 shadow-sm border border-light">
                        <i class="fas fa-box-open text-muted mb-4" style="font-size: 4rem; opacity:0.5;"></i>
                        <h4 class="fw-bold text-dark mb-3">Belum Ada Transaksi</h4>
                        <p class="text-secondary mb-4">Anda belum pernah melakukan booking lapangan. Yuk, mulai olahraga sekarang!</p>
                        <a href="<?= BASE_URL ?>/arena.php" class="btn btn-success rounded-pill px-4 fw-bold">Cari Lapangan</a>
                    </div>
                <?php else: ?>
                    
                    <?php foreach($bookings as $b): ?>
                    <div class="card card-history p-4">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8 border-md-end">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge <?= badgeUser($b['status']) ?> rounded-pill px-3 py-2 me-2">
                                        <?= strtoupper($b['status']) ?>
                                    </span>
                                    <small class="text-muted fw-semibold">Order ID: #<?= $b['id'] ?></small>
                                </div>
                                <h5 class="fw-bold text-dark mt-2 mb-1"><?= htmlspecialchars($b['nama_arena']) ?></h5>
                                <p class="text-secondary mb-0"><i class="fas fa-futbol me-2 text-success"></i><?= htmlspecialchars($b['nama_lapangan']) ?></p>
                            </div>
                            
                            <div class="col-md-4 ps-md-4">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Tanggal</span>
                                    <span class="fw-semibold text-dark"><?= date('d M Y', strtotime($b['tanggal_main'])) ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Waktu</span>
                                    <span class="fw-semibold text-dark"><?= substr($b['jam_mulai'],0,5) ?> (<?= $b['durasi'] ?> Jam)</span>
                                </div>
                                <hr class="my-2 border-secondary border-opacity-25">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted small fw-semibold">Total</span>
                                    <span class="fw-bold text-success">Rp <?= number_format($b['total_harga'],0,',','.') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
