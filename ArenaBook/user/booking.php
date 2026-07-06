<?php
/**
 * =============================================================
 * ArenaBook - Form Booking
 * =============================================================
 * File    : user/booking.php
 * Desc    : Halaman form untuk melakukan booking lapangan
 * =============================================================
 */

require_once '../config/database.php';

// Proteksi halaman, harus login
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil ID lapangan dari URL
$lapangan_id = isset($_GET['lapangan_id']) ? (int)$_GET['lapangan_id'] : 0;

if ($lapangan_id <= 0) {
    header("Location: " . BASE_URL . "/arena.php");
    exit;
}

$lapangan = null;
$arena = null;

// Query ambil data lapangan & arena
$query = "SELECT l.*, a.nama_arena, a.alamat, a.jam_buka, a.jam_tutup 
          FROM lapangan l
          JOIN arena a ON l.arena_id = a.id
          WHERE l.id = $1";
$res = @pg_query_params($conn, $query, [$lapangan_id]);

if ($res && pg_num_rows($res) > 0) {
    $lapangan = pg_fetch_assoc($res);
    $arena = [
        'nama_arena' => $lapangan['nama_arena'],
        'alamat' => $lapangan['alamat'],
        'jam_buka' => $lapangan['jam_buka'],
        'jam_tutup' => $lapangan['jam_tutup']
    ];
}

// Jika lapangan tidak ditemukan di database, redirect ke daftar arena
if (!$lapangan) {
    header("Location: " . BASE_URL . "/arena.php");
    exit;
}

// Proses POST Booking
$msg = '';
$msg_type = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF Token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = "Sesi telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.";
        $msg_type = "danger";
    } else {
        $tanggal_main = trim($_POST['tanggal_main'] ?? '');
        $jam_mulai    = trim($_POST['jam_mulai'] ?? '');
        $durasi       = (int)($_POST['durasi'] ?? 1);

        if (empty($tanggal_main) || empty($jam_mulai) || $durasi < 1) {
            $msg = 'Semua field wajib diisi dengan benar!';
            $msg_type = 'danger';
        } else {
            // Hitung total harga
            $total_harga = $durasi * $lapangan['harga_per_jam'];

            // Cek jadwal bentrok
            // (Asumsi sederhana: tidak boleh ada status Pending/Dibayar/Selesai di jam yang tumpang tindih)
            // Ini versi disederhanakan: cek exact tanggal & jam mulai saja untuk demo
            $q_cek = "SELECT id FROM booking 
                      WHERE lapangan_id = $1 
                        AND tanggal_main = $2 
                        AND jam_mulai = $3 
                        AND status != 'Batal'";
            $r_cek = @pg_query_params($conn, $q_cek, [$lapangan_id, $tanggal_main, $jam_mulai]);

            if ($r_cek && pg_num_rows($r_cek) > 0) {
                $msg = 'Maaf, lapangan ini sudah di-booking pada tanggal dan jam tersebut. Silakan pilih waktu lain.';
                $msg_type = 'warning';
            } else {
                // Insert booking
                $q_ins = "INSERT INTO booking (user_id, lapangan_id, tanggal_main, jam_mulai, durasi, total_harga, status) 
                          VALUES ($1, $2, $3, $4, $5, $6, 'Pending') RETURNING id";
                $r_ins = @pg_query_params($conn, $q_ins, [
                    $user_id, $lapangan_id, $tanggal_main, $jam_mulai, $durasi, $total_harga
                ]);

                if ($r_ins) {
                    $row = pg_fetch_assoc($r_ins);
                    $new_booking_id = $row['id'];
                    $msg = "Booking berhasil dibuat! Menunggu pembayaran.";
                    $msg_type = 'success';
                    // Redirect ke riwayat
                    header("refresh:2;url=riwayat.php"); // auto redirect setelah 2 detik
                } else {
                    $msg = 'Terjadi kesalahan sistem. Coba lagi nanti. ' . pg_last_error($conn);
                    $msg_type = 'danger';
                }
            }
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .page-header { background: #198754; color: white; padding: 40px 0; margin-bottom: 40px; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .info-box { background: #e8f5e9; border-radius: 10px; padding: 15px; margin-bottom: 20px; }
        .price-tag { font-size: 1.5rem; font-weight: 700; color: #198754; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include '../includes/navbar.php'; ?>

    <div class="page-header text-center">
        <h2 class="fw-bold mb-0">Form Pemesanan Lapangan</h2>
    </div>

    <div class="container flex-grow-1 mb-5">
        <div class="row justify-content-center">
            
            <!-- Detail Informasi -->
            <div class="col-lg-4 mb-4">
                <div class="card card-custom p-4 h-100">
                    <h5 class="fw-bold border-bottom pb-3 mb-4">Ringkasan Pesanan</h5>
                    
                    <div class="mb-4">
                        <small class="text-muted text-uppercase fw-semibold">Arena</small>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($arena['nama_arena']) ?></h6>
                        <p class="small text-secondary mb-0"><i class="fas fa-map-marker-alt me-1 text-danger"></i> <?= htmlspecialchars($arena['alamat']) ?></p>
                    </div>

                    <div class="mb-4">
                        <small class="text-muted text-uppercase fw-semibold">Lapangan</small>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($lapangan['nama_lapangan']) ?></h6>
                        <span class="badge bg-success bg-opacity-25 text-success rounded-pill px-2 py-1"><?= htmlspecialchars($lapangan['jenis_lapangan']) ?></span>
                    </div>

                    <div class="info-box d-flex justify-content-between align-items-center mt-auto">
                        <span class="text-dark fw-semibold">Harga per Jam</span>
                        <span class="price-tag">Rp <?= number_format($lapangan['harga_per_jam'], 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- Form Booking -->
            <div class="col-lg-7">
                <div class="card card-custom p-4 p-md-5">
                    
                    <?php if($msg): ?>
                    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show rounded-3" role="alert">
                        <?= htmlspecialchars($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST" id="bookingForm">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        <h5 class="fw-bold mb-4">Pilih Jadwal Bermain</h5>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Bermain</label>
                                <input type="date" name="tanggal_main" class="form-control bg-light" required min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Mulai</label>
                                <input type="time" name="jam_mulai" class="form-control bg-light" required>
                                <small class="text-muted">Operasional: <?= substr($arena['jam_buka'],0,5) ?> - <?= substr($arena['jam_tutup'],0,5) ?></small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Durasi Bermain (Jam)</label>
                            <select name="durasi" id="durasi" class="form-select bg-light" required onchange="calcTotal()">
                                <option value="1">1 Jam</option>
                                <option value="2">2 Jam</option>
                                <option value="3">3 Jam</option>
                                <option value="4">4 Jam</option>
                                <option value="5">5 Jam</option>
                            </select>
                        </div>

                        <hr class="my-4 border-secondary border-opacity-25">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-5 fw-semibold">Total Harga:</span>
                            <span class="fs-3 fw-bold text-success" id="displayTotal">Rp <?= number_format($lapangan['harga_per_jam'], 0, ',', '.') ?></span>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= BASE_URL ?>/detail_arena.php?id=<?= isset($lapangan['arena_id']) ? $lapangan['arena_id'] : 1 ?>" class="btn btn-light px-4 me-md-2">Batal</a>
                            <button type="submit" class="btn btn-success fw-bold px-5">Konfirmasi Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Hapus duplikat body/html tag di sini yang sebelumnya ada -->

    <?php include '../includes/footer.php'; ?>

    <script>
        // Kalkulasi dinamis total harga via JS
        const hargaPerJam = <?= $lapangan['harga_per_jam'] ?>;
        
        function calcTotal() {
            const durasi = parseInt(document.getElementById('durasi').value);
            const total = durasi * hargaPerJam;
            // Format Rupiah
            const formatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(total);
            document.getElementById('displayTotal').innerText = formatted;
        }
    </script>
</body>
</html>
