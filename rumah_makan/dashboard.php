<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'rumah_makan') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$user_id = $_SESSION['user_id'];

// Safe check get id_rumah_makan
$q_rm = mysqli_query($conn, "SELECT id_rum AS id FROM tbl_rumah_makan WHERE user_id = $user_id");
if (mysqli_num_rows($q_rm) > 0) {
    $rm = mysqli_fetch_assoc($q_rm);
    $_SESSION['id_rm'] = $rm['id'];
    $id_rm = $rm['id'];
} else {
    $_SESSION['id_rm'] = 0;
    $id_rm = 0;
}

// Cek Pesanan Aktif
if ($id_rm > 0) {
    $q_aktif = mysqli_query($conn, "SELECT COUNT(*) as aktif FROM pesanan WHERE id_rumah_makan = $id_rm AND status_pesanan IN ('pesan', 'diproses', 'dikirim')");
    $pesanan_aktif = mysqli_fetch_assoc($q_aktif)['aktif'] ?? 0;
} else {
    $pesanan_aktif = 0;
}

$title = "Dashboard Pelanggan Rumah makan";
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

            <?php include '../includes/navbar.php'; ?>

            <?php if ($id_rm == 0): ?>
                <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 15px;">
                    <i class="fas fa-exclamation-triangle me-2"></i> Profil Rumah Makan Anda belum lengkap (Alamat dll).
                    Hubungi Admin untuk melakukan setup awal.
                </div>
            <?php endif; ?>

            <div class="card card-stats border-0 overflow-hidden mb-4"
                style="background: linear-gradient(135deg, var(--text-main), var(--sidebar-bg)); color: white;">
                <div class="card-body p-4 p-md-5 d-flex align-items-center justify-content-between position-relative">
                    <i class="fas fa-utensils position-absolute text-muted"
                        style="font-size: 15rem; right: -20px; top: -30px; opacity: 0.05;"></i>
                    <div class="z-index-1">
                        <h2 class="fw-bold mb-2">Halo, <?= $_SESSION['nama_lengkap'] ?>!</h2>
                        <p class="text-white-50 fs-5 mb-0">Selamat datang di portal suplai kebutuhan daging ayam
                            berkualitas untuk bisnis kuliner Anda.</p>
                    </div>
                    <div
                        class="z-index-1 text-center bg-white bg-opacity-10 p-3 rounded-4 backdrop-blur d-none d-md-block">
                        <h6 class="text-uppercase fw-bold text-white-50 mb-1"
                            style="font-size:0.75rem; letter-spacing:1px;">Pesanan Aktif</h6>
                        <span class="display-5 fw-bold text-warning"><?= $pesanan_aktif ?></span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-6">
                    <div class="card card-stats h-100 border-0 text-center p-4">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle mb-4 d-flex justify-content-center align-items-center"
                                style="width: 90px; height: 90px;">
                                <i class="fas fa-box-open fa-3x"></i>
                            </div>
                            <h4 class="fw-bold">Buat Order Suplai</h4>
                            <p class="text-muted small mb-4 px-3">Cek ketersediaan stok real-time gudang asosiasi dan
                                ajukan pesanan pengiriman ayam kampung untuk kedai Anda.</p>
                            <a href="pesan.php"
                                class="btn btn-primary-custom w-100 rounded-pill py-3 fw-bold fs-6 shadow <?= ($id_rm == 0) ? 'disabled' : '' ?>"><i
                                    class="fas fa-plus-circle me-2"></i> Ajukan Pesanan Baru</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="card card-stats h-100 border-0 text-center p-4">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center">
                            <div class="bg-info bg-opacity-10 text-info rounded-circle mb-4 d-flex justify-content-center align-items-center"
                                style="width: 90px; height: 90px;">
                                <i class="fas fa-truck-loading fa-3x"></i>
                            </div>
                            <h4 class="fw-bold">Pantau Status Pengiriman</h4>
                            <p class="text-muted small mb-4 px-3">Lacak riwayat transaksi sebelumnya, mulai dari pesanan
                                diajukan, tahap pemrosesan gudang, hingga dalam perjalanan kurir.</p>
                            <a href="riwayat.php"
                                class="btn btn-light w-100 rounded-pill py-3 fw-bold fs-6 border border-2 shadow-sm <?= ($id_rm == 0) ? 'disabled' : '' ?>"><i
                                    class="fas fa-clipboard-list me-2"></i> Lihat Riwayat Transaksi</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>