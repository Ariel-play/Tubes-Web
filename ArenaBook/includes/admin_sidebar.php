<?php
/**
 * =============================================================
 * ArenaBook - Admin Sidebar Component
 * =============================================================
 * File    : includes/admin_sidebar.php
 * Desc    : Komponen sidebar reusable untuk semua halaman admin.
 *           Variabel $active_page harus di-set sebelum include.
 *           Contoh: $active_page = 'dashboard';
 * =============================================================
 */

// Pastikan variabel ada
$active_page = $active_page ?? '';
$nama_admin  = $nama_admin ?? ($_SESSION['nama'] ?? 'Admin');
?>

<!-- Include Bootstrap Icons for Sidebar (if not already included by parent) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    /* Global Sidebar Styling */
    .sidebar {
        min-width: 260px;
        max-width: 260px;
        background: #1e293b; /* Warna gelap modern */
        color: #fff;
        min-height: 100vh;
        box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
    }
    .sidebar-brand {
        padding: 2rem 1.5rem;
        text-align: center;
        background: #0f172a; /* Warna header lebih gelap */
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .sidebar-brand h3 {
        font-weight: 800;
        color: #fff;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .sidebar-brand h3 i {
        color: #198754; /* Ikon hijau */
    }
    .sidebar-menu {
        padding: 1.5rem 0;
        list-style: none;
        margin: 0;
        flex-grow: 1;
    }
    .sidebar-menu li {
        margin-bottom: 0.5rem;
        padding: 0 1rem;
    }
    .sidebar-menu li a {
        display: flex;
        align-items: center;
        padding: 1rem 1.5rem;
        color: #cbd5e1; /* Abu-abu muda */
        text-decoration: none;
        border-radius: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    .sidebar-menu li a i {
        margin-right: 15px;
        font-size: 1.2rem;
        transition: color 0.3s ease;
    }
    .sidebar-menu li a:hover {
        background: rgba(255,255,255,0.05);
        color: #fff;
        transform: translateX(5px);
        border-left-color: rgba(25, 135, 84, 0.5);
    }
    .sidebar-menu li a:hover i {
        color: #198754;
    }
    .sidebar-menu li.active a {
        background: rgba(25, 135, 84, 0.15);
        color: #fff;
        font-weight: 600;
        border-left-color: #198754;
    }
    .sidebar-menu li.active a i {
        color: #198754;
    }
    
    .sidebar-logout {
        padding: 1rem;
        border-top: 1px solid rgba(255,255,255,0.05);
    }
    .sidebar-logout a {
        display: flex;
        align-items: center;
        padding: 1rem 1.5rem;
        color: #f87171; /* Merah kalem */
        text-decoration: none;
        border-radius: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    .sidebar-logout a:hover {
        background: rgba(220, 53, 69, 0.1);
        color: #ef4444;
        transform: translateX(5px);
        border-left-color: #ef4444;
    }
    .sidebar-logout a i {
        margin-right: 15px;
        font-size: 1.2rem;
    }
    
    @media (max-width: 991.98px) {
        .sidebar {
            min-width: 220px;
            max-width: 220px;
        }
    }
    @media (max-width: 767.98px) {
        .sidebar {
            display: none;
        }
    }
</style>

<!-- SIDEBAR -->
<nav class="sidebar">
    <div class="sidebar-brand">
        <h3><i class="bi bi-geo-alt-fill"></i> ArenaBook</h3>
    </div>
    
    <ul class="sidebar-menu">
        <li<?= $active_page === 'dashboard' ? ' class="active"' : '' ?>>
            <a href="<?= BASE_URL ?>/admin/dashboard.php"><i class="bi bi-grid-fill"></i> Dashboard</a>
        </li>
        <li<?= $active_page === 'arena' ? ' class="active"' : '' ?>>
            <a href="<?= BASE_URL ?>/admin/manage_arena.php"><i class="bi bi-building"></i> Kelola Arena</a>
        </li>
        <li<?= $active_page === 'lapangan' ? ' class="active"' : '' ?>>
            <a href="<?= BASE_URL ?>/admin/manage_lapangan.php"><i class="bi bi-layers"></i> Kelola Lapangan</a>
        </li>
        <li<?= $active_page === 'booking' ? ' class="active"' : '' ?>>
            <a href="<?= BASE_URL ?>/admin/manage_booking.php"><i class="bi bi-calendar2-check"></i> Kelola Booking</a>
        </li>
        <li<?= $active_page === 'user' ? ' class="active"' : '' ?>>
            <a href="<?= BASE_URL ?>/admin/manage_user.php"><i class="bi bi-people"></i> Kelola User</a>
        </li>
    </ul>

    <div class="sidebar-logout">
        <a href="<?= BASE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</nav>
