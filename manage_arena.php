<?php
/**
 * =============================================================
 * ArenaBook - Manage Arena
 * =============================================================
 * File    : admin/manage_arena.php
 * Desc    : CRUD (Create, Read, Update, Delete) Data Arena
 * =============================================================
 */

require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$nama_admin = $_SESSION['nama'];
$msg = '';
$msg_type = '';

// ==========================================
// Logika Proses CRUD (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // 1. CREATE (Tambah Arena)
    if ($action === 'add') {
        $nama = trim($_POST['nama_arena']);
        $alamat = trim($_POST['alamat']);
        $deskripsi = trim($_POST['deskripsi']);
        $jam_buka = $_POST['jam_buka'];
        $jam_tutup = $_POST['jam_tutup'];
        $foto = trim($_POST['foto_utama']);
        
        $query = "INSERT INTO arena (nama_arena, alamat, deskripsi, jam_buka, jam_tutup, foto_utama) VALUES ($1, $2, $3, $4, $5, $6)";
        $res = @pg_query_params($conn, $query, [$nama, $alamat, $deskripsi, $jam_buka, $jam_tutup, $foto]);
        
        if ($res) {
            $msg = "Data Arena berhasil ditambahkan!";
            $msg_type = "success";
        } else {
            $msg = "Gagal menambah data. " . pg_last_error($conn);
            $msg_type = "danger";
        }
    } 
    // 2. UPDATE (Edit Arena)
    elseif ($action === 'edit') {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama_arena']);
        $alamat = trim($_POST['alamat']);
        $deskripsi = trim($_POST['deskripsi']);
        $jam_buka = $_POST['jam_buka'];
        $jam_tutup = $_POST['jam_tutup'];
        $foto = trim($_POST['foto_utama']);
        
        $query = "UPDATE arena SET nama_arena=$1, alamat=$2, deskripsi=$3, jam_buka=$4, jam_tutup=$5, foto_utama=$6 WHERE id=$7";
        $res = @pg_query_params($conn, $query, [$nama, $alamat, $deskripsi, $jam_buka, $jam_tutup, $foto, $id]);
        
        if ($res) {
            $msg = "Data Arena berhasil diperbarui!";
            $msg_type = "success";
        } else {
            $msg = "Gagal memperbarui data.";
            $msg_type = "danger";
        }
    }
    // 3. DELETE (Hapus Arena)
    elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $query = "DELETE FROM arena WHERE id = $1";
        $res = @pg_query_params($conn, $query, [$id]);
        
        if ($res) {
            $msg = "Arena berhasil dihapus!";
            $msg_type = "success";
        } else {
            $msg = "Gagal menghapus! Pastikan arena ini tidak memiliki data lapangan atau booking yang terkait (Constraint DB).";
            $msg_type = "danger";
        }
    }
}

// ==========================================
// Ambil Data Read
// ==========================================
$arenas = [];
$res_arenas = @pg_query($conn, "SELECT * FROM arena ORDER BY id DESC");
if ($res_arenas && pg_num_rows($res_arenas) > 0) {
    $arenas = dbFetchAll($res_arenas);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Arena - Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; overflow-x: hidden; }
        
        .wrapper { display: flex; width: 100%; align-items: stretch; }

        /* Sidebar Copy from Dashboard */
        .sidebar { min-width: 280px; max-width: 280px; background: #1e293b; color: #fff; min-height: 100vh; z-index: 999; }
        .sidebar-header { padding: 30px 25px; background: #0f172a; text-align: center; }
        .sidebar ul.components { padding: 20px 0; }
        .sidebar ul li a { padding: 15px 25px; font-size: 1rem; display: block; color: #cbd5e1; text-decoration: none; border-left: 4px solid transparent; }
        .sidebar ul li a:hover, .sidebar ul li.active > a { color: #fff; background: rgba(255, 255, 255, 0.05); border-left-color: #10b981; }
        .sidebar ul li a i { margin-right: 15px; width: 20px; text-align: center; }

        .content { width: 100%; padding: 0; min-height: 100vh; }
        .top-navbar { background: #fff; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; }
        .main-container { padding: 30px; }

        .table-card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); overflow: hidden; }
        .img-preview { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; }
    </style>
</head>
<body>

    <div class="wrapper">
        <!-- SIDEBAR -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3 class="fw-bold mb-0 text-white"><i class="fas fa-futbol text-success me-2"></i>ArenaBook</h3>
                <p class="text-muted small mb-0 mt-1">Admin Panel</p>
            </div>
            
            <div class="px-4 py-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center">
                <div class="bg-success rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                    <i class="fas fa-user-shield text-white"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-white"><?= htmlspecialchars($nama_admin) ?></h6>
                    <small class="text-success fw-bold">Administrator</small>
                </div>
            </div>

            <ul class="list-unstyled components">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li class="active"><a href="manage_arena.php"><i class="fas fa-building"></i> Kelola Arena</a></li>
                <li><a href="manage_booking.php"><i class="fas fa-calendar-check"></i> Kelola Booking</a></li>
                <li class="mt-5"><a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- PAGE CONTENT -->
        <div class="content bg-light">
            <div class="top-navbar">
                <h5 class="fw-bold mb-0 text-dark">Kelola Data Arena</h5>
            </div>

            <div class="main-container">
                
                <?php if($msg): ?>
                    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4">
                        <?= htmlspecialchars($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="table-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Daftar Arena</h5>
                        <button class="btn btn-success fw-bold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fas fa-plus me-2"></i>Tambah Arena
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Foto</th>
                                    <th>Nama Arena</th>
                                    <th>Jam Operasional</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($arenas)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Belum ada data Arena. Silakan tambahkan.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($arenas as $a): ?>
                                    <tr>
                                        <td class="fw-bold">#<?= $a['id'] ?></td>
                                        <td>
                                            <img src="<?= htmlspecialchars($a['foto_utama'] ?: 'https://via.placeholder.com/60') ?>" class="img-preview" alt="foto">
                                        </td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($a['nama_arena']) ?></td>
                                        <td><?= substr($a['jam_buka'],0,5) ?> - <?= substr($a['jam_tutup'],0,5) ?></td>
                                        <td class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($a['alamat']) ?></td>
                                        <td class="text-center">
                                            <!-- Tombol Edit (Memanggil JS utk set value modal) -->
                                            <button class="btn btn-sm btn-outline-primary rounded-circle" title="Edit" 
                                                onclick="openEditModal(<?= $a['id'] ?>, '<?= htmlspecialchars(addslashes($a['nama_arena'])) ?>', '<?= htmlspecialchars(addslashes($a['alamat'])) ?>', '<?= substr($a['jam_buka'],0,5) ?>', '<?= substr($a['jam_tutup'],0,5) ?>', '<?= htmlspecialchars(addslashes($a['foto_utama'])) ?>', '<?= htmlspecialchars(addslashes($a['deskripsi'])) ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <!-- Form Delete Inline -->
                                            <form action="" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus arena ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $a['id'] ?>">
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

            </div> <!-- End Main Container -->
        </div> <!-- End Content -->
    </div>

    <!-- MODAL TAMBAH ARENA -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
          <div class="modal-header border-bottom-0 bg-success text-white rounded-top-4 py-3">
            <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Arena Baru</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="" method="POST">
              <input type="hidden" name="action" value="add">
              <div class="modal-body p-4">
                  <div class="mb-3">
                      <label class="form-label fw-semibold">Nama Arena</label>
                      <input type="text" name="nama_arena" class="form-control bg-light" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-semibold">URL Foto Utama</label>
                      <input type="url" name="foto_utama" class="form-control bg-light" placeholder="https://example.com/image.jpg">
                  </div>
                  <div class="row g-3 mb-3">
                      <div class="col-6">
                          <label class="form-label fw-semibold">Jam Buka</label>
                          <input type="time" name="jam_buka" class="form-control bg-light" required>
                      </div>
                      <div class="col-6">
                          <label class="form-label fw-semibold">Jam Tutup</label>
                          <input type="time" name="jam_tutup" class="form-control bg-light" required>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-semibold">Alamat Lengkap</label>
                      <textarea name="alamat" class="form-control bg-light" rows="2" required></textarea>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-semibold">Deskripsi</label>
                      <textarea name="deskripsi" class="form-control bg-light" rows="3"></textarea>
                  </div>
              </div>
              <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success fw-bold px-4">Simpan Data</button>
              </div>
          </form>
        </div>
      </div>
    </div>

    <!-- MODAL EDIT ARENA -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
          <div class="modal-header border-bottom-0 bg-primary text-white rounded-top-4 py-3">
            <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Arena</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="" method="POST">
              <input type="hidden" name="action" value="edit">
              <input type="hidden" name="id" id="edit_id">
              
              <div class="modal-body p-4">
                  <div class="mb-3">
                      <label class="form-label fw-semibold">Nama Arena</label>
                      <input type="text" name="nama_arena" id="edit_nama" class="form-control bg-light" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-semibold">URL Foto Utama</label>
                      <input type="url" name="foto_utama" id="edit_foto" class="form-control bg-light">
                  </div>
                  <div class="row g-3 mb-3">
                      <div class="col-6">
                          <label class="form-label fw-semibold">Jam Buka</label>
                          <input type="time" name="jam_buka" id="edit_buka" class="form-control bg-light" required>
                      </div>
                      <div class="col-6">
                          <label class="form-label fw-semibold">Jam Tutup</label>
                          <input type="time" name="jam_tutup" id="edit_tutup" class="form-control bg-light" required>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-semibold">Alamat Lengkap</label>
                      <textarea name="alamat" id="edit_alamat" class="form-control bg-light" rows="2" required></textarea>
                  </div>
                  <div class="mb-3">
                      <label class="form-label fw-semibold">Deskripsi</label>
                      <textarea name="deskripsi" id="edit_deskripsi" class="form-control bg-light" rows="3"></textarea>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script populate modal edit -->
    <script>
        function openEditModal(id, nama, alamat, buka, tutup, foto, deskripsi) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_alamat').value = alamat;
            document.getElementById('edit_buka').value = buka;
            document.getElementById('edit_tutup').value = tutup;
            document.getElementById('edit_foto').value = foto;
            document.getElementById('edit_deskripsi').value = deskripsi;
            
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }
    </script>
</body>
</html>
