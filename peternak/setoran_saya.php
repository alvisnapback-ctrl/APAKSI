<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'peternak') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Riwayat Setoran Saya";
$user_id = $_SESSION['user_id'];

// Get peternak_id
$q_pt = mysqli_query($conn, "SELECT id_peternak AS id FROM tbl_peternak WHERE user_id = $user_id");
$id_peternak = mysqli_fetch_assoc($q_pt)['id'] ?? 0;

$q_riwayat = mysqli_query($conn, "
    SELECT s.*, k.nama_kategori, k.harga_beli 
    FROM setoran_panen s
    JOIN kategori_produk k ON s.kategori_id = k.id
    WHERE s.id_peternak = $id_peternak
    ORDER BY s.tanggal_setor DESC
");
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
                <span class="navbar-brand mb-0 h1"><i class="fas fa-history text-primary me-2"></i> Log Setoran Panen
                    Anda</span>
            </nav>

            <div class="card card-table border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Detail Riwayat Transaksi</h5>
                    <?php if ($id_peternak > 0): ?>
                        <button type="button" class="btn btn-primary-custom shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#tambahModal">
                            <i class="fas fa-plus me-1"></i> Tambah Setoran Baru
                        </button>
                    <?php endif; ?>
                </div>

                <?php if (isset($_SESSION['msg'])): ?>
                    <div class="alert alert-success d-flex align-items-center m-3" role="alert" style="border-radius:12px;">
                        <i class="fas fa-check-circle me-2"></i>
                        <div><?= $_SESSION['msg'];
                        unset($_SESSION['msg']); ?></div>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['err'])): ?>
                    <div class="alert alert-danger d-flex align-items-center m-3" role="alert" style="border-radius:12px;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div><?= $_SESSION['err'];
                        unset($_SESSION['err']); ?></div>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-modern table-hover px-3">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">Pencatatan Masuk</th>
                                <th width="15%">Grade / Kategori</th>
                                <th width="10%" class="text-center">Vol (Ekor)</th>
                                <th width="10%" class="text-center">Berat/Timbangan</th>
                                <th width="15%" class="text-end">Estimasi Pendapatan</th>
                                <th width="11%">Bukti Foto</th>
                                <th width="11%">Info Tambahan</th>
                                <th width="11%">Approval Asosiasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($q_riwayat) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($q_riwayat)):
                                    ?>
                                    <tr>
                                        <td><span class="text-muted fw-bold">#<?= str_pad($no++, 3, '0', STR_PAD_LEFT) ?></span>
                                        </td>
                                        <td><i class="far fa-calendar-check text-success me-1"></i> <span
                                                class="fw-bold"><?= date('d M Y', strtotime($row['tanggal_setor'])) ?></span>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><i
                                                    class="fas fa-tag text-success me-1"></i>
                                                <?= $row['nama_kategori'] ?></span></td>
                                        <td class="text-center">
                                            <h6 class="mb-0 fw-bold text-primary">
                                                <?= number_format($row['jumlah_ekor'], 0, ',', '.') ?>
                                            </h6>
                                        </td>
                                        <td class="text-center"><span
                                                class="text-muted fw-bold"><?= $row['total_berat'] ? number_format($row['total_berat'], 1, ',', '.') . ' kg' : '-' ?></span>
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-bold text-success">
                                                Rp <?= number_format($row['jumlah_ekor'] * $row['harga_beli'], 0, ',', '.') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($row['bukti_kiloan']): ?>
                                                <a href="../uploads/bukti_kiloan/<?= htmlspecialchars($row['bukti_kiloan']) ?>"
                                                    target="_blank" class="badge bg-info text-white text-decoration-none">
                                                    <i class="fas fa-image me-1"></i> Lihat Foto
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><small
                                                class="text-muted fst-italic"><?= $row['keterangan'] ? $row['keterangan'] : '-' ?></small>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'diterima'): ?>
                                                <span class="badge badge-custom badge-success"><i
                                                        class="fas fa-check-double me-1"></i> Verified</span>
                                            <?php else: ?>
                                                <span class="badge badge-custom badge-warning"><i
                                                        class="fas fa-hourglass-half me-1"></i> Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            } else {
                                echo "<tr><td colspan='9' class='text-center py-5 text-muted'><i class='fas fa-clipboard-list fa-3x mb-3 d-block'></i> Belum ada aktivitas setoran.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Setoran Peternak -->
    <?php if ($id_peternak > 0): ?>
        <div class="modal fade" id="tambahModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-header bg-light border-0 py-3 px-4" style="border-radius: 16px 16px 0 0;">
                        <h5 class="modal-title fw-bold text-dark"><i class="fas fa-plus-circle text-success me-2"></i> Form
                            Setoran Panen Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="../proses/tambah_setoran_peternak.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_peternak" value="<?= $id_peternak ?>">
                        <div class="modal-body px-4 py-4">
                            <div class="mb-3">
                                <label class="form-label text-muted fw-bold small text-uppercase">Kategori Ayam</label>
                                <select name="kategori_id" id="kategori_id" class="form-select bg-light border-0" required
                                    style="border-radius:10px; padding: 12px;" onchange="hitungEstimasi()">
                                    <option value="" data-harga="0">-- Pilih Jenis --</option>
                                    <?php
                                    $q_k = mysqli_query($conn, "SELECT * FROM kategori_produk");
                                    while ($rk = mysqli_fetch_assoc($q_k)) {
                                        echo "<option value='" . $rk['id'] . "' data-harga='" . $rk['harga_beli'] . "'>" . htmlspecialchars($rk['nama_kategori']) . " - Harga Beli: Rp " . number_format($rk['harga_beli'], 0, ',', '.') . "/ekor</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted fw-bold small text-uppercase">Volume (Ekor)</label>
                                    <input type="number" name="jumlah_ekor" id="jumlah_ekor" class="form-control bg-light border-0" required
                                        min="1" style="border-radius:10px; padding: 12px;" oninput="hitungEstimasi()">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted fw-bold small text-uppercase">Tgl Setor</label>
                                    <input type="date" name="tanggal_setor" class="form-control bg-light border-0" required
                                        value="<?= date('Y-m-d') ?>" style="border-radius:10px; padding: 12px;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted fw-bold small text-uppercase">Timbangan/Berat Aktual
                                    (Kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="total_berat" required
                                    class="form-control bg-light border-0" placeholder="Misal: 100.5"
                                    style="border-radius:10px; padding: 12px;">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted fw-bold small text-uppercase">Foto Bukti Kiloan /
                                    Timbangan <span class="text-danger">*</span></label>
                                <input type="file" name="bukti_kiloan" class="form-control bg-light border-0" required
                                    accept="image/*" style="border-radius:10px; padding: 12px;">
                                <small class="text-muted">Upload foto timbangan hasil panen ayam Anda.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted fw-bold small text-uppercase">Keterangan Khusus</label>
                                <textarea name="keterangan" class="form-control bg-light border-0" rows="2"
                                    style="border-radius:10px; padding: 12px;"></textarea>
                            </div>

                            <!-- Real-time Estimation Box -->
                            <div class="mt-4 p-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 d-none justify-content-between align-items-center" id="estimasiBox">
                                <div>
                                    <h6 class="text-success fw-bold mb-0 text-uppercase small" style="font-size: 11px; letter-spacing: 0.5px;">Estimasi Pembayaran Diterima</h6>
                                    <small class="text-muted" style="font-size: 10px;">Estimasi berdasarkan volume & harga beli</small>
                                </div>
                                <h4 class="text-success fw-bold mb-0" id="estimasiDisplay">Rp 0</h4>
                            </div>
                        </div>
                        <div class="modal-footer border-0 px-4 pb-4">
                            <button type="button" class="btn btn-light rounded-pill px-4"
                                data-bs-dismiss="modal">Batalkan</button>
                            <button type="submit" name="simpan" class="btn btn-primary-custom rounded-pill px-4">Kirim ke
                                Asosiasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function hitungEstimasi() {
            const selectKategori = document.getElementById('kategori_id');
            const optionTerpilih = selectKategori.options[selectKategori.selectedIndex];
            const hargaBeli = parseFloat(optionTerpilih.getAttribute('data-harga')) || 0;
            const jumlahEkor = parseInt(document.getElementById('jumlah_ekor').value) || 0;
            
            const totalEstimasi = hargaBeli * jumlahEkor;
            
            const estimasiBox = document.getElementById('estimasiBox');
            const estimasiDisplay = document.getElementById('estimasiDisplay');
            
            if (jumlahEkor > 0 && hargaBeli > 0) {
                estimasiBox.classList.remove('d-none');
                estimasiBox.classList.add('d-flex');
                estimasiDisplay.innerText = "Rp " + totalEstimasi.toLocaleString('id-ID');
            } else {
                estimasiBox.classList.remove('d-flex');
                estimasiBox.classList.add('d-none');
            }
        }
    </script>
</body>

</html>