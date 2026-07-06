<?php
/**
 * =============================================================
 * ArenaBook - Manage Lapangan
 * =============================================================
 * File    : admin/manage_lapangan.php
 * Desc    : CRUD Data Lapangan untuk Admin.
 * =============================================================
 */

require_once '../config/database.php';

// Proteksi akses hanya admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$nama_admin = $_SESSION['nama'];
$msg = '';
$msg_type = '';

// ==========================================
// Proses POST (Create, Update, Delete)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = "Aksi gagal. Sesi telah kedaluwarsa.";
        $msg_type = "danger";
    } else {
        $action = $_POST['action'] ?? '';

        // CREATE
        if ($action === 'add') {
            $arena_id = (int)$_POST['arena_id'];
            $nama = trim($_POST['nama_lapangan']);
            $jenis = trim($_POST['jenis_lapangan']);
            $harga = (float)$_POST['harga_per_jam'];
            $deskripsi = trim($_POST['deskripsi']);
            $foto = trim($_POST['foto_lapangan']);

            $query = "INSERT INTO lapangan (arena_id, nama_lapangan, jenis_lapangan, harga_per_jam, foto_lapangan, deskripsi) VALUES ($1, $2, $3, $4, $5, $6)";
            $res = @pg_query_params($conn, $query, [$arena_id, $nama, $jenis, $harga, $foto, $deskripsi]);
            
            if ($res) {
                $msg = 'Lapangan baru berhasil ditambahkan.';
                $msg_type = 'success';
            } else {
                $msg = 'Gagal menambah lapangan. ' . pg_last_error($conn);
                $msg_type = 'danger';
            }
        }
        // UPDATE
        elseif ($action === 'edit') {
            $id = (int)$_POST['id'];
            $arena_id = (int)$_POST['arena_id'];
            $nama = trim($_POST['nama_lapangan']);
            $jenis = trim($_POST['jenis_lapangan']);
            $harga = (float)$_POST['harga_per_jam'];
            $deskripsi = trim($_POST['deskripsi']);
            $foto = trim($_POST['foto_lapangan']);

            $query = "UPDATE lapangan SET arena_id=$1, nama_lapangan=$2, jenis_lapangan=$3, harga_per_jam=$4, foto_lapangan=$5, deskripsi=$6 WHERE id=$7";
            $res = @pg_query_params($conn, $query, [$arena_id, $nama, $jenis, $harga, $foto, $deskripsi, $id]);
            
            if ($res) {
                $msg = 'Lapangan berhasil diperbarui.';
                $msg_type = 'success';
            } else {
                $msg = 'Gagal memperbarui lapangan. ' . pg_last_error($conn);
                $msg_type = 'danger';
            }
        }
        // DELETE
        elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            $query = "DELETE FROM lapangan WHERE id=$1";
            $res = @pg_query_params($conn, $query, [$id]);
            
            if ($res) {
                $msg = 'Lapangan berhasil dihapus.';
                $msg_type = 'success';
            } else {
                $msg = 'Gagal menghapus lapangan (Pastikan tidak ada data booking yang terkait).';
                $msg_type = 'danger';
            }
        }
    }
}

// ==========================================
// Ambil Data Lapangan & Arena (Read)
// ==========================================
$lapangans = [];
$arenas = [];

// Data Arena untuk dropdown
$res_arena = @pg_query($conn, "SELECT id, nama_arena FROM arena ORDER BY nama_arena ASC");
if ($res_arena && pg_num_rows($res_arena) > 0) {
    $arenas = dbFetchAll($res_arena);
}

// Data Lapangan + Relasi Arena
$query_lap = "SELECT l.*, a.nama_arena 
              FROM lapangan l 
              JOIN arena a ON l.arena_id = a.id 
              ORDER BY l.id DESC";
$res_lap = @pg_query($conn, $query_lap);
if ($res_lap && pg_num_rows($res_lap) > 0) {
    $lapangans = dbFetchAll($res_lap);
}

// Set active page untuk sidebar
$active_page = 'lapangan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Lapangan - Admin Panel</title>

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
        <!-- Include Sidebar Component -->
        <?php include '../includes/admin_sidebar.php'; ?>

        <!-- Content -->
        <div class="content bg-light">
            <div class="top-navbar">
                <h5 class="fw-bold mb-0 text-dark">Kelola Lapangan</h5>
                <button class="btn btn-success rounded-pill fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Lapangan
                </button>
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
                                    <th>Nama Lapangan</th>
                                    <th>Arena</th>
                                    <th>Jenis</th>
                                    <th>Harga/Jam</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($lapangans)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data lapangan.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($lapangans as $l): ?>
                                    <tr>
                                        <td class="fw-bold text-muted">#<?= $l['id'] ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($l['nama_lapangan']) ?></td>
                                        <td><small><?= htmlspecialchars($l['nama_arena']) ?></small></td>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary"><?= htmlspecialchars($l['jenis_lapangan']) ?></span></td>
                                        <td class="fw-bold text-success">Rp <?= number_format($l['harga_per_jam'],0,',','.') ?></td>
                                        <td class="text-center text-nowrap">
                                            <button class="btn btn-sm btn-outline-primary rounded-circle" title="Edit"
                                                onclick='openEditModal(<?= json_encode($l) ?>)'>
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Hapus lapangan ini?');">
                                                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $l['id'] ?>">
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

    <!-- Modal Tambah Lapangan -->
    <div class="modal fade" id="addModal" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
          <div class="modal-header bg-success text-white rounded-top-4 py-3">
            <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Lapangan Baru</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <input type="hidden" name="action" value="add">
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Pilih Arena</label>
                        <select name="arena_id" class="form-select" required>
                            <option value="">-- Pilih Arena --</option>
                            <?php foreach($arenas as $ar): ?>
                                <option value="<?= $ar['id'] ?>"><?= htmlspecialchars($ar['nama_arena']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Nama Lapangan</label>
                        <input type="text" name="nama_lapangan" class="form-control" placeholder="Contoh: Lapangan Futsal A (Sintetis)" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Olahraga</label>
                        <input type="text" name="jenis_lapangan" class="form-control" placeholder="Contoh: Futsal" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga per Jam (Rp)</label>
                        <input type="number" name="harga_per_jam" class="form-control" required min="0">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">URL Foto Lapangan</label>
                        <input type="url" name="foto_lapangan" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success fw-bold px-4">Simpan Lapangan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Edit Lapangan -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
          <div class="modal-header bg-primary text-white rounded-top-4 py-3">
            <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Lapangan</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Pilih Arena</label>
                        <select name="arena_id" id="edit_arena_id" class="form-select" required>
                            <?php foreach($arenas as $ar): ?>
                                <option value="<?= $ar['id'] ?>"><?= htmlspecialchars($ar['nama_arena']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Nama Lapangan</label>
                        <input type="text" name="nama_lapangan" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Olahraga</label>
                        <input type="text" name="jenis_lapangan" id="edit_jenis" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga per Jam (Rp)</label>
                        <input type="number" name="harga_per_jam" id="edit_harga" class="form-control" required min="0">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">URL Foto Lapangan</label>
                        <input type="url" name="foto_lapangan" id="edit_foto" class="form-control">
                    </div>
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
        function openEditModal(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_arena_id').value = data.arena_id;
            document.getElementById('edit_nama').value = data.nama_lapangan;
            document.getElementById('edit_jenis').value = data.jenis_lapangan;
            document.getElementById('edit_harga').value = data.harga_per_jam;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('edit_foto').value = data.foto_lapangan;
            
            var modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
    </script>
</body>
</html>
