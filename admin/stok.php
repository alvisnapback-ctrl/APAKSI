<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Kelola Stok Ayam";

// Query stok
$q_stok = mysqli_query($conn, "
    SELECT s.*, k.nama_kategori 
    FROM stok_ayam s
    JOIN kategori_produk k ON s.kategori_id = k.id
    ORDER BY k.id ASC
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
                <span class="navbar-brand mb-0 h1"><i class="fas fa-boxes text-success me-2"></i> Gudang Stok
                    Asosiasi</span>
            </nav>

            <div class="card card-table border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Inventaris Ketersediaan Ayam</h5>
                    <span class="text-muted small"><i class="fas fa-sync-alt me-1"></i> Auto-update dari Setoran</span>
                </div>

                <?php if (isset($_SESSION['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                        <?= $_SESSION['msg'];
                        unset($_SESSION['msg']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['err'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                        <?= $_SESSION['err'];
                        unset($_SESSION['err']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-modern table-hover px-3">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="35%">Kategori Ayam</th>
                                <th width="25%" class="text-center">Jumlah Tersedia (Ekor)</th>
                                <th width="25%">Terakhir Update</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($q_stok) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($q_stok)):
                                    ?>
                                    <tr>
                                        <td><span class="text-muted fw-bold"><?= $no++ ?></span></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="fas fa-feather-alt"></i>
                                                </div>
                                                <span class="fw-bold"><?= $row['nama_kategori'] ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($row['jumlah_stok'] > 50): ?>
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fs-6 border border-success border-opacity-25"><?= number_format($row['jumlah_stok'], 0, ',', '.') ?>
                                                    Ekor</span>
                                            <?php elseif ($row['jumlah_stok'] > 0): ?>
                                                <span
                                                    class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fs-6 border border-warning border-opacity-25"><?= number_format($row['jumlah_stok'], 0, ',', '.') ?>
                                                    Ekor</span>
                                            <?php else: ?>
                                                <span
                                                    class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fs-6 border border-danger border-opacity-25">Habis
                                                    (0)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="text-muted"><i class="far fa-clock me-1"></i>
                                                <?= date('d M Y, H:i', strtotime($row['tanggal_update'])) ?></span></td>
                                        <td class="text-center">
                                            <a href="../proses/hapus_stok.php?id=<?= $row['id'] ?>"
                                                class="btn btn-sm btn-danger text-white rounded-circle shadow-sm"
                                                title="Hapus Stok"
                                                onclick="return confirm('Yakin ingin menghapus data stok ini?');"
                                                style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Belum ada data stok.</td></tr>";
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