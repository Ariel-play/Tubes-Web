<?php
/**
 * =============================================================
 * ArenaBook - Navbar Component
 * =============================================================
 * File    : includes/navbar.php
 * Desc    : Komponen navigasi atas (navbar) dengan Bootstrap 5
 * =============================================================
 */

// Pastikan session sudah berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container">
        <!-- Brand / Logo -->
        <a class="navbar-brand fw-bold" href="/ArenaBook/index.php">
            <i class="fas fa-futbol me-2"></i>ArenaBook
        </a>
        
        <!-- Hamburger Menu for Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Left aligned links -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="/ArenaBook/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/ArenaBook/arena.php">Daftar Arena</a>
                </li>
                
                <!-- Menu khusus yang login -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <!-- Menu Admin -->
                        <li class="nav-item">
                            <a class="nav-link" href="/ArenaBook/admin/dashboard.php">Dashboard Admin</a>
                        </li>
                    <?php else: ?>
                        <!-- Menu User -->
                        <li class="nav-item">
                            <a class="nav-link" href="/ArenaBook/user/dashboard.php">Dashboard User</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/ArenaBook/user/riwayat.php">Riwayat Booking</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            
            <!-- Right aligned links -->
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Tampilan Jika Sudah Login -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> 
                            <?= htmlspecialchars($_SESSION['nama'] ?? 'User', ENT_QUOTES, 'UTF-8') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="navbarDropdown">
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="/ArenaBook/admin/dashboard.php"><i class="fas fa-tachometer-alt me-2 text-success"></i>Dashboard</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="/ArenaBook/user/dashboard.php"><i class="fas fa-tachometer-alt me-2 text-success"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="/ArenaBook/user/riwayat.php"><i class="fas fa-history me-2 text-success"></i>Riwayat</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="/ArenaBook/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Tampilan Jika Belum Login -->
                    <li class="nav-item">
                        <a class="nav-link" href="/ArenaBook/auth/login.php"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-light text-success fw-bold rounded-pill px-4 shadow-sm" href="/ArenaBook/auth/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
