<?php
/**
 * =============================================================
 * ArenaBook - Daftar Arena
 * =============================================================
 * File    : arena.php
 * Desc    : Halaman menampilkan semua arena beserta fitur pencarian
 * =============================================================
 */

require_once 'config/database.php';

// Ambil parameter pencarian jika ada
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$arenas = [];

// Query dinamis berdasarkan pencarian (menggunakan PostgreSQL ILIKE agar case-insensitive)
if (!empty($search)) {
    // Kita cek di nama_arena dan alamat (asumsi kolomnya ada, jika belum tabelnya kita handle @)
    $query = "SELECT * FROM arena WHERE nama_arena ILIKE $1 OR alamat ILIKE $1 ORDER BY nama_arena ASC";
    $result = @pg_query_params($conn, $query, ['%' . $search . '%']);
} else {
    $query = "SELECT * FROM arena ORDER BY nama_arena ASC";
    $result = @pg_query($conn, $query);
}

if ($result) {
    $arenas = dbFetchAll($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Arena - ArenaBook</title>
    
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
        
        /* Header Hero Khusus Halaman Internal */
        .page-header {
            background: linear-gradient(135deg, rgba(20, 108, 67, 0.9) 0%, rgba(32, 201, 151, 0.8) 100%), 
                        url('https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed;
            padding: 80px 0;
            color: white;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .page-title {
            font-weight: 800;
            letter-spacing: -1px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        /* Search Box Floating */
        .search-box-wrapper {
            margin-top: -35px;
            margin-bottom: 50px;
            position: relative;
            z-index: 10;
        }
        .search-box {
            background: white;
            padding: 10px;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            max-width: 700px;
            margin: 0 auto;
        }
        .search-input {
            border-radius: 50px !important;
            padding-left: 20px;
            font-size: 1.1rem;
        }
        .search-input:focus {
            box-shadow: none;
            border-color: #198754;
        }

        /* Card Styling (Konsisten dengan index.php) */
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
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- 1. Include Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- 2. Page Header -->
    <div class="page-header text-center">
        <div class="container">
            <h1 class="page-title display-4 mb-3">Daftar Arena</h1>
            <p class="lead opacity-75 fw-light">Temukan dan booking arena favorit Anda di seluruh kota</p>
        </div>
    </div>

    <!-- 3. Search Box -->
    <div class="container search-box-wrapper">
        <div class="search-box">
            <form action="arena.php" method="GET" class="d-flex align-items-center">
                <input type="text" name="q" class="form-control border-0 search-input shadow-none" placeholder="Cari nama arena atau lokasi..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-bold ms-2">
                    <i class="fas fa-search me-2"></i>Cari
                </button>
            </form>
        </div>
    </div>

    <!-- 4. Arena List -->
    <div class="container mb-5 flex-grow-1">
        
        <!-- Indikator Hasil Pencarian -->
        <?php if(!empty($search)): ?>
            <div class="mb-4 text-center">
                <h5 class="text-muted">Hasil pencarian untuk: <strong class="text-dark">"<?= htmlspecialchars($search) ?>"</strong></h5>
                <a href="arena.php" class="btn btn-sm btn-outline-secondary rounded-pill mt-2"><i class="fas fa-times me-1"></i>Reset Pencarian</a>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if (empty($arenas)): ?>
                
                <!-- Tampilan Dummy Jika Kosong -->
                <?php if(!empty($search)): ?>
                    <div class="col-12 text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" alt="Not Found" width="120" class="mb-4 opacity-50">
                        <h4 class="text-muted fw-bold">Arena tidak ditemukan.</h4>
                        <p class="text-secondary">Coba gunakan kata kunci lain untuk pencarian Anda.</p>
                    </div>
                <?php else: ?>
                    <!-- Dummy Cards untuk Preview Development -->
                    <?php for($i=1; $i<=6; $i++): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-arena">
                            <div class="position-relative overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1574629810360-7efbbacbf274?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Arena Olahraga">
                            </div>
                            <div class="card-body card-body-custom">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge badge-custom"><i class="fas fa-futbol me-1"></i> Futsal & Basket</span>
                                    <span class="text-warning fw-bold"><i class="fas fa-star me-1"></i> 4.<?= $i ?></span>
                                </div>
                                <h4 class="card-title fw-bold mb-3">Arena Sport Center <?= $i ?></h4>
                                <p class="card-text text-muted mb-4">
                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i>Jl. Contoh Lokasi No. <?= $i ?>, Jakarta
                                </p>
                                <div class="border-top pt-4 mt-2">
                                    <a href="/ArenaBook/detail_arena.php?id=<?= $i ?>" class="btn btn-success rounded-pill px-4 fw-bold w-100 py-2">
                                        Lihat Lapangan <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                <?php endif; ?>

            <?php else: ?>
                <!-- Data Asli dari Database -->
                <?php foreach($arenas as $arena): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-arena">
                            <div class="position-relative overflow-hidden">
                                <?php $foto_url = !empty($arena['foto_utama']) ? htmlspecialchars($arena['foto_utama']) : 'https://images.unsplash.com/photo-1574629810360-7efbbacbf274?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; ?>
                                <img src="<?= $foto_url ?>" class="card-img-top" alt="<?= htmlspecialchars($arena['nama_arena']) ?>">
                            </div>
                            <div class="card-body card-body-custom">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge badge-custom"><i class="fas fa-building me-1"></i> Arena Premium</span>
                                </div>
                                <h4 class="card-title fw-bold mb-3"><?= htmlspecialchars($arena['nama_arena']) ?></h4>
                                <p class="card-text text-muted mb-4">
                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i><?= htmlspecialchars($arena['alamat'] ?? 'Lokasi belum diatur') ?>
                                </p>
                                <div class="border-top pt-4 mt-2">
                                    <a href="/ArenaBook/detail_arena.php?id=<?= $arena['id'] ?>" class="btn btn-success rounded-pill px-4 fw-bold w-100 py-2">
                                        Lihat Lapangan <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- 5. Include Footer -->
    <?php include 'includes/footer.php'; ?>
