<?php
/**
 * =============================================================
 * ArenaBook - Manage User
 * =============================================================
 * File    : admin/manage_user.php
 * Desc    : CRUD Data User (Read, Add Admin, Reset Password, Delete)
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
// Proses POST (Add / Delete / Reset Password)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF Token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = "Aksi gagal. Sesi telah kedaluwarsa.";
        $msg_type = "danger";
    } else {
        $action = $_POST['action'] ?? '';

        // 1. TAMBAH USER / ADMIN BARU
        if ($action === 'add') {
            $nama  = trim($_POST['nama']);
            $email = trim($_POST['email']);
            $no_hp = trim($_POST['no_hp']); // Menambahkan no_hp
            $role  = trim($_POST['role']);
            $pass  = trim($_POST['password']);

            // Validasi email belum digunakan
            $cek = @pg_query_params($conn, "SELECT id FROM users WHERE email = $1", [$email]);
            if ($cek && pg_num_rows($cek) > 0) {
                $msg = "Email sudah terdaftar! Gunakan email lain.";
                $msg_type = "warning";
            } else {
                $hashed = password_hash($pass, PASSWORD_BCRYPT);
                $res = @pg_query_params($conn,
                    "INSERT INTO users (nama, email, no_hp, password, role) VALUES ($1, $2, $3, $4, $5)",
                    [$nama, $email, $no_hp, $hashed, $role]
                );
                if ($res) {
                    $msg = "User baru berhasil ditambahkan!";
                    $msg_type = "success";
                } else {
                    $msg = "Gagal menambah user. " . pg_last_error($conn);
                    $msg_type = "danger";
                }
            }

        // 2. RESET PASSWORD
        } elseif ($action === 'reset') {
            $id       = (int)$_POST['id'];
            $new_pass = trim($_POST['new_password']);
            $hashed   = password_hash($new_pass, PASSWORD_BCRYPT);
            $res = @pg_query_params($conn, "UPDATE users SET password = $1 WHERE id = $2", [$hashed, $id]);
            if ($res) {
                $msg = "Password berhasil direset!";
                $msg_type = "success";
            } else {
                $msg = "Gagal mereset password.";
                $msg_type = "danger";
            }

        // 3. DELETE USER
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            // Jangan sampai menghapus diri sendiri!
            if ($id === (int)$_SESSION['user_id']) {
                $msg = "Tidak bisa menghapus akun Anda sendiri!";
                $msg_type = "warning";
            } else {
                $res = @pg_query_params($conn, "DELETE FROM users WHERE id = $1", [$id]);
                if ($res) {
                    $msg = "User berhasil dihapus!";
                    $msg_type = "success";
                } else {
                    $msg = "Gagal menghapus user. User mungkin masih memiliki data booking.";
                    $msg_type = "danger";
                }
            }
        }
    }
}

// ==========================================
// Ambil Data User (Read)
// ==========================================
$users = [];
$res_users = @pg_query($conn, "SELECT id, nama, email, no_hp, role, created_at FROM users ORDER BY id ASC");
if ($res_users && pg_num_rows($res_users) > 0) {
    $users = dbFetchAll($res_users);
}

// Set active page untuk sidebar
$active_page = 'user';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {font-family:'Inter',sans-serif; background-color:#f4f7f6; overflow-x:hidden;}
        .wrapper {display:flex; width:100%; align-items:stretch;}
        
        /* Sidebar styling for include */
        .sidebar {min-width:280px; max-width:280px; background:#1e293b; color:#fff; min-height:100vh;}
        .sidebar-header {padding:30px 25px; background:#0f172a; text-align:center;}
        .sidebar ul.components {padding:20px 0;}
        .sidebar ul li a {padding:15px 25px; font-size:1rem; display:block; color:#cbd5e1; text-decoration:none; border-left:4px solid transparent; transition:0.2s;}
        .sidebar ul li a:hover, .sidebar ul li.active>a {color:#fff; background:rgba(255,255,255,0.05); border-left-color:#10b981;}
        .sidebar ul li a i {margin-right:15px; width:20px; text-align:center;}
        
        .content {width:100%; padding:0; min-height:100vh;}
        .top-navbar {background:#fff; padding:15px 30px; box-shadow:0 2px 10px rgba(0,0,0,0.02); display:flex; justify-content:space-between; align-items:center;}
        .main-container {padding:30px;}
        .table-card {background:#fff; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.03); overflow:hidden;}
        .avatar {width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1rem;}
    </style>
</head>
<body>
<div class="wrapper">

    <!-- Include Sidebar Component -->
    <?php include '../includes/admin_sidebar.php'; ?>

    <!-- PAGE CONTENT -->
    <div class="content bg-light">
        <div class="top-navbar">
            <h5 class="fw-bold mb-0 text-dark">Kelola Data User</h5>
            <button class="btn btn-success fw-bold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-user-plus me-2"></i>Tambah User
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Daftar Pengguna</h5>
                    <span class="badge bg-secondary rounded-pill px-3 fs-6"><?= count($users) ?> User Terdaftar</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle border-top">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Kontak</th>
                                <th>Role</th>
                                <th>Bergabung</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($users)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data user.</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach($users as $u): ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?= $u['id'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php
                                            // Buat avatar inisial berdasarkan nama
                                            $inisial = strtoupper(substr($u['nama'], 0, 1));
                                            $bg = ($u['role'] === 'admin') ? '#1e293b' : '#198754';
                                            ?>
                                            <div class="avatar text-white" style="background-color:<?= $bg ?>;">
                                                <?= $inisial ?>
                                            </div>
                                            <span class="fw-semibold"><?= htmlspecialchars($u['nama']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div><small class="text-dark"><i class="fas fa-envelope text-muted me-1"></i><?= htmlspecialchars($u['email']) ?></small></div>
                                        <div><small class="text-dark"><i class="fas fa-phone text-muted me-1"></i><?= htmlspecialchars($u['no_hp'] ?? '-') ?></small></div>
                                    </td>
                                    <td>
                                        <?php if($u['role'] === 'admin'): ?>
                                            <span class="badge bg-dark px-3 rounded-pill">Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-25 text-success px-3 rounded-pill">User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?= date('d M Y', strtotime($u['created_at'] ?? 'now')) ?></td>
                                    <td class="text-center text-nowrap">
                                        <!-- Tombol Reset Password -->
                                        <button class="btn btn-sm btn-outline-warning rounded-circle" title="Reset Password"
                                            onclick="openResetModal(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['nama'])) ?>')">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <!-- Tombol Hapus -->
                                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini beserta semua datanya?');">
                                            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <?php else: ?>
                                            <!-- Tidak bisa hapus diri sendiri -->
                                            <button class="btn btn-sm btn-outline-secondary rounded-circle" disabled title="Tidak bisa menghapus diri sendiri">
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- End Main Container -->
    </div><!-- End Content -->
</div><!-- End Wrapper -->

<!-- MODAL TAMBAH USER -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header bg-success text-white rounded-top-4 py-3">
        <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah User Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <input type="hidden" name="action" value="add">
        <div class="modal-body p-4">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control bg-light" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control bg-light" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">No HP</label>
                <input type="text" name="no_hp" class="form-control bg-light" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control bg-light" required minlength="6">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select bg-light" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
        </div>
        <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success fw-bold px-4">Simpan User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL RESET PASSWORD -->
<div class="modal fade" id="resetModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header bg-warning text-dark rounded-top-4 py-3">
        <h5 class="modal-title fw-bold"><i class="fas fa-key me-2"></i>Reset Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <input type="hidden" name="action" value="reset">
        <input type="hidden" name="id" id="reset_id">
        <div class="modal-body p-4">
            <p>Reset password untuk: <strong id="reset_nama" class="text-dark"></strong></p>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password Baru</label>
                <input type="password" name="new_password" class="form-control bg-light" required minlength="6" placeholder="Minimal 6 karakter">
            </div>
        </div>
        <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning fw-bold px-4">Reset Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openResetModal(id, nama) {
        document.getElementById('reset_id').value = id;
        document.getElementById('reset_nama').innerText = nama;
        new bootstrap.Modal(document.getElementById('resetModal')).show();
    }
</script>
</body>
</html>
