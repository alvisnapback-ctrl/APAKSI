<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Setoran Panen Peternak";

$q_setoran = mysqli_query($conn, "
    SELECT s.*, p.nama_kandang as luas_kandang, p.nama_peternak as nama_lengkap, k.nama_kategori, k.harga_beli 
    FROM setoran_panen s
    JOIN tbl_peternak p ON s.id_peternak = p.id_peternak
    JOIN tbl_user u ON p.user_id = u.id_user
    JOIN kategori_produk k ON s.kategori_id = k.id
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

            <nav class="navbar navbar-custom d-flex justify-content-between align-items-center">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-truck-loading text-success me-2"></i> Pencatatan Setoran Panen</span>
                <button type="button" class="btn btn-primary-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="fas fa-plus me-1"></i> Tambah Setoran Baru
                </button>
            </nav>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-success d-flex align-items-center" role="alert" style="border-radius:12px;">
                    <i class="fas fa-check-circle me-2"></i>
                    <div><?= $_SESSION['msg'];
                    unset($_SESSION['msg']); ?></div>
                </div>
            <?php endif; ?>

            <div class="card card-table border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Daftar Pemasukan Ayam</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Masuk</th>
                                <th>Mitra Peternak</th>
                                <th>Kategori Ayam</th>
                                <th>Volume (Ekor)</th>
                                <th>Berat (Kg)</th>
                                <th class="text-end">Estimasi Bayar</th>
                                <th>Bukti Foto</th>
                                <th>Status Input</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($q_setoran) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($q_setoran)):
                                    ?>
                                    <tr>
                                        <td><span class="text-muted">#<?= $no++ ?></span></td>
                                        <td><span class="fw-bold"><?= date('d M Y', strtotime($row['tanggal_setor'])) ?></span>
                                        </td>
                                        <td>
                                            <div><i
                                                    class="fas fa-user-circle text-muted me-2"></i><strong><?= $row['nama_lengkap'] ?></strong>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><i
                                                    class="fas fa-tag text-success"></i> <?= $row['nama_kategori'] ?></span>
                                        </td>
                                        <td>
                                            <h6 class="mb-0 fw-bold text-primary">
                                                <?= number_format($row['jumlah_ekor'], 0, ',', '.') ?>
                                            </h6>
                                        </td>
                                        <td><?= $row['total_berat'] ? number_format($row['total_berat'], 1, ',', '.') . ' kg' : '-' ?>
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
                                                    <i class="fas fa-image me-1"></i> Buka Foto
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'diterima'): ?>
                                                <span class="badge badge-custom badge-success"><i
                                                        class="fas fa-check-circle me-1"></i> Diterima & Masuk Stok</span>
                                            <?php else: ?>
                                                <span class="badge badge-custom badge-warning"><i class="fas fa-clock me-1"></i>
                                                    Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <form action="../proses/verifikasi_setoran.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="id_setoran" value="<?= $row['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm"
                                                        onclick="return confirm('Verifikasi dan masukkan data ini ke stok gudang?');">
                                                        <i class="fas fa-check me-1"></i> Verifikasi</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fas fa-lock"></i> Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            } else {
                                echo "<tr><td colspan='10' class='text-center py-5 text-muted'><i class='fas fa-folder-open fa-3x mb-3 d-block'></i> Belum ada data setoran.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Setoran Modern UI -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-light border-0 py-3 px-4" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-plus-circle text-success me-2"></i> Form
                        Setoran Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../proses/tambah_setoran.php" method="POST">
                    <div class="modal-body px-4 py-4">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Peternak Pengirim</label>
                            <select name="id_peternak" class="form-select bg-light border-0" required
                                style="border-radius:10px; padding: 12px;">
                                <option value="">-- Plilh Mitra Peternak --</option>
                                <?php
                                $q_p = mysqli_query($conn, "SELECT p.id_peternak as id, p.nama_peternak as nama_lengkap FROM tbl_peternak p JOIN tbl_user u ON p.user_id = u.id_user");
                                while ($rp = mysqli_fetch_assoc($q_p)) {
                                    echo "<option value='" . $rp['id'] . "'>" . $rp['nama_lengkap'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Kategori Ayam</label>
                            <select name="kategori_id" id="kategori_id" class="form-select bg-light border-0" required
                                style="border-radius:10px; padding: 12px;" onchange="hitungEstimasiAdmin()">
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
                                    min="1" style="border-radius:10px; padding: 12px;" oninput="hitungEstimasiAdmin()">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-bold small text-uppercase">Tgl Setor</label>
                                <input type="date" name="tanggal_setor" class="form-control bg-light border-0" required
                                    value="<?= date('Y-m-d') ?>" style="border-radius:10px; padding: 12px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Total Berat Aktual (Kg)
                                <span class="fw-normal text-lowercase">- Opsional</span></label>
                            <input type="number" step="0.01" name="total_berat" class="form-control bg-light border-0"
                                placeholder="Misal: 100.5" style="border-radius:10px; padding: 12px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Keterangan Khusus</label>
                            <textarea name="keterangan" class="form-control bg-light border-0" rows="2"
                                style="border-radius:10px; padding: 12px;"></textarea>
                        </div>

                        <!-- Real-time Estimation Box -->
                        <div class="mt-4 p-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 d-none justify-content-between align-items-center" id="estimasiBox">
                            <div>
                                <h6 class="text-success fw-bold mb-0 text-uppercase small" style="font-size: 11px; letter-spacing: 0.5px;">Estimasi Pembayaran Ke Peternak</h6>
                                <small class="text-muted" style="font-size: 10px;">Estimasi berdasarkan volume & harga beli</small>
                            </div>
                            <h4 class="text-success fw-bold mb-0" id="estimasiDisplay">Rp 0</h4>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Batalkan</button>
                        <button type="submit" name="simpan" class="btn btn-primary-custom rounded-pill px-4">Simpan
                            Kedalam Stok</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function hitungEstimasiAdmin() {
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