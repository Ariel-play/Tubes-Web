<?php
/**
 * =============================================================
 * ArenaBook - Landing Page
 * =============================================================
 * File    : index.php
 * Desc    : Halaman utama aplikasi (Landing Page)
 * =============================================================
 */

require_once 'config/database.php';

// Coba mengambil 3 arena terbaru dari database jika tabel arena sudah dibuat
$arenas = [];
$query = "SELECT * FROM arena ORDER BY id DESC LIMIT 3";
// Menggunakan @ untuk menekan error jika tabel belum ada saat development awal
$result = @pg_query($conn, $query); 
if ($result) {
    $arenas = dbFetchAll($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArenaBook - Booking Lapangan Olahraga</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Hero Section Styling */
        .hero-section {
            background: linear-gradient(135deg, rgba(20, 108, 67, 0.9) 0%, rgba(32, 201, 151, 0.8) 100%), 
                        url('https://images.unsplash.com/photo-1518605368461-1ee7e1617562?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            color: white;
            padding: 120px 0 100px;
            border-bottom-left-radius: 80px;
            border-bottom-right-radius: 80px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 60px;
        }
        .hero-title {
            font-weight: 800;
            font-size: 3.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            letter-spacing: -1px;
        }
        .hero-subtitle {
            font-weight: 300;
            font-size: 1.25rem;
            opacity: 0.9;
        }
        .btn-hero {
            background-color: white;
            color: #198754;
            font-weight: 700;
            border-radius: 50px;
            padding: 15px 40px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-hero:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.25);
            background-color: #f8f9fa;
            color: #146c43;
        }

        /* Feature Cards */
        .feature-icon {
            font-size: 3rem;
            color: #198754;
            margin-bottom: 25px;
            transition: transform 0.3s ease;
        }
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        /* Arena Cards Styling */
        .card-arena {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: white;
            height: 100%;
        }
        .card-arena:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(25, 135, 84, 0.15);
        }
        .card-arena img {
            height: 220px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .card-arena:hover img {
            transform: scale(1.08);
        }
        .card-body-custom {
            padding: 30px;
        }
        .badge-custom {
            background-color: #e8f5e9;
            color: #198754;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .section-title {
            font-weight: 800;
            color: #212529;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            width: 50%;
            height: 4px;
            background-color: #198754;
            bottom: -10px;
            left: 0;
            border-radius: 2px;
        }
        .section-title.center::after {
            left: 25%;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- 1. Include Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- 2. Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="hero-title mb-4">Temukan Arena Olahraga Terbaikmu</h1>
            <p class="hero-subtitle mb-5">Booking lapangan basket, futsal, bulu tangkis, dan tenis dengan mudah, cepat, dan aman hanya di ArenaBook.</p>
            <a href="/ArenaBook/arena.php" class="btn btn-hero">Mulai Booking Sekarang</a>
        </div>
    </section>

    <!-- 3. Why Choose Us Section -->
    <section class="py-5 mb-5">
        <div class="container">
            <div class="text-center mb-5 pb-3">
                <h2 class="section-title center">Mengapa Memilih ArenaBook?</h2>
            </div>
            <div class="row g-4 text-center">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <div class="p-5 bg-white rounded-4 shadow-sm h-100 card-arena feature-card border border-light">
                        <i class="fas fa-search feature-icon"></i>
                        <h4 class="fw-bold mb-3">Pencarian Mudah</h4>
                        <p class="text-muted mb-0">Cari lapangan berdasarkan lokasi, jenis olahraga, atau harga dengan fitur pencarian canggih kami.</p>
                    </div>
                </div>
                <!-- Feature 2 -->
                <div class="col-md-4">
                    <div class="p-5 bg-white rounded-4 shadow-sm h-100 card-arena feature-card border border-light">
                        <i class="fas fa-calendar-check feature-icon"></i>
                        <h4 class="fw-bold mb-3">Booking Real-time</h4>
                        <p class="text-muted mb-0">Jadwal selalu update. Booking langsung tanpa takut bentrok dengan penyewa lain.</p>
                    </div>
                </div>
                <!-- Feature 3 -->
                <div class="col-md-4">
                    <div class="p-5 bg-white rounded-4 shadow-sm h-100 card-arena feature-card border border-light">
                        <i class="fas fa-shield-alt feature-icon"></i>
                        <h4 class="fw-bold mb-3">Aman & Terpercaya</h4>
                        <p class="text-muted mb-0">Sistem terintegrasi dengan pengelola arena untuk menjamin ketersediaan lapangan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Featured Arenas Section -->
    <section class="py-5 bg-white border-top mb-5">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h2 class="section-title">Arena Terpopuler</h2>
                </div>
                <a href="/ArenaBook/arena.php" class="btn btn-outline-success rounded-pill px-4 fw-bold shadow-sm">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="row g-4">
                <?php if (empty($arenas)): ?>
                    <!-- Tampilan Dummy jika Database masih kosong -->
                    <?php for($i=1; $i<=3; $i++): ?>
                    <div class="col-md-4">
                        <div class="card card-arena">
                            <div class="position-relative overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1574629810360-7efbbacbf274?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Arena Olahraga">
                            </div>
                            <div class="card-body card-body-custom">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge badge-custom"><i class="fas fa-futbol me-1"></i> Futsal & Basket</span>
                                    <span class="text-warning fw-bold"><i class="fas fa-star me-1"></i> 4.8</span>
                                </div>
                                <h4 class="card-title fw-bold mb-3">Arena Sport Center <?= $i ?></h4>
                                <p class="card-text text-muted mb-4">
                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i>Jl. Sudirman No. <?= $i ?>0, Jakarta Pusat
                                </p>
                                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Mulai dari</small>
                                        <span class="fw-bold text-success fs-5">Rp 150.000</span><small class="text-muted">/jam</small>
                                    </div>
                                    <a href="/ArenaBook/arena.php" class="btn btn-success rounded-pill px-4 fw-bold">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                <?php else: ?>
                    <!-- Tampilan Dinamis dari Database -->
                    <?php foreach($arenas as $arena): ?>
                        <div class="col-md-4">
                            <div class="card card-arena">
                                <div class="position-relative overflow-hidden">
                                    <!-- Jika ada URL foto gunakan itu, jika tidak gunakan placeholder -->
                                    <?php $foto_url = !empty($arena['foto_utama']) ? htmlspecialchars($arena['foto_utama']) : 'https://images.unsplash.com/photo-1574629810360-7efbbacbf274?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; ?>
                                    <img src="<?= $foto_url ?>" class="card-img-top" alt="<?= htmlspecialchars($arena['nama_arena']) ?>">
                                </div>
                                <div class="card-body card-body-custom">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge badge-custom"><i class="fas fa-building me-1"></i> Arena Premium</span>
                                    </div>
                                    <h4 class="card-title fw-bold mb-3"><?= htmlspecialchars($arena['nama_arena']) ?></h4>
                                    <p class="card-text text-muted mb-4">
                                        <i class="fas fa-map-marker-alt me-2 text-danger"></i><?= htmlspecialchars($arena['alamat'] ?? 'Lokasi Belum Diatur') ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                        <a href="/ArenaBook/detail_arena.php?id=<?= $arena['id'] ?>" class="btn btn-success rounded-pill px-4 fw-bold w-100">Lihat Lapangan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 5. Include Footer -->
    <?php include 'includes/footer.php'; ?>
