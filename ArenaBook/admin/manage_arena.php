<?php
/**
 * =============================================================
 * ArenaBook - Manage Arena
 * =============================================================
 * File    : admin/manage_arena.php
 * Desc    : CRUD Data Arena untuk Admin.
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
    // Validasi CSRF Token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = "Aksi gagal. Sesi telah kedaluwarsa.";
        $msg_type = "danger";
    } else {
        $action = $_POST['action'] ?? '';

        // CREATE
        if ($action === 'add') {
            $nama = trim($_POST['nama_arena']);
            $alamat = trim($_POST['alamat']);
            $deskripsi = trim($_POST['deskripsi']);
            $jam_buka = $_POST['jam_buka'];
            $jam_tutup = $_POST['jam_tutup'];
            $foto = trim($_POST['foto_utama']); // Input string URL untuk kemudahan hosting

            $query = "INSERT INTO arena (nama_arena, alamat, deskripsi, jam_buka, jam_tutup, foto_utama) VALUES ($1, $2, $3, $4, $5, $6)";
            $res = @pg_query_params($conn, $query, [$nama, $alamat, $deskripsi, $jam_buka, $jam_tutup, $foto]);

            if ($res) {
                $msg = 'Arena baru berhasil ditambahkan.';
                $msg_type = 'success';
            } else {
                $msg = 'Gagal menambah arena. ' . pg_last_error($conn);
                $msg_type = 'danger';
            }
        }
        // UPDATE
        elseif ($action === 'edit') {
            $id = (int) $_POST['id'];
            $nama = trim($_POST['nama_arena']);
            $alamat = trim($_POST['alamat']);
            $deskripsi = trim($_POST['deskripsi']);
            $jam_buka = $_POST['jam_buka'];
            $jam_tutup = $_POST['jam_tutup'];
            $foto = trim($_POST['foto_utama']);

            $query = "UPDATE arena SET nama_arena=$1, alamat=$2, deskripsi=$3, jam_buka=$4, jam_tutup=$5, foto_utama=$6 WHERE id=$7";
            $res = @pg_query_params($conn, $query, [$nama, $alamat, $deskripsi, $jam_buka, $jam_tutup, $foto, $id]);

            if ($res) {
                $msg = 'Arena berhasil diperbarui.';
                $msg_type = 'success';
            } else {
                $msg = 'Gagal memperbarui arena. ' . pg_last_error($conn);
                $msg_type = 'danger';
            }
        }
        // DELETE
        elseif ($action === 'delete') {
            $id = (int) $_POST['id'];
            // Hapus arena (Foreign key RESTRICT di db, akan gagal jika ada lapangan)
            $query = "DELETE FROM arena WHERE id=$1";
            $res = @pg_query_params($conn, $query, [$id]);

            if ($res) {
                $msg = 'Arena berhasil dihapus.';
                $msg_type = 'success';
            } else {
                $msg = 'Gagal menghapus arena (Pastikan tidak ada data lapangan yang terikat).';
                $msg_type = 'danger';
            }
        }
    }
}

// ==========================================
// Ambil Data Arena (Read)
// ==========================================
$arenas = [];
$res_arena = @pg_query($conn, "SELECT * FROM arena ORDER BY id DESC");
if ($res_arena && pg_num_rows($res_arena) > 0) {
    $arenas = dbFetchAll($res_arena);
}

// Set active page untuk sidebar
$active_page = 'arena';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Arena - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* Sidebar styling for include */
        .sidebar {
            min-width: 280px;
            max-width: 280px;
            background: #1e293b;
            color: #fff;
            min-height: 100vh;
        }

        .sidebar-header {
            padding: 30px 25px;
            background: #0f172a;
            text-align: center;
        }

        .sidebar ul.components {
            padding: 20px 0;
        }

        .sidebar ul li a {
            padding: 15px 25px;
            font-size: 1rem;
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            border-left: 4px solid transparent;
        }

        .sidebar ul li a:hover,
        .sidebar ul li.active>a {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
            border-left-color: #10b981;
        }

        .sidebar ul li a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .content {
            width: 100%;
            padding: 0;
            min-height: 100vh;
        }

        .top-navbar {
            background: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .main-container {
            padding: 30px;
        }

        .table-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Include Sidebar Component -->
        <?php include '../includes/admin_sidebar.php'; ?>

        <!-- Content -->
        <div class="content bg-light">
            <div class="top-navbar">
                <h5 class="fw-bold mb-0 text-dark">Kelola Arena</h5>
                <button class="btn btn-success rounded-pill fw-bold px-4 shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Arena
                </button>
            </div>

            <div class="main-container">
                <?php if ($msg): ?>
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
                                    <th>Gambar</th>
                                    <th>Nama Arena</th>
                                    <th>Jam Buka</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($arenas)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data arena.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($arenas as $a): ?>
                                        <tr>
                                            <td class="fw-bold text-muted">#<?= $a['id'] ?></td>
                                            <td>
                                                <?php
                                                $img = !empty($a['foto_utama'])
                                                    ? '../' . htmlspecialchars($a['foto_utama'])
                                                    : '../uploads/no-image.png';
                                                ?>

                                                <img src="<?= $img ?>" alt="Arena" class="rounded" width="60" height="40"
                                                    style="object-fit: cover;">
                                            </td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($a['nama_arena']) ?></td>
                                            <td><?= substr($a['jam_buka'], 0, 5) ?> - <?= substr($a['jam_tutup'], 0, 5) ?></td>
                                            <td><small
                                                    class="text-muted"><?= htmlspecialchars(substr($a['alamat'], 0, 40)) . '...' ?></small>
                                            </td>
                                            <td class="text-center">
                                                <!-- Tombol Edit memanggil JS untuk isi form modal -->
                                                <button class="btn btn-sm btn-outline-primary rounded-circle" title="Edit"
                                                    onclick='openEditModal(<?= json_encode($a) ?>)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" class="d-inline"
                                                    onsubmit="return confirm('Hapus arena ini?');">
                                                    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"
                                                        title="Hapus">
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

    <!-- Modal Tambah Arena -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header bg-success text-white rounded-top-4 py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Arena Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                    <input type="hidden" name="action" value="add">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Nama Arena</label>
                                <input type="text" name="nama_arena" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Buka</label>
                                <input type="time" name="jam_buka" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Tutup</label>
                                <input type="time" name="jam_tutup" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Deskripsi / Fasilitas</label>
                                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">URL Foto Utama</label>
                                <input type="url" name="foto_utama" class="form-control"
                                    placeholder="https://example.com/foto.jpg">
                                <small class="text-muted">Masukkan link URL gambar. Tidak menggunakan upload file lokal
                                    agar mudah saat dihosting.</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-bold px-4">Simpan Arena</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Arena -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header bg-primary text-white rounded-top-4 py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Arena</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Nama Arena</label>
                                <input type="text" name="nama_arena" id="edit_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Buka</label>
                                <input type="time" name="jam_buka" id="edit_buka" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jam Tutup</label>
                                <input type="time" name="jam_tutup" id="edit_tutup" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Alamat Lengkap</label>
                                <textarea name="alamat" id="edit_alamat" class="form-control" rows="2"
                                    required></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Deskripsi / Fasilitas</label>
                                <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">URL Foto Utama</label>
                                <input type="url" name="foto_utama" id="edit_foto" class="form-control">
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
            document.getElementById('edit_nama').value = data.nama_arena;
            document.getElementById('edit_buka').value = data.jam_buka;
            document.getElementById('edit_tutup').value = data.jam_tutup;
            document.getElementById('edit_alamat').value = data.alamat;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('edit_foto').value = data.foto_utama;

            var modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
    </script>
</body>

</html>