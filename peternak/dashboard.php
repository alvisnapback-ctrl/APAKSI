<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'peternak') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Dashboard Peternak";
$user_id = $_SESSION['user_id'];

// Get peternak_id dengan pengecekan aman (safe null check)
$q_pt = mysqli_query($conn, "SELECT id_peternak AS id FROM tbl_peternak WHERE user_id = $user_id");
if (mysqli_num_rows($q_pt) > 0) {
    $pt = mysqli_fetch_assoc($q_pt);
    $id_peternak = $pt['id'];
} else {
    $id_peternak = 0; // fallback jika profil belum diisi
}

// Total Setoran Bulanan
$tgl_awal = date('Y-m-01');
$tgl_akhir = date('Y-m-t');
if ($id_peternak > 0) {
    $q_setor = mysqli_query($conn, "SELECT SUM(jumlah_ekor) as total FROM setoran_panen WHERE id_peternak = $id_peternak AND tanggal_setor BETWEEN '$tgl_awal' AND '$tgl_akhir'");
    $total_bulan_ini = mysqli_fetch_assoc($q_setor)['total'] ?? 0;
} else {
    $total_bulan_ini = 0;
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

            <?php include '../includes/navbar.php'; ?>

            <?php if ($id_peternak == 0): ?>
                <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 15px;">
                    <i class="fas fa-exclamation-triangle me-2"></i> Profil Peternak Anda belum lengkap. Silakan hubungi
                    Admin untuk melengkapi data agar dapat melakukan aktivitas.
                </div>
            <?php endif; ?>

            <div class="row g-4 mt-2">
                <div class="col-md-7">
                    <div class="card card-stats h-100"
                        style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; border:none;">
                        <div class="card-body p-5 position-relative overflow-hidden">
                            <i class="fas fa-drumstick-bite position-absolute"
                                style="font-size: 10rem; right: -20px; bottom: -30px; opacity: 0.1;"></i>
                            <h5 class="text-white-50 text-uppercase fw-bold mb-1" style="letter-spacing: 1px;">
                                Kontribusi Suplai Bulan Ini</h5>
                            <h1 class="display-3 fw-bold mb-0"><?= number_format($total_bulan_ini, 0, ',', '.') ?> <span
                                    class="fs-4 fw-normal">Ekor</span></h1>
                            <p class="mt-3 text-white-50 mb-0"><i class="far fa-calendar-check me-1"></i> Transaksi
                                terhitung dari <?= date('1 M Y') ?> - <?= date('t M Y') ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="card card-stats h-100 border-0">
                        <div
                            class="card-body d-flex flex-column justify-content-center align-items-center text-center p-5">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle mb-3 d-flex justify-content-center align-items-center"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-history fa-2x"></i>
                            </div>
                            <h4 class="fw-bold mb-2">Riwayat Transaksi</h4>
                            <p class="text-muted small mb-4">Pantau seluruh detail setoran panen Anda berserta status
                                approval dari Admin Gudang Asosiasi.</p>
                            <a href="setoran_saya.php" class="btn btn-primary-custom rounded-pill w-100 py-2">Lihat
                                Semua Riwayat <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>