<?php
/**
 * =============================================================
 * ArenaBook - Detail Arena
 * =============================================================
 * File    : detail_arena.php
 * Desc    : Halaman menampilkan informasi detail arena & daftar lapangannya
 * =============================================================
 */

require_once 'config/database.php';

// Pastikan session aktif (untuk cek login saat klik tombol Booking)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil ID arena dari parameter URL
$id_arena = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_arena <= 0) {
    // Redirect ke daftar arena jika ID tidak valid
    header("Location: arena.php");
    exit;
}

$arena = null;
$lapangans = [];

// Query ambil detail arena
$query_arena = "SELECT * FROM arena WHERE id = $1";
$result_arena = @pg_query_params($conn, $query_arena, [$id_arena]);
if ($result_arena && pg_num_rows($result_arena) > 0) {
    $arena = pg_fetch_assoc($result_arena);
    
    // Query ambil daftar lapangan untuk arena ini
    // Asumsi ada tabel 'lapangan' dengan kolom 'arena_id'
    $query_lapangan = "SELECT * FROM lapangan WHERE arena_id = $1 ORDER BY nama_lapangan ASC";
    $result_lapangan = @pg_query_params($conn, $query_lapangan, [$id_arena]);
    if ($result_lapangan) {
        $lapangans = dbFetchAll($result_lapangan);
    }
}

// Fallback ke Dummy Data jika tabel di Database belum ada atau data kosong
// (Ini memastikan halaman tetap cantik saat development)
$is_dummy = false;
if (!$arena) {
    $is_dummy = true;
    $arena = [
        'id' => $id_arena,
        'nama_arena' => 'Arena Sport Center ' . $id_arena,
        'alamat' => 'Jl. Jenderal Sudirman No. ' . $id_arena . '0, Jakarta Pusat, DKI Jakarta',
        'deskripsi' => 'Fasilitas olahraga premium yang menyediakan berbagai lapangan dengan standar internasional. Dilengkapi dengan ruang ganti yang nyaman, tribun penonton, mushola, cafe, dan area parkir luas yang aman.',
        'jam_buka' => '08:00:00',
        'jam_tutup' => '23:00:00',
        'foto_utama' => 'https://images.unsplash.com/photo-1518605368461-1ee7e1617562?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($arena['nama_arena']) ?> - ArenaBook</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8f9fa; 
        }
        
        /* Hero Detail dengan Background Foto Arena */
        .hero-detail {
            height: 450px;
            /* Jika foto kosong, paka fallback linear gradient hijau */
            background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.85) 100%), 
                        url('<?= !empty($arena['foto_utama']) ? htmlspecialchars($arena['foto_utama']) : "https://images.unsplash.com/photo-1518605368461-1ee7e1617562?ixlib=rb-4.0.3&w=1920&q=80" ?>') center/cover no-repeat;
            display: flex;
            align-items: flex-end;
            padding-bottom: 90px;
            color: white;
        }
        
        .title-shadow {
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }

        /* Card Informasi Utama yang melayang (overlapping hero) */
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }
        
        /* Desain Icon Box */
        .icon-box {
            width: 45px;
            height: 45px;
            background-color: #e8f5e9;
            color: #198754;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
            transition: all 0.3s;
        }
        .info-item:hover .icon-box {
            background-color: #198754;
            color: white;
            transform: scale(1.1);
        }

        /* Desain Card Lapangan */
        .lapangan-card {
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            height: 100%;
        }
        .lapangan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(25, 135, 84, 0.12);
            border-color: rgba(25, 135, 84, 0.3);
        }
        
        .facility-pill {
            background-color: #f1f3f5;
            color: #495057;
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        /* Section styling */
        .section-title {
            font-weight: 800;
            color: #212529;
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 4px;
            background-color: #198754;
            bottom: -10px;
            left: 0;
            border-radius: 2px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- 1. Hero Detail Banner -->
    <div class="hero-detail">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <span class="badge bg-success mb-2 px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.9rem;">
                        <i class="fas fa-check-circle me-1"></i> Arena Premium
                    </span>
                    <h1 class="display-4 fw-bold title-shadow mb-2"><?= htmlspecialchars($arena['nama_arena']) ?></h1>
                    <p class="lead title-shadow opacity-75 mb-0">
                        <i class="fas fa-map-marker-alt me-2 text-danger"></i><?= htmlspecialchars($arena['alamat']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Informasi Utama (Floating Card) -->
    <div class="container mb-5">
        <div class="info-card">
            <div class="row g-4">
                
                <!-- Deskripsi -->
                <div class="col-lg-7 border-end-lg pe-lg-4">
                    <h4 class="fw-bold mb-3">Tentang Arena</h4>
                    <p class="text-secondary" style="line-height: 1.8;">
                        <?= nl2br(htmlspecialchars($arena['deskripsi'] ?? 'Deskripsi arena belum tersedia.')) ?>
                    </p>
                    
                    <h5 class="fw-bold mt-4 mb-3">Fasilitas Tersedia</h5>
                    <div>
                        <span class="facility-pill"><i class="fas fa-parking text-success me-2"></i>Parkir Luas</span>
                        <span class="facility-pill"><i class="fas fa-mosque text-success me-2"></i>Mushola</span>
                        <span class="facility-pill"><i class="fas fa-coffee text-success me-2"></i>Kantin / Cafe</span>
                        <span class="facility-pill"><i class="fas fa-wifi text-success me-2"></i>Free Wi-Fi</span>
                        <span class="facility-pill"><i class="fas fa-toilet text-success me-2"></i>Toilet & Ruang Ganti</span>
                    </div>
                </div>
                
                <!-- Info Tambahan -->
                <div class="col-lg-5 ps-lg-4">
                    <h4 class="fw-bold mb-4">Informasi Operasional</h4>
                    
                    <div class="d-flex align-items-center mb-4 info-item">
                        <div class="icon-box me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Jam Operasional</h6>
                            <!-- Format jam 08:00 -->
                            <p class="text-secondary mb-0">
                                Buka: <?= substr($arena['jam_buka'], 0, 5) ?> - Tutup: <?= substr($arena['jam_tutup'], 0, 5) ?>
                            </p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4 info-item">
                        <div class="icon-box me-3">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Customer Service</h6>
                            <p class="text-secondary mb-0">Tersedia di lokasi pada jam operasional</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center info-item">
                        <div class="icon-box me-3">
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Rating</h6>
                            <p class="text-secondary mb-0">4.8 / 5.0 (Sangat Bagus)</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <!-- 3. Daftar Lapangan Tersedia -->
    <div class="container mb-5 flex-grow-1">
        <h3 class="section-title">Daftar Lapangan Tersedia</h3>
        <p class="text-muted mb-4">Pilih lapangan yang sesuai dengan kebutuhan Anda dan klik Booking.</p>
        
        <div class="row g-4 mt-2">
            <?php if(empty($lapangans) && $is_dummy): ?>
                
                <!-- Dummy Lapangan Data -->
                <?php 
                $dummy_lapangans = [
                    ['nama' => 'Lapangan Futsal A (Sintetis)', 'harga' => 150000, 'jenis' => 'Futsal'],
                    ['nama' => 'Lapangan Futsal B (Vinyl)', 'harga' => 180000, 'jenis' => 'Futsal'],
                    ['nama' => 'Lapangan Bulutangkis 1', 'harga' => 80000, 'jenis' => 'Bulutangkis']
                ];
                foreach($dummy_lapangans as $idx => $lap): 
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="lapangan-card p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold mb-0 text-dark"><?= $lap['nama'] ?></h5>
                            <span class="badge bg-success rounded-pill px-3 py-2"><?= $lap['jenis'] ?></span>
                        </div>
                        <p class="text-secondary mb-4 flex-grow-1">
                            <i class="fas fa-info-circle me-1 text-primary"></i> Lapangan dengan material terbaik untuk kenyamanan bermain Anda.
                        </p>
                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <div>
                                <span class="d-block text-muted" style="font-size: 0.8rem;">Harga per Jam</span>
                                <span class="fw-bold text-success fs-5">Rp <?= number_format($lap['harga'],0,',','.') ?></span>
                            </div>
                            <!-- Tombol Booking (Mengarahkan ke booking.php dengan ID lapangan) -->
                            <a href="/ArenaBook/user/booking.php?lapangan_id=<?= $idx+1 ?>" class="btn btn-outline-success fw-bold rounded-pill px-4 hover-lift">
                                Booking
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            <?php elseif(empty($lapangans) && !$is_dummy): ?>
                <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm border">
                    <i class="fas fa-box-open text-muted mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Lapangan</h5>
                    <p class="text-muted">Admin belum menambahkan daftar lapangan untuk arena ini.</p>
                </div>
            <?php else: ?>
                
                <!-- Data Lapangan dari Database -->
                <?php foreach($lapangans as $lap): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="lapangan-card p-4 d-flex flex-column h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($lap['nama_lapangan']) ?></h5>
                        </div>
                        <p class="text-secondary mb-4 flex-grow-1">
                            <i class="fas fa-info-circle me-1 text-primary"></i> Jenis/Material: <?= htmlspecialchars($lap['jenis_lapangan'] ?? '-') ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <div>
                                <span class="d-block text-muted" style="font-size: 0.8rem;">Harga per Jam</span>
                                <span class="fw-bold text-success fs-5">Rp <?= number_format($lap['harga_per_jam'],0,',','.') ?></span>
                            </div>
                            <a href="/ArenaBook/user/booking.php?lapangan_id=<?= $lap['id'] ?>" class="btn btn-outline-success fw-bold rounded-pill px-4">
                                Booking
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
