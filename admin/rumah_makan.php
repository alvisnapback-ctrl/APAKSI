<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Data Rumah Makan";

// Query updated to join tbl_rumah_makan and tbl_user
$query = "SELECT rm.*, u.username, u.No_telp, u.Alamat, u.status, u.id_user FROM tbl_rumah_makan rm JOIN tbl_user u ON rm.user_id = u.id_user ORDER BY u.status='pending' DESC, rm.nama_rum ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?> - Peternakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>

<body>
    <div class="wrapper">
        <?php include '../includes/sidebar.php'; ?>
        <div id="content">
            <nav class="navbar navbar-custom d-flex justify-content-between align-items-center">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-store text-warning me-2"></i> Klien Rumah Makan</span>
                <button type="button" class="btn btn-primary-custom shadow-sm text-white" style="background: linear-gradient(135deg, var(--secondary), #d97706); box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);" data-bs-toggle="modal" data-bs-target="#modalTambahRM">
                    <i class="fas fa-plus me-1"></i> Tambah Rumah Makan
                </button>
            </nav>

            <div class="card card-table border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Daftar Pelanggan Rumah makan</h5>
                </div>
                <?php if (isset($_SESSION['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <?= $_SESSION['msg']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['msg']); endif; ?>
                <?php if (isset($_SESSION['err'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <?= $_SESSION['err']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['err']); endif; ?>
                <div class="table-responsive">
                    <table class="table table-modern table-hover px-3">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Rumah Makan</th>
                                <th>Person In Charge (PIC)</th>
                                <th>Kontak / Telp</th>
                                <th>Alamat Pengiriman Default</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr <?php if($row['status'] == 'pending') echo 'class="table-warning"'; ?>>
                                    <td><span class="text-muted fw-bold"><?= $no++ ?></span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center me-3"
                                                style="width: 40px; height: 40px;">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold fs-6 d-block"><?= htmlspecialchars($row['nama_rum']) ?></span>
                                                <small class="text-muted">@<?= htmlspecialchars($row['username']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><i class="fas fa-user-tie text-muted me-1"></i> <?= htmlspecialchars($row['kontak_person']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><i
                                                class="fas fa-phone-alt text-success me-1"></i> <?= htmlspecialchars($row['No_telp']) ?></span>
                                    </td>
                                    <td><span class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i>
                                            <?= htmlspecialchars($row['Alamat']) ?></span></td>
                                    <td>
                                        <?php if($row['status']=='pending'): ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($row['status']=='pending'): ?>
                                            <form method="POST" action="../proses/proses_approval.php" class="d-flex gap-1 align-items-center">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="user_id" value="<?= $row['id_user'] ?>">
                                                <input type="hidden" name="redirect_url" value="../admin/rumah_makan.php">
                                                <input type="text" name="voucher" class="form-control form-control-sm" placeholder="Kode Voucher" required style="max-width: 100px;">
                                                <button class="btn btn-success btn-sm" type="submit">ACC</button>
                                            </form>
                                        <?php endif; ?>
                                        <!-- delete button - for all status -->
                                        <form method="POST" action="../proses/proses_approval.php" onsubmit="return confirm('Yakin ingin menghapus akun ini?');" class="mt-1">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="user_id" value="<?= $row['id_user'] ?>">
                                            <input type="hidden" name="level" value="rumah_makan">
                                            <input type="hidden" name="redirect_url" value="../admin/rumah_makan.php">
                                            <button class="btn btn-danger btn-sm" type="submit" style="width: 38px; height: 38px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($result) == 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted"><i
                                            class="fas fa-store-slash fa-3x mb-3 d-block"></i> Belum ada pelanggan terdaftar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Rumah Makan -->
    <div class="modal fade" id="modalTambahRM" tabindex="-1" aria-labelledby="modalTambahRMLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-light border-0 py-3 px-4" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-dark" id="modalTambahRMLabel">
                        <i class="fas fa-store text-warning me-2"></i> Tambah Rumah Makan Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../proses/proses_tambah_mitra.php" method="POST">
                    <input type="hidden" name="level" value="rumah_makan">
                    <div class="modal-body px-4 py-4">
                        <h6 class="text-warning mb-3"><i class="fas fa-info-circle me-1"></i> Informasi Akun</h6>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">NAMA RUMAH MAKAN</label>
                            <input type="text" name="nama_rum" class="form-control" required placeholder="Ex: RM Padang Sederhana">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">USERNAME LOGIN</label>
                                <input type="text" name="username" class="form-control" required placeholder="Cth: rm_sederhana">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">PASSWORD</label>
                                <input type="password" name="password" class="form-control" required placeholder="Min 6 karakter">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">KONTAK TELP / WA RUMAH MAKAN</label>
                            <input type="text" name="no_telp" class="form-control" required placeholder="No Telp Restoran">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">ALAMAT PENGIRIMAN (DEFAULT)</label>
                            <textarea name="alamat" class="form-control" rows="2" required placeholder="Alamat lengkap tujuan pengiriman unggas rutin"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-muted small fw-bold">NAMA PIC (Person in Charge)</label>
                            <input type="text" name="kontak_person" class="form-control" required placeholder="Nama pengelola / pemilik yang dapat dihubungi">
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batalkan</button>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 text-white" style="background: linear-gradient(135deg, var(--secondary), #d97706); box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);">Simpan Mitra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>