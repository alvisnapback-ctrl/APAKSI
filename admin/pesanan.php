<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Detail Pesanan Masuk & Proses";

$q_pesanan = mysqli_query($conn, "
    SELECT p.*, r.kontak_person, r.nama_rum as nama_rm, d.jumlah_ekor, k.nama_kategori, k.id as id_kategori, pg.foto_bukti 
    FROM pesanan p
    JOIN tbl_rumah_makan r ON p.id_rumah_makan = r.id_rum
    JOIN tbl_user u ON r.user_id = u.id_user
    JOIN detail_pesanan d ON p.id = d.id_pesanan
    JOIN kategori_produk k ON d.kategori_id = k.id
    LEFT JOIN pengiriman pg ON p.id = pg.id_pesanan
    ORDER BY p.tanggal_pesan DESC
");

$kurir_list = [];
$q_kurir = mysqli_query($conn, "SELECT u.id_user as id, k.nama_kurir as nama_lengkap FROM tbl_kurir k JOIN tbl_user u ON k.user_id = u.id_user");
if ($q_kurir) {
    while ($row_k = mysqli_fetch_assoc($q_kurir)) {
        $kurir_list[] = $row_k;
    }
}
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

            <nav class="navbar navbar-custom">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-shopping-cart text-primary me-2"></i> Manajemen
                    Pesanan</span>
            </nav>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-success d-flex align-items-center" role="alert" style="border-radius:12px;">
                    <i class="fas fa-check-circle me-2"></i>
                    <div><?= $_SESSION['msg'];
                    unset($_SESSION['msg']); ?></div>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['err'])): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert" style="border-radius:12px;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div><?= $_SESSION['err'];
                    unset($_SESSION['err']); ?></div>
                </div>
            <?php endif; ?>

            <div class="card card-table">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Monitoring List Pesanan</h5>
                    <span class="badge bg-primary rounded-pill px-3 py-2">Real-Time Update</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>Info Tanggal</th>
                                <th>Item (Ayam)</th>
                                <th>Jml</th>
                                <th>Total Bayar</th>
                                <th>Bukti Foto</th>
                                <th>Status Transaksi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($q_pesanan) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($q_pesanan)):
                                    ?>
                                    <tr>
                                        <td><span class="text-muted">#<?= str_pad($no++, 3, '0', STR_PAD_LEFT) ?></span></td>
                                        <td>
                                            <strong><?= $row['nama_rm'] ?></strong><br>
                                            <small class="text-muted"><i class="fas fa-phone-alt ms-1 me-1 text-success"></i>
                                                <?= $row['kontak_person'] ?></small>
                                        </td>
                                        <td>
                                            <div><small class="text-muted">Pesan:
                                                </small><strong><?= date('d M Y', strtotime($row['tanggal_pesan'])) ?></strong>
                                            </div>
                                            <div><small class="text-muted">Kirim: </small><span
                                                    class="text-danger fw-bold"><?= date('d M Y', strtotime($row['tanggal_kirim'])) ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border"><i
                                                    class="fas fa-tag text-success"></i> <?= $row['nama_kategori'] ?></span>
                                        </td>
                                        <td>
                                            <h5 class="mb-0 fw-bold"><?= $row['jumlah_ekor'] ?></h5>
                                        </td>
                                        <td class="text-success fw-bold">Rp
                                            <?= number_format($row['total_harga'], 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($row['foto_bukti'])): ?>
                                                <a href="../uploads/<?= htmlspecialchars($row['foto_bukti']) ?>"
                                                    target="_blank" class="badge bg-info text-white text-decoration-none">
                                                    <i class="fas fa-image me-1"></i> Buka Foto
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($row['status_pesanan'] == 'pesan')
                                                echo '<span class="badge badge-custom badge-secondary"><i class="fas fa-clock fs-6"></i> Baru</span>';
                                            elseif ($row['status_pesanan'] == 'diproses')
                                                echo '<span class="badge badge-custom badge-primary"><i class="fas fa-box-open fs-6"></i> Diproses</span>';
                                            elseif ($row['status_pesanan'] == 'dikirim')
                                                echo '<span class="badge badge-custom badge-info"><i class="fas fa-truck fs-6"></i> Dikirim</span>';
                                            elseif ($row['status_pesanan'] == 'selesai')
                                                echo '<span class="badge badge-custom badge-success"><i class="fas fa-check-circle fs-6"></i> Selesai</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status_pesanan'] == 'pesan'): ?>
                                                <form action="../proses/proses_pesanan.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="id_pesanan" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="kategori_id" value="<?= $row['id_kategori'] ?>">
                                                    <input type="hidden" name="jumlah_ekor" value="<?= $row['jumlah_ekor'] ?>">
                                                    <input type="hidden" name="action" value="proses">
                                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm"
                                                        onclick="return confirm('Proses pesanan ini? Stok akan otomatis dikurangi.');">Proses
                                                        Stok <i class="fas fa-arrow-right ms-1"></i></button>
                                                </form>
                                            <?php elseif ($row['status_pesanan'] == 'diproses'): ?>
                                                <form action="../proses/proses_pesanan.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="id_pesanan" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="action" value="kirim">
                                                    <select name="id_kurir"
                                                        class="form-select form-select-sm d-inline-block w-auto mb-2" required>
                                                        <option value="">-- Pilih Kurir --</option>
                                                        <?php foreach ($kurir_list as $k): ?>
                                                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_lengkap']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select><br>
                                                    <button type="submit"
                                                        class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm"><i
                                                            class="fas fa-motorcycle"></i> Kirim Kurir</button>
                                                </form>
                                            <?php elseif ($row['status_pesanan'] == 'dikirim'): ?>
                                                <form action="../proses/proses_pesanan.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="id_pesanan" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="action" value="selesai">
                                                    <button type="submit"
                                                        class="btn btn-sm btn-success rounded-pill px-3 shadow-sm"><i
                                                            class="fas fa-check"></i> Selesai</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fas fa-lock"></i> Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            } else {
                                echo "<tr><td colspan='9' class='text-center py-5 text-muted'><i class='fas fa-folder-open fa-3x mb-3 d-block'></i> Belum ada pesanan masuk.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>