<?php
session_start();
if (!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'pimpinan')) {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Kelola Kurir";

// Proses Tambah Kurir
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $password = md5($_POST['password']);

    // Cek username
    $cek = mysqli_query($conn, "SELECT id_user FROM tbl_user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        mysqli_begin_transaction($conn);
        try {
            $q_user = "INSERT INTO tbl_user (username, password, level, No_telp, status) VALUES ('$username', '$password', 'kurir', '$no_hp', 'aktif')";
            mysqli_query($conn, $q_user);
            $user_id = mysqli_insert_id($conn);

            $q_kurir = "INSERT INTO tbl_kurir (user_id, nama_kurir, no_telp) VALUES ($user_id, '$nama', '$no_hp')";
            mysqli_query($conn, $q_kurir);

            mysqli_commit($conn);
            $sukses = "Data kurir berhasil ditambahkan!";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = "Gagal menambah data: " . $e->getMessage();
        }
    }
}

// Proses Hapus Kurir
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, "DELETE FROM tbl_kurir WHERE user_id=$id");
        mysqli_query($conn, "DELETE FROM tbl_user WHERE id_user=$id AND level='kurir'");
        mysqli_commit($conn);
        $sukses = "Data kurir berhasil dihapus!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Gagal menghapus data!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Peternakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>

<body>
    <div class="wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <div id="content">
            <nav class="navbar navbar-custom d-flex justify-content-between align-items-center mb-4">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-motorcycle text-primary me-2"></i> <?= $title ?></span>
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-primary-custom btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <i class="fas fa-plus me-1"></i> Tambah Kurir
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama_lengkap']) ?>&background=15803d&color=fff" class="rounded-circle me-2" width="32">
                            Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 12px;">
                            <li><a class="dropdown-item" href="../proses/logout.php"><i class="fas fa-sign-out-alt text-danger me-2"></i> Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <?php if (isset($sukses)): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= $sukses ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card card-table">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Daftar Kurir</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>No. HP</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT k.*, u.username, u.id_user FROM tbl_kurir k JOIN tbl_user u ON k.user_id = u.id_user ORDER BY k.id_kurir DESC");
                                while ($row = mysqli_fetch_assoc($query)):
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($row['nama_kurir']) ?></td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['username']) ?></span></td>
                                        <td><?= htmlspecialchars($row['no_telp']) ?></td>
                                        <td class="text-center">
                                            <a href="?hapus=<?= $row['id_user'] ?>" class="btn btn-danger btn-sm rounded-pill shadow-sm" onclick="return confirm('Yakin ingin menghapus kurir ini?')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php if (mysqli_num_rows($query) == 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data kurir.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 15px;">
                <div class="modal-header bg-light border-0" style="border-radius: 15px 15px 0 0;">
                    <h5 class="modal-title fw-bold text-primary"><i class="fas fa-motorcycle me-2"></i> Tambah Kurir</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small uppercase">Nama Lengkap</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                <input type="text" name="nama" class="form-control hover-scale" required placeholder="Masukkan nama kurir">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small uppercase">Username</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="username" class="form-control hover-scale" required placeholder="Buat username unik">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small uppercase">Password</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control hover-scale" required placeholder="Masukkan kata sandi">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small uppercase">No. HP/WA</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="text" name="no_hp" class="form-control hover-scale" required placeholder="0812xxxxxx">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light" style="border-radius: 0 0 15px 15px;">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah" class="btn btn-primary rounded-pill px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
