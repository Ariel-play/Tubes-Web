<?php
/**
 * =============================================================
 * ArenaBook - Manage Booking
 * =============================================================
 * File    : admin/manage_booking.php
 * Desc    : CRUD (Read, Update Status, Delete) Data Booking bagi Admin.
 * =============================================================
 */

require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi akses hanya admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$nama_admin = $_SESSION['nama'];
$msg = '';
$msg_type = '';

// ==========================================
// Proses POST (Update status / Delete)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update') {
        $id = (int)$_POST['id'];
        $status = trim($_POST['status']);
        $query = "UPDATE booking SET status = $1 WHERE id = $2";
        $res = @pg_query_params($conn, $query, [$status, $id]);
        if ($res) {
            $msg = 'Status booking berhasil diperbarui.';
            $msg_type = 'success';
        } else {
            $msg = 'Gagal memperbarui status. ' . pg_last_error($conn);
            $msg_type = 'danger';
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $query = "DELETE FROM booking WHERE id = $1";
        $res = @pg_query_params($conn, $query, [$id]);
        if ($res) {
            $msg = 'Booking berhasil dihapus.';
            $msg_type = 'success';
        } else {
            $msg = 'Gagal menghapus booking. ' . pg_last_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ==========================================
// Ambil Data Booking (Read)
// ==========================================
$bookings = [];
$query = "SELECT b.*, u.nama AS nama_user, l.nama_lapangan, a.nama_arena 
          FROM booking b 
          JOIN users u ON b.user_id = u.id 
          JOIN lapangan l ON b.lapangan_id = l.id 
          JOIN arena a ON l.arena_id = a.id 
          ORDER BY b.id DESC";
$res = @pg_query($conn, $query);
if ($res && pg_num_rows($res) > 0) {
    $bookings = dbFetchAll($res);
}

// Helper badge fungsi
function badgeAdmin(string $status): string {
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
    <title>Kelola Booking - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {font-family: 'Inter', sans-serif; background-color:#f4f7f6; overflow-x:hidden;}
        .wrapper {display:flex; width:100%; align-items:stretch;}
        .sidebar {min-width:280px; max-width:280px; background:#1e293b; color:#fff; min-height:100vh;}
        .sidebar-header {padding:30px 25px; background:#0f172a; text-align:center;}
        .sidebar ul.components {padding:20px 0;}
        .sidebar ul li a {padding:15px 25px; font-size:1rem; display:block; color:#cbd5e1; text-decoration:none; border-left:4px solid transparent;}
        .sidebar ul li a:hover, .sidebar ul li.active>a {color:#fff; background:rgba(255,255,255,0.05); border-left-color:#10b981;}
        .sidebar ul li a i {margin-right:15px; width:20px; text-align:center;}
        .content {width:100%; padding:0; min-height:100vh;}
        .top-navbar {background:#fff; padding:15px 30px; box-shadow:0 2px 10px rgba(0,0,0,0.02); display:flex; justify-content:space-between; align-items:center;}
        .main-container {padding:30px;}
        .table-card {background:#fff; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.03); overflow:hidden;}
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3 class="fw-bold mb-0 text-white"><i class="fas fa-futbol text-success me-2"></i>ArenaBook</h3>
                <p class="text-muted small mb-0 mt-1">Admin Panel</p>
            </div>
            <div class="px-4 py-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center">
                <div class="bg-success rounded-circle d-flex justify-content-center align-items-center me-3" style="width:40px;height:40px;">
                    <i class="fas fa-user-shield text-white"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-white"><?= htmlspecialchars($nama_admin) ?></h6>
                    <small class="text-success fw-bold">Administrator</small>
                </div>
            </div>
            <ul class="list-unstyled components">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_arena.php"><i class="fas fa-building"></i> Kelola Arena</a></li>
                <li class="active"><a href="manage_booking.php"><i class="fas fa-calendar-check"></i> Kelola Booking</a></li>
                <li class="mt-5"><a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
        <!-- Content -->
        <div class="content bg-light">
            <div class="top-navbar">
                <h5 class="fw-bold mb-0 text-dark">Kelola Booking</h5>
            </div>
            <div class="main-container">
                <?php if($msg): ?>
                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                <div class="table-card p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Arena</th>
                                    <th>Lapangan</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Durasi</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($bookings)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">Tidak ada data booking.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($bookings as $b): ?>
                                    <tr>
                                        <td class="fw-bold">#<?= $b['id'] ?></td>
                                        <td><?= htmlspecialchars($b['nama_user']) ?></td>
                                        <td><?= htmlspecialchars($b['nama_arena']) ?></td>
                                        <td><?= htmlspecialchars($b['nama_lapangan']) ?></td>
                                        <td><?= date('d M Y', strtotime($b['tanggal_main'])) ?></td>
                                        <td><?= substr($b['jam_mulai'],0,5) ?></td>
                                        <td><?= $b['durasi'] ?> jam</td>
                                        <td class="fw-bold text-success">Rp <?= number_format($b['total_harga'],0,',','.') ?></td>
                                        <td>
                                            <span class="badge rounded-pill px-3 <?= badgeAdmin($b['status']) ?>">
                                                <?= strtoupper($b['status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <!-- Edit Status -->
                                            <button class="btn btn-sm btn-outline-primary rounded-circle" title="Edit Status"
                                                onclick="openEditModal(<?= $b['id'] ?>, '<?= addslashes($b['status']) ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <!-- Delete -->
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Hapus booking ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Status -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
          <div class="modal-header bg-primary text-white rounded-top-4 py-3">
            <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Ubah Status Booking</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Baru</label>
                    <select name="status" id="edit_status" class="form-select" required>
                        <option value="Pending">Pending</option>
                        <option value="Dibayar">Dibayar</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Batal">Batal</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Perubahan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openEditModal(id, currentStatus) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_status').value = currentStatus;
            var modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
    </script>
</body>
</html>
