<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'kurir') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Beranda Kurir";
$user_id = $_SESSION['user_id'];

// Ambil data statistik untuk kurir (misal jumlah pengiriman hari ini)
$q_pengiriman_baru = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengiriman WHERE id_kurir = $user_id AND status_pengiriman = 'dijemput'");
$jml_pengiriman_baru = mysqli_fetch_assoc($q_pengiriman_baru)['total'] ?? 0;

$q_selesai = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengiriman WHERE id_kurir = $user_id AND status_pengiriman = 'sampai'");
$jml_selesai = mysqli_fetch_assoc($q_selesai)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $title ?> - Peternakan
    </title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>

<body>

    <div class="wrapper">
        <!-- Sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Page Content  -->
        <div id="content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-custom d-flex justify-content-between align-items-center mb-4">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-motorcycle text-primary me-2"></i> Beranda
                    Kurir</span>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted"><i class="far fa-calendar-alt me-1"></i>
                        <?= date('d M Y') ?>
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama_lengkap']) ?>&background=0d6efd&color=fff"
                                class="rounded-circle me-2" width="32">
                            <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 12px;">
                            <li><a class="dropdown-item" href="../proses/logout.php"><i
                                        class="fas fa-sign-out-alt text-danger me-2"></i> Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="card bg-primary text-white border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 d-flex align-items-center">
                            <i class="fas fa-hand-sparkles fs-1 me-4"></i>
                            <div>
                                <h4 class="mb-1">Selamat datang,
                                    <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!
                                </h4>
                                <p class="mb-0 opacity-75">Pantau dan kelola jadwal pengiriman pesanan Anda di sini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-6">
                    <div class="card card-stats h-100">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="stat-title">Pengiriman Menunggu</h6>
                                <h2 class="stat-value text-primary">
                                    <?= $jml_pengiriman_baru ?>
                                </h2>
                            </div>
                            <div class="icon-box blue"><i class="fas fa-box"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="card card-stats h-100">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="stat-title">Selesai Dikirim</h6>
                                <h2 class="stat-value text-success">
                                    <?= $jml_selesai ?>
                                </h2>
                            </div>
                            <div class="icon-box green"><i class="fas fa-check-circle"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card card-table">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-truck-fast text-primary me-2"></i> Pengiriman Terbaru</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID Pesanan</th>
                                            <th>Tujuan RM</th>
                                            <th>Status</th>
                                            <th>Waktu Update</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q_recent = "SELECT p.*, rm.kontak_person, rm.nama_rum as nama_rm, ps.tanggal_pesan 
                                                     FROM pengiriman p 
                                                     JOIN pesanan ps ON p.id_pesanan = ps.id 
                                                     JOIN tbl_rumah_makan rm ON ps.id_rumah_makan = rm.id_rum 
                                                     JOIN tbl_user u ON rm.user_id = u.id_user 
                                                     WHERE p.id_kurir = $user_id 
                                                     ORDER BY p.id DESC LIMIT 5";
                                        $r_recent = mysqli_query($conn, $q_recent) or die(mysqli_error($conn));
                                        if (mysqli_num_rows($r_recent) > 0) {
                                            while ($row = mysqli_fetch_assoc($r_recent)) {
                                                echo "<tr>";
                                                echo "<td class='fw-bold text-primary'>#PSN-" . str_pad($row['id_pesanan'], 4, '0', STR_PAD_LEFT) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['nama_rm']) . " (" . htmlspecialchars($row['kontak_person']) . ")</td>";

                                                $badge_class = 'bg-secondary';
                                                if ($row['status_pengiriman'] == 'dijemput')
                                                    $badge_class = 'bg-warning text-dark';
                                                if ($row['status_pengiriman'] == 'diperjalanan')
                                                    $badge_class = 'bg-info text-dark';
                                                if ($row['status_pengiriman'] == 'sampai')
                                                    $badge_class = 'bg-success';

                                                echo "<td><span class='badge $badge_class rounded-pill'>" . ucfirst($row['status_pengiriman']) . "</span></td>";
                                                echo "<td class='text-muted small'><i class='far fa-clock me-1'></i>" . date('d M Y', strtotime($row['tanggal_pesan'])) . "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Belum ada riwayat pengiriman.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>