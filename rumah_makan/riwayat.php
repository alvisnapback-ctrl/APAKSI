<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'rumah_makan') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Riwayat Pesanan Rumah makan";

$id_rm = $_SESSION['id_rm'];
$q_riwayat = mysqli_query($conn, "
    SELECT p.*, d.jumlah_ekor, k.nama_kategori, pg.status_pengiriman
    FROM pesanan p
    JOIN detail_pesanan d ON p.id = d.id_pesanan
    JOIN kategori_produk k ON d.kategori_id = k.id
    LEFT JOIN pengiriman pg ON p.id = pg.id_pesanan
    WHERE p.id_rumah_makan = $id_rm
    ORDER BY p.tanggal_pesan DESC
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

            <nav class="navbar navbar-custom d-flex justify-content-between">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-clipboard-list text-primary me-2"></i> Log Transaksi
                    Rumah makan</span>
                <a href="pesan.php" class="btn btn-primary-custom rounded-pill shadow-sm"><i
                        class="fas fa-plus me-1"></i> Pesanan Baru</a>
            </nav>

            <div class="card card-table border-0 shadow-sm mt-3">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold">Detail Riwayat Pengajuan Suplai</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern table-hover px-3">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Info Tanggal</th>
                                <th width="20%">Kategori Produk</th>
                                <th width="10%" class="text-center">Vol (Ekor)</th>
                                <th width="15%" class="text-end">Total Biaya</th>
                                <th width="20%">Keterangan Tambahan</th>
                                <th width="15%">Progres Status</th>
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
                                        <td>
                                            <div><small class="text-muted">Pesan:
                                                </small><strong><?= date('d M Y', strtotime($row['tanggal_pesan'])) ?></strong>
                                            </div>
                                            <div><small class="text-muted">Kirim: </small><span
                                                    class="text-danger fw-bold"><?= date('d M Y', strtotime($row['tanggal_kirim'])) ?></span>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><i
                                                    class="fas fa-tag text-success"></i> <?= $row['nama_kategori'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <h5 class="mb-0 fw-bold"><?= $row['jumlah_ekor'] ?></h5>
                                        </td>
                                        <td class="text-end text-success fw-bold">Rp
                                            <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                        <td><small
                                                class="text-muted fst-italic"><?= $row['catatan'] ? $row['catatan'] : '-' ?></small>
                                        </td>
                                        <td>
                                            <?php
                                            if ($row['status_pesanan'] == 'pesan')
                                                echo '<span class="badge badge-custom badge-secondary"><i class="fas fa-clock fs-6"></i> Pengajuan Baru</span>';
                                            elseif ($row['status_pesanan'] == 'diproses')
                                                echo '<span class="badge badge-custom badge-primary"><i class="fas fa-box-open fs-6"></i> Dimuat Gudang</span>';
                                            elseif ($row['status_pesanan'] == 'dikirim') {
                                                if ($row['status_pengiriman'] == 'dijemput') {
                                                    echo '<span class="badge badge-custom bg-warning text-dark"><i class="fas fa-clock fs-6"></i> Dijemput</span>';
                                                } elseif ($row['status_pengiriman'] == 'diperjalanan') {
                                                    echo '<span class="badge badge-custom badge-info"><i class="fas fa-motorcycle fs-6"></i> Di Perjalanan</span>';
                                                } elseif ($row['status_pengiriman'] == 'sampai') {
                                                    echo '<span class="badge badge-custom badge-success"><i class="fas fa-check-circle fs-6"></i> Telah Sampai</span>';
                                                } else {
                                                    echo '<span class="badge badge-custom badge-info"><i class="fas fa-motorcycle fs-6"></i> Perjalanan Kurir</span>';
                                                }
                                            }
                                            elseif ($row['status_pesanan'] == 'selesai')
                                                echo '<span class="badge badge-custom badge-success"><i class="fas fa-check-circle fs-6"></i> Diterima Selesai</span>';
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                endwhile;
                            } else {
                                echo "<tr><td colspan='7' class='text-center py-5 text-muted'><i class='fas fa-box-open fa-3x mb-3 d-block'></i> Belum ada riwayat pesanan yang diajukan.</td></tr>";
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