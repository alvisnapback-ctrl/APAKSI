<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'peternak') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Rekap Laporan Panen Saya";
$user_id = $_SESSION['user_id'];

// Get peternak data (ikuti pola dashboard.php - tanpa JOIN)
$q_pt = mysqli_query($conn, "SELECT id_peternak, nama_peternak FROM tbl_peternak WHERE user_id = $user_id");
if ($q_pt && mysqli_num_rows($q_pt) > 0) {
    $peternak = mysqli_fetch_assoc($q_pt);
    $id_peternak    = $peternak['id_peternak'];
    $nama_peternak  = $peternak['nama_peternak'];
} else {
    $id_peternak   = 0;
    $nama_peternak = $_SESSION['nama'] ?? 'Peternak';
}

$tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-t');

// Query rekap per kategori (hanya setoran yang diterima)
$q_rekap = mysqli_query($conn, "
    SELECT 
        k.nama_kategori,
        k.harga_beli,
        COUNT(s.id) AS jumlah_transaksi,
        SUM(s.jumlah_ekor) AS total_ekor,
        SUM(s.total_berat) AS total_berat,
        SUM(s.jumlah_ekor * k.harga_beli) AS total_pembayaran
    FROM setoran_panen s
    JOIN kategori_produk k ON s.kategori_id = k.id
    WHERE s.id_peternak = $id_peternak
      AND s.tanggal_setor BETWEEN '$tgl_awal' AND '$tgl_akhir'
      AND s.status = 'diterima'
    GROUP BY k.id, k.nama_kategori, k.harga_beli
    ORDER BY k.nama_kategori
");

$rekap_data = [];
$grand_total_ekor       = 0;
$grand_total_berat      = 0;
$grand_total_bayar      = 0;
$grand_total_transaksi  = 0;
while ($row = mysqli_fetch_assoc($q_rekap)) {
    $rekap_data[] = $row;
    $grand_total_ekor      += $row['total_ekor'];
    $grand_total_berat     += $row['total_berat'];
    $grand_total_bayar     += $row['total_pembayaran'];
    $grand_total_transaksi += $row['jumlah_transaksi'];
}

// Query detail transaksi (semua status)
$q_detail = mysqli_query($conn, "
    SELECT 
        s.tanggal_setor,
        k.nama_kategori,
        k.harga_beli,
        s.jumlah_ekor,
        s.total_berat,
        s.status,
        (s.jumlah_ekor * k.harga_beli) AS estimasi_bayar
    FROM setoran_panen s
    JOIN kategori_produk k ON s.kategori_id = k.id
    WHERE s.id_peternak = $id_peternak
      AND s.tanggal_setor BETWEEN '$tgl_awal' AND '$tgl_akhir'
    ORDER BY s.tanggal_setor DESC
");

$detail_data = [];
while ($row = mysqli_fetch_assoc($q_detail)) {
    $detail_data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?> - APAKSI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .report-sheet {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }
        .report-header { position: relative; margin-bottom: 30px; }
        .report-header h3 { color: #0f172a; font-weight: 800; letter-spacing: -0.5px; }
        .report-header .divider {
            height: 3px;
            background: linear-gradient(to right, #15803d, #22c55e);
            margin: 15px auto; border-radius: 2px; width: 100%;
        }
        .report-table-title {
            font-size: 1.05rem; font-weight: 700; margin-bottom: 14px;
            display: flex; align-items: center; gap: 8px;
        }
        .table-report {
            width: 100%; border-collapse: collapse; margin-top: 8px;
            background-color: #ffffff; border-radius: 8px; overflow: hidden;
        }
        .table-report th {
            font-weight: 600; text-transform: uppercase; font-size: 0.78rem;
            letter-spacing: 0.5px; padding: 13px 16px; color: #ffffff;
        }
        .table-report td {
            padding: 11px 16px; font-size: 0.92rem; color: #334155; vertical-align: middle;
        }
        .table-green { border: 1px solid #16a34a; }
        .table-green th { background-color: #15803d !important; border: 1px solid #15803d; }
        .table-green td { border: 1px solid #bbf7d0; }
        .table-green tbody tr:nth-child(even) { background-color: #f0fdf4; }
        .table-green tbody tr:hover { background-color: #dcfce7; }
        .table-slate { border: 1px solid #94a3b8; }
        .table-slate th { background-color: #475569 !important; border: 1px solid #475569; }
        .table-slate td { border: 1px solid #e2e8f0; }
        .table-slate tbody tr:nth-child(even) { background-color: #f8fafc; }
        .table-slate tbody tr:hover { background-color: #f1f5f9; }
        .grand-total-row td {
            background-color: #f0fdf4 !important; font-weight: 700; color: #14532d !important;
            border-top: 2px solid #16a34a !important; border-bottom: 3px double #16a34a !important;
            font-size: 0.98rem;
        }
        .summary-card {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1px solid #86efac; border-radius: 14px; padding: 22px 28px;
        }
        .summary-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px dashed #86efac;
        }
        .summary-item:last-child { border-bottom: none; padding-top: 16px; }
        .summary-label { font-size: 0.9rem; font-weight: 600; color: #166534; }
        .summary-value { font-size: 1rem; font-weight: 700; color: #14532d; }
        .summary-total { font-size: 1.25rem; font-weight: 800; color: #15803d; }
        .badge-verified {
            background-color: #dcfce7; color: #166534; border: 1px solid #86efac;
            font-size: 0.78rem; padding: 4px 10px; border-radius: 20px; font-weight: 600;
        }
        .badge-pending {
            background-color: #fef9c3; color: #854d0e; border: 1px solid #fde047;
            font-size: 0.78rem; padding: 4px 10px; border-radius: 20px; font-weight: 600;
        }
        @media print {
            body { background: #ffffff !important; color: #000000 !important;
                -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            body * { visibility: hidden; }
            #printArea, #printArea * { visibility: visible; }
            #printArea { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 20px; }
            .report-sheet { border: none !important; box-shadow: none !important; padding: 0 !important; background: transparent !important; }
            #sidebar, .navbar-custom, .btn-print, .form-container { display: none !important; }
            .table-green th { background-color: #15803d !important; color: #ffffff !important; }
            .table-slate th { background-color: #475569 !important; color: #ffffff !important; }
            .table-green tbody tr:nth-child(even) { background-color: #f0fdf4 !important; }
            .table-slate tbody tr:nth-child(even) { background-color: #f8fafc !important; }
            .grand-total-row td { background-color: #f0fdf4 !important; }
            .summary-card { background: #f0fdf4 !important; border: 1px solid #86efac !important; }
            .table-report { page-break-inside: avoid; }
            tr { page-break-inside: avoid; page-break-after: auto; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <?php include '../includes/sidebar.php'; ?>
        <div id="content">
            <nav class="navbar navbar-custom">
                <span class="navbar-brand mb-0 h1">
                    <i class="fas fa-file-invoice-dollar text-success me-2"></i> Rekap Laporan Panen Saya
                </span>
            </nav>

            <?php if ($id_peternak == 0): ?>
                <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 15px;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Profil Peternak Anda belum lengkap. Silakan hubungi Admin untuk melengkapi data.
                </div>
            <?php else: ?>

            <!-- Filter Form -->
            <div class="card border-0 shadow-sm mb-4 form-container" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <form action="" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-bold small text-uppercase">Rentang Awal</label>
                            <input type="date" name="tgl_awal" class="form-control bg-light border-0"
                                value="<?= $tgl_awal ?>" required style="border-radius:12px;padding:10px 15px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-bold small text-uppercase">Rentang Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control bg-light border-0"
                                value="<?= $tgl_akhir ?>" required style="border-radius:12px;padding:10px 15px;">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary-custom w-100" style="padding:10px 15px;">
                                <i class="fas fa-filter me-2"></i> Terapkan Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Print Area -->
            <div id="printArea">
                <div class="report-sheet">

                    <!-- Kop Laporan -->
                    <div class="report-header text-center">
                        <h3 class="mb-1">ASOSIASI PETERNAK AYAM KAMPUNG SINGAPARNA</h3>
                        <p class="text-muted mb-0 small">Singaparna, Tasikmalaya, Jawa Barat | Email: apaksi.singaparna@gmail.com</p>
                        <div class="divider"></div>
                        <h4 class="fw-bold text-dark text-uppercase mb-1">Rekap Laporan Hasil Panen</h4>
                        <p class="fw-semibold text-success mb-2"><?= htmlspecialchars($nama_peternak) ?></p>
                        <div class="d-inline-block px-3 py-1 bg-light border rounded-pill text-muted small fw-semibold">
                            Periode: <?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- Rekap per Kategori -->
                        <div class="col-lg-7">
                            <h5 class="report-table-title text-success">
                                <i class="fas fa-layer-group"></i> Rekap Panen per Kategori
                                <span class="badge bg-success ms-1" style="font-size:0.72rem;">Hanya Terverifikasi</span>
                            </h5>
                            <div class="table-responsive">
                                <table class="table-report table-green">
                                    <thead>
                                        <tr>
                                            <th>Kategori</th>
                                            <th class="text-center" style="width:15%;">Transaksi</th>
                                            <th class="text-center" style="width:18%;">Ekor</th>
                                            <th class="text-center" style="width:18%;">Berat (Kg)</th>
                                            <th class="text-end" style="width:22%;">Total Bayar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($rekap_data) > 0): ?>
                                            <?php foreach ($rekap_data as $row): ?>
                                                <tr>
                                                    <td class="fw-bold"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                                    <td class="text-center text-muted"><?= $row['jumlah_transaksi'] ?>x</td>
                                                    <td class="text-center fw-bold text-primary">
                                                        <?= number_format($row['total_ekor'], 0, ',', '.') ?>
                                                    </td>
                                                    <td class="text-center text-muted">
                                                        <?= $row['total_berat'] ? number_format($row['total_berat'], 2, ',', '.') : '-' ?>
                                                    </td>
                                                    <td class="text-end fw-bold text-success">
                                                        Rp <?= number_format($row['total_pembayaran'], 0, ',', '.') ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="grand-total-row">
                                                <td class="text-end">GRAND TOTAL:</td>
                                                <td class="text-center"><?= $grand_total_transaksi ?>x</td>
                                                <td class="text-center"><?= number_format($grand_total_ekor, 0, ',', '.') ?></td>
                                                <td class="text-center"><?= number_format($grand_total_berat, 2, ',', '.') ?> Kg</td>
                                                <td class="text-end">Rp <?= number_format($grand_total_bayar, 0, ',', '.') ?></td>
                                            </tr>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">
                                                    <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                                                    Tidak ada setoran terverifikasi pada periode ini.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Ringkasan Pendapatan -->
                        <div class="col-lg-5">
                            <h5 class="report-table-title text-dark">
                                <i class="fas fa-wallet text-warning"></i> Ringkasan Pendapatan
                            </h5>
                            <div class="summary-card">
                                <div class="summary-item">
                                    <span class="summary-label"><i class="fas fa-exchange-alt me-2 text-success"></i>Total Transaksi Diterima</span>
                                    <span class="summary-value"><?= $grand_total_transaksi ?> Kali</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label"><i class="fas fa-feather-alt me-2 text-success"></i>Total Ayam Disetor</span>
                                    <span class="summary-value"><?= number_format($grand_total_ekor, 0, ',', '.') ?> Ekor</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label"><i class="fas fa-weight-hanging me-2 text-success"></i>Total Berat Timbangan</span>
                                    <span class="summary-value"><?= number_format($grand_total_berat, 2, ',', '.') ?> Kg</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label"><i class="fas fa-money-bill-wave me-2 text-success"></i>Total Pendapatan Diterima</span>
                                    <span class="summary-total">Rp <?= number_format($grand_total_bayar, 0, ',', '.') ?></span>
                                </div>
                            </div>
                            <div class="mt-3 p-3 bg-light rounded-3 border text-muted small">
                                <i class="fas fa-info-circle me-1 text-primary"></i>
                                Pendapatan dihitung berdasarkan setoran dengan status <strong>Diterima/Verified</strong> oleh Admin Asosiasi dalam periode yang dipilih.
                            </div>
                        </div>
                    </div>

                    <!-- Detail Seluruh Transaksi -->
                    <div class="mt-4">
                        <h5 class="report-table-title text-dark">
                            <i class="fas fa-list-alt text-secondary"></i> Detail Seluruh Transaksi Periode Ini
                            <span class="badge bg-secondary ms-1" style="font-size:0.72rem;">Semua Status</span>
                        </h5>
                        <div class="table-responsive">
                            <table class="table-report table-slate">
                                <thead>
                                    <tr>
                                        <th style="width:5%;">No</th>
                                        <th style="width:15%;">Tgl Setor</th>
                                        <th style="width:18%;">Kategori</th>
                                        <th class="text-center" style="width:13%;">Vol (Ekor)</th>
                                        <th class="text-center" style="width:13%;">Berat (Kg)</th>
                                        <th class="text-end" style="width:20%;">Est. Pendapatan</th>
                                        <th class="text-center" style="width:16%;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($detail_data) > 0): ?>
                                        <?php $no = 1; foreach ($detail_data as $row): ?>
                                            <tr>
                                                <td><span class="text-muted fw-bold">#<?= str_pad($no++, 3, '0', STR_PAD_LEFT) ?></span></td>
                                                <td>
                                                    <i class="far fa-calendar-check text-success me-1"></i>
                                                    <span class="fw-semibold"><?= date('d M Y', strtotime($row['tanggal_setor'])) ?></span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        <i class="fas fa-tag text-success me-1"></i>
                                                        <?= htmlspecialchars($row['nama_kategori']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center fw-bold text-primary">
                                                    <?= number_format($row['jumlah_ekor'], 0, ',', '.') ?>
                                                </td>
                                                <td class="text-center text-muted">
                                                    <?= $row['total_berat'] ? number_format($row['total_berat'], 1, ',', '.') . ' Kg' : '-' ?>
                                                </td>
                                                <td class="text-end fw-bold <?= $row['status'] == 'diterima' ? 'text-success' : 'text-muted' ?>">
                                                    Rp <?= number_format($row['estimasi_bayar'], 0, ',', '.') ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if ($row['status'] == 'diterima'): ?>
                                                        <span class="badge-verified">
                                                            <i class="fas fa-check-double me-1"></i>Verified
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge-pending">
                                                            <i class="fas fa-hourglass-half me-1"></i>Pending
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="fas fa-clipboard-list fa-3x mb-3 d-block opacity-25"></i>
                                                Tidak ada transaksi pada periode ini.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tanda Tangan (hanya saat print) -->
                    <div class="d-none d-print-block mt-5 pt-4">
                        <div class="row justify-content-between">
                            <div class="col-4 text-center">
                                <p class="mb-1 text-muted small">Singaparna, <?= date('d M Y') ?></p>
                                <p class="fw-bold mb-5 pb-3">Peternak Bersangkutan</p>
                                <p class="fw-bold mb-0">_____________________</p>
                                <p class="text-muted small"><?= htmlspecialchars($nama_peternak) ?></p>
                            </div>
                            <div class="col-4 text-center">
                                <p class="mb-1 text-muted small">Singaparna, <?= date('d M Y') ?></p>
                                <p class="fw-bold mb-5 pb-3">Mengetahui, Ketua Asosiasi APAKSI</p>
                                <p class="fw-bold mb-0">_____________________</p>
                                <p class="text-muted small">Tanda Tangan &amp; Stempel</p>
                            </div>
                        </div>
                    </div>

                </div><!-- /.report-sheet -->
            </div><!-- /#printArea -->

            <!-- Tombol Cetak PDF -->
            <div class="text-end mt-4 mb-4 btn-print">
                <button onclick="window.print()" class="btn btn-secondary rounded-pill px-4 shadow-sm">
                    <i class="fas fa-print me-2"></i> Cetak / Simpan PDF
                </button>
            </div>

            <?php endif; ?>

        </div><!-- /#content -->
    </div><!-- /.wrapper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
