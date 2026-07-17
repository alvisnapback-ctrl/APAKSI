<?php
session_start();
if (!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'pimpinan')) {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Laporan Rekapitulasi";

$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-t');

// Query Laporan Setoran Panen
$q_setoran = mysqli_query($conn, "
    SELECT p.id_peternak, p.nama_peternak, 
           SUM(s.jumlah_ekor) as total_ekor, 
           SUM(s.total_berat) as total_berat,
           SUM(s.jumlah_ekor * k.harga_beli) as total_pembayaran
    FROM setoran_panen s
    JOIN tbl_peternak p ON s.id_peternak = p.id_peternak
    JOIN tbl_user u ON p.user_id = u.id_user
    JOIN kategori_produk k ON s.kategori_id = k.id
    WHERE s.tanggal_setor BETWEEN '$tgl_awal' AND '$tgl_akhir' AND s.status = 'diterima'
    GROUP BY p.id_peternak, p.nama_peternak
");

$setoran_data = [];
$grand_total_suplai_ekor = 0;
$grand_total_suplai_berat = 0;
$grand_total_pembayaran = 0;
while ($row = mysqli_fetch_assoc($q_setoran)) {
    $setoran_data[] = $row;
    $grand_total_suplai_ekor += $row['total_ekor'];
    $grand_total_suplai_berat += $row['total_berat'];
    $grand_total_pembayaran += $row['total_pembayaran'];
}

// Query Laporan Penjualan
$q_penjualan = mysqli_query($conn, "
    SELECT r.id_rum, r.nama_rum, 
           SUM(d.jumlah_ekor) as total_ekor, 
           SUM(d.jumlah_ekor * d.harga_saat_ini) as total_pendapatan
    FROM pesanan p
    JOIN tbl_rumah_makan r ON p.id_rumah_makan = r.id_rum
    JOIN tbl_user u ON r.user_id = u.id_user
    JOIN detail_pesanan d ON p.id = d.id_pesanan
    WHERE p.tanggal_pesan >= '$tgl_awal 00:00:00' AND p.tanggal_pesan <= '$tgl_akhir 23:59:59' AND p.status_pesanan = 'selesai'
    GROUP BY r.id_rum, r.nama_rum
");

$penjualan_data = [];
$grand_total_omzet = 0;
$grand_total_distribusi_ekor = 0;
while ($row = mysqli_fetch_assoc($q_penjualan)) {
    $penjualan_data[] = $row;
    $grand_total_omzet += $row['total_pendapatan'];
    $grand_total_distribusi_ekor += $row['total_ekor'];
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
    <style>
        /* Modern Report Sheet Styles */
        .report-sheet {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .report-header {
            position: relative;
            margin-bottom: 30px;
        }

        .report-header h3 {
            color: #0f172a;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .report-header .divider {
            height: 3px;
            background: linear-gradient(to right, #15803d, #22c55e);
            margin: 15px auto;
            border-radius: 2px;
            width: 100%;
        }

        .report-table-container {
            margin-bottom: 15px;
        }

        .report-table-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Elegant Table Styles */
        .table-report {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-report th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            color: #ffffff;
            text-align: center;
        }

        .table-report td {
            padding: 12px 16px;
            font-size: 0.95rem;
            color: #334155;
            vertical-align: middle;
        }

        /* Table Green (Suplai Peternak) */
        .table-report-green {
            border: 1px solid #16a34a;
        }

        .table-report-green th {
            background-color: #15803d !important;
            border: 1px solid #15803d;
        }

        .table-report-green td {
            border: 1px solid #bbf7d0;
        }

        .table-report-green tbody tr:nth-child(even) {
            background-color: #f0fdf4;
        }

        .table-report-green tbody tr:hover {
            background-color: #dcfce7;
        }

        /* Table Blue (Distribusi Rumah Makan) */
        .table-report-blue {
            border: 1px solid #2563eb;
        }

        .table-report-blue th {
            background-color: #1d4ed8 !important;
            border: 1px solid #2563eb;
        }

        .table-report-blue td {
            border: 1px solid #bfdbfe;
        }

        .table-report-blue tbody tr:nth-child(even) {
            background-color: #eff6ff;
        }

        .table-report-blue tbody tr:hover {
            background-color: #dbeafe;
        }

        /* Grand Total styling */
        .grand-total-row td {
            background-color: #f8fafc !important;
            font-weight: 700;
            color: #1e293b !important;
            border-top: 2px solid #2563eb !important;
            border-bottom: 3px double #2563eb !important;
            font-size: 1rem;
        }

        .grand-total-row-green td {
            background-color: #f8fafc !important;
            font-weight: 700;
            color: #1e293b !important;
            border-top: 2px solid #16a34a !important;
            border-bottom: 3px double #16a34a !important;
            font-size: 1rem;
        }


        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body * {
                visibility: hidden;
            }

            #printArea,
            #printArea * {
                visibility: visible;
            }

            #printArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .report-sheet {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                background: transparent !important;
            }

            #sidebar,
            .navbar-custom,
            .btn-print,
            .form-container {
                display: none !important;
            }

            .table-report-green th {
                background-color: #15803d !important;
                color: #ffffff !important;
            }

            .table-report-blue th {
                background-color: #1d4ed8 !important;
                color: #ffffff !important;
            }

            .table-report-green tbody tr:nth-child(even) {
                background-color: #f0fdf4 !important;
            }

            .table-report-blue tbody tr:nth-child(even) {
                background-color: #eff6ff !important;
            }

            .grand-total-row td,
            .grand-total-row-green td {
                background-color: #f8fafc !important;
            }


            .table-report {
                page-break-inside: avoid;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include '../includes/sidebar.php'; ?>
        <div id="content">
            <nav class="navbar navbar-custom">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-file-invoice text-primary me-2"></i> Rekap Laporan
                    Asosiasi</span>
            </nav>

            <div class="card border-0 shadow-sm mb-4 form-container" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <form action="" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-bold small text-uppercase">Rentang Awal</label>
                            <input type="date" name="tgl_awal" class="form-control bg-light border-0"
                                value="<?= $tgl_awal ?>" required style="border-radius: 12px; padding: 10px 15px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-bold small text-uppercase">Rentang Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control bg-light border-0"
                                value="<?= $tgl_akhir ?>" required style="border-radius: 12px; padding: 10px 15px;">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary-custom w-100" style="padding: 10px 15px;"><i
                                    class="fas fa-filter me-2"></i> Terapkan Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="printArea">
                <div class="report-sheet">
                    <!-- Header Laporan (Kop Surat) -->
                    <div class="report-header text-center">
                        <h3 class="mb-1">ASOSIASI PETERNAK AYAM KAMPUNG SINGAPARNA</h3>
                        <p class="text-muted mb-0 small">Singaparna, Tasikmalaya, Jawa Barat | Email:
                            apaksi.singaparna@gmail.com</p>
                        <div class="divider"></div>
                        <h4 class="fw-bold text-dark text-uppercase tracking-wider mb-2">Laporan Rekapitulasi</h4>
                        <div class="d-inline-block px-3 py-1 bg-light border rounded-pill text-muted small fw-semibold">
                            Periode: <?= date('d M Y', strtotime($tgl_awal)) ?> s/d
                            <?= date('d M Y', strtotime($tgl_akhir)) ?>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- Laporan Setoran -->
                        <div class="col-md-12 col-lg-6">
                            <div class="report-table-container">
                                <h5 class="report-table-title text-success">Rekap Suplai Peternak</h5>
                                <div class="table-responsive">
                                    <table class="table-report table-report-green">
                                        <thead>
                                            <tr>
                                                <th>Nama Peternak</th>
                                                <th class="text-center" style="width: 25%;">Total Suplai (Ekor)</th>
                                                <th class="text-center" style="width: 25%;">Total Berat (Kg)</th>
                                                <th class="text-end" style="width: 30%;">Total Pembayaran</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (count($setoran_data) > 0) {
                                                foreach ($setoran_data as $row):
                                                    ?>
                                                    <tr>
                                                        <td class="fw-bold"><?= $row['nama_peternak'] ?></td>
                                                        <td class="text-center fw-bold text-primary">
                                                            <?= number_format($row['total_ekor'], 0, ',', '.') ?>
                                                        </td>
                                                        <td class="text-center fw-bold text-muted">
                                                            <?= $row['total_berat'] ? number_format($row['total_berat'], 2, ',', '.') . ' Kg' : '-' ?>
                                                        </td>
                                                        <td class="text-end fw-bold text-success">
                                                            Rp <?= number_format($row['total_pembayaran'], 0, ',', '.') ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                endforeach;
                                                ?>
                                                <tr class="grand-total-row-green">
                                                    <td class="text-end text-dark">GRAND TOTAL:</td>
                                                    <td class="text-center fw-bold text-primary">
                                                        <?= number_format($grand_total_suplai_ekor, 0, ',', '.') ?>
                                                    </td>
                                                    <td class="text-center fw-bold text-muted">
                                                        <?= number_format($grand_total_suplai_berat, 2, ',', '.') ?> Kg
                                                    </td>
                                                    <td class="text-end text-success fw-bold">
                                                        Rp <?= number_format($grand_total_pembayaran, 0, ',', '.') ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            } else {
                                                echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Tidak ada suplai pada periode ini.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Laporan Penjualan -->
                        <div class="col-md-12 col-lg-6">
                            <div class="report-table-container">
                                <h5 class="report-table-title text-primary">Rekap Distribusi Rumah Makan</h5>
                                <div class="table-responsive">
                                    <table class="table-report table-report-blue">
                                        <thead>
                                            <tr>
                                                <th>Klien Rumah Makan</th>
                                                <th class="text-center" style="width: 30%;">Terkirim (Ekor)</th>
                                                <th class="text-end" style="width: 40%;">Total Omzet</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (count($penjualan_data) > 0) {
                                                foreach ($penjualan_data as $row):
                                                    ?>
                                                    <tr>
                                                        <td class="fw-bold"><?= $row['nama_rum'] ?></td>
                                                        <td class="text-center fw-bold">
                                                            <?= number_format($row['total_ekor'], 0, ',', '.') ?>
                                                        </td>
                                                        <td class="text-end fw-bold text-success">
                                                            Rp <?= number_format($row['total_pendapatan'], 0, ',', '.') ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                endforeach;
                                                ?>
                                                <tr class="grand-total-row">
                                                    <td class="text-end text-dark">GRAND TOTAL:</td>
                                                    <td class="text-center fw-bold text-primary">
                                                        <?= number_format($grand_total_distribusi_ekor, 0, ',', '.') ?>
                                                    </td>
                                                    <td class="text-end text-success">
                                                        Rp <?= number_format($grand_total_omzet, 0, ',', '.') ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            } else {
                                                echo "<tr><td colspan='3' class='text-center py-4 text-muted'>Tidak ada distribusi pada periode ini.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Ringkasan (Otomatis Muncul) -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="report-table-container">
                                <h5 class="report-table-title text-dark">
                                    <i class="fas fa-chart-pie text-warning me-2"></i>Detail Ringkasan (Otomatis Muncul)
                                </h5>
                                <div class="table-responsive">
                                    <table class="table-report table-report-blue"
                                        style="border: 1px solid #cbd5e1; border-collapse: collapse;">
                                        <thead>
                                            <tr style="background-color: #475569 !important;">
                                                <th class="text-start text-white py-3 px-4"
                                                    style="background-color: #475569 !important; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">
                                                    Keterangan</th>
                                                <th class="text-end text-white py-3 px-4"
                                                    style="background-color: #475569 !important; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; width: 30%;">
                                                    Total (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="border-bottom: 1px solid #cbd5e1;">
                                                <td class="py-3 px-4 fw-semibold text-dark">Total Omzet (Pendapatan dari
                                                    RM)</td>
                                                <td class="py-3 px-4 text-end fw-bold text-success">
                                                    Rp <?= number_format($grand_total_omzet, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid #cbd5e1;">
                                                <td class="py-3 px-4 fw-semibold text-dark">Total Biaya (Pembayaran ke
                                                    Peternak)</td>
                                                <td class="py-3 px-4 text-end fw-bold text-danger">
                                                    Rp <?= number_format($grand_total_pembayaran, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <?php
                                            $laba_rugi = $grand_total_omzet - $grand_total_pembayaran;
                                            $is_rugi = $laba_rugi < 0;
                                            $laba_rugi_formatted = ($is_rugi ? "(" : "") . "Rp " . number_format(abs($laba_rugi), 0, ',', '.') . ($is_rugi ? ")" : "");
                                            $laba_rugi_class = $is_rugi ? "text-danger" : "text-success";
                                            ?>
                                            <tr style="background-color: #f8fafc;">
                                                <td class="py-3 px-4 fw-bold text-dark">Laba / (Rugi) APAKSI</td>
                                                <td class="py-3 px-4 text-end fw-bold <?= $laba_rugi_class ?>"
                                                    style="font-size: 1.1rem;">
                                                    <?= $laba_rugi_formatted ?>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tanda Tangan (Hanya muncul saat print) -->
                    <div class="d-none d-print-block mt-5 pt-4">
                        <div class="row justify-content-end">
                            <div class="col-4 text-center">
                                <p class="mb-1 text-muted small">Singaparna, <?= date('d M Y') ?></p>
                                <p class="fw-bold mb-5 pb-3">Ketua Asosiasi APAKSI</p>
                                <p class="fw-bold mb-0">_____________________</p>
                                <p class="text-muted small">Tanda Tangan & Stempel</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Print -->
            <div class="text-end mt-4 btn-print">
                <button onclick="window.print()" class="btn btn-secondary rounded-pill px-4 shadow-sm"><i
                        class="fas fa-print me-2"></i> Cetak Dokumen PDF</button>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>