<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Data Peternak";

// Query updated to join tbl_peternak and tbl_user
$query = mysqli_query($conn, "SELECT p.*, u.username, u.No_telp, u.Alamat, u.status, u.id_user FROM tbl_peternak p JOIN tbl_user u ON p.user_id = u.id_user ORDER BY u.status='pending' DESC, p.nama_peternak ASC");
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
                <span class="navbar-brand mb-0 h1"><i class="fas fa-users text-primary me-2"></i> Area Mitra
                    Peternak</span>
                <button type="button" class="btn btn-primary-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPeternak">
                    <i class="fas fa-plus me-1"></i> Tambah Peternak
                </button>
            </nav>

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

            <div class="card card-table border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Daftar Mitra Anggota Asosiasi</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern table-hover px-3">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Profil Peternak</th>
                                <th>No HP / Kontak</th>
                                <th>Alamat Operasional</th>
                                <th>Kandang / Kapasitas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                                <th>Tgl Bergabung</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($query)):
                                ?>
                                <tr <?php if($row['status'] == 'pending') echo 'class="table-warning"'; ?>>
                                    <td><span class="text-muted fw-bold"><?= $no++ ?></span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama_peternak']) ?>&background=3b82f6&color=fff"
                                                class="rounded-circle me-3" width="40">
                                            <div>
                                                <span class="fw-bold d-block"><?= htmlspecialchars($row['nama_peternak']) ?></span>
                                                <small class="text-muted">@<?= htmlspecialchars($row['username']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><i
                                                class="fas fa-phone-alt text-success me-1"></i> <?= htmlspecialchars($row['No_telp']) ?></span>
                                    </td>
                                    <td><span class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i>
                                            <?= htmlspecialchars($row['Alamat']) ?></span></td>
                                    <td>
                                        <span class="fw-bold d-block"><?= htmlspecialchars($row['nama_kandang']) ?></span>
                                        <small class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-0.5">
                                            <i class="fas fa-boxes me-1"></i> <?= number_format($row['kapasitas_bulanan'], 0, ',', '.') ?> ekor/bln
                                        </small>
                                    </td>
                                    <td>
                                        <?php if($row['status']=='pending'): ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($row['status']=='pending'): ?>
                                            <!-- approval form -->
                                            <form method="POST" action="../proses/proses_approval.php" class="d-flex gap-1 align-items-center">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="user_id" value="<?= $row['id_user'] ?>">
                                                <input type="hidden" name="redirect_url" value="../admin/peternak.php">
                                                <input type="text" name="voucher" class="form-control form-control-sm" placeholder="Kode Voucher" required style="max-width: 100px;">
                                                <button class="btn btn-success btn-sm" type="submit">ACC</button>
                                            </form>
                                        <?php endif; ?>
                                        <!-- delete button - for all status -->
                                        <form method="POST" action="../proses/proses_approval.php" onsubmit="return confirm('Yakin ingin menghapus akun ini?');" class="mt-1">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="user_id" value="<?= $row['id_user'] ?>">
                                            <input type="hidden" name="level" value="peternak">
                                            <input type="hidden" name="redirect_url" value="../admin/peternak.php">
                                            <button class="btn btn-danger btn-sm" type="submit" style="width: 38px; height: 38px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td><i class="far fa-calendar-alt text-muted me-1"></i>
                                        <?= date('d M Y', strtotime($row['tanggal_bergabung'])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($query) == 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted"><i
                                            class="fas fa-users-slash fa-3x mb-3 d-block"></i> Belum ada mitra terdaftar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Peternak -->
    <div class="modal fade" id="modalTambahPeternak" tabindex="-1" aria-labelledby="modalTambahPeternakLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-light border-0 py-3 px-4" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-dark" id="modalTambahPeternakLabel">
                        <i class="fas fa-hat-cowboy text-success me-2"></i> Tambah Peternak Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../proses/proses_tambah_mitra.php" method="POST">
                    <input type="hidden" name="level" value="peternak">
                    <div class="modal-body px-4 py-4">
                        <h6 class="text-success mb-3"><i class="fas fa-info-circle me-1"></i> Informasi Akun</h6>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">NAMA LENGKAP PETERNAK</label>
                            <input type="text" name="nama_peternak" class="form-control" required placeholder="Sesuai KTP">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">USERNAME LOGIN</label>
                                <input type="text" name="username" class="form-control" required placeholder="Cth: asep_farm">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">PASSWORD</label>
                                <input type="password" name="password" class="form-control" required placeholder="Min 6 karakter">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">NO. HANDPHONE / WA</label>
                            <input type="text" name="no_telp" class="form-control" required placeholder="0812xxxxxxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">ALAMAT LENGKAP KANDANG</label>
                            <textarea name="alamat" class="form-control" rows="2" required placeholder="Alamat tinggal/operasional kandang"></textarea>
                        </div>

                        <h6 class="text-success mb-3 mt-4"><i class="fas fa-warehouse me-1"></i> Detail Kandang</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">NAMA KANDANG</label>
                                <input type="text" name="nama_kandang" class="form-control" required placeholder="Cth: Kandang Asep 1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">KAPASITAS BULANAN (EKOR)</label>
                                <input type="number" name="kapasitas_bulanan" class="form-control" required placeholder="Cth: 5000" min="0">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-muted small fw-bold">TANGGAL BERGABUNG</label>
                            <input type="date" name="tanggal_bergabung" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batalkan</button>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Mitra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>