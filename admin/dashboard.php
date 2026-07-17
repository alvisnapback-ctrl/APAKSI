<?php
session_start();
if (!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'pimpinan')) {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Dashboard Admin";

// Ambil data untuk stats
$q_peternak = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_peternak");
$jml_peternak = mysqli_fetch_assoc($q_peternak)['total'];

$q_stok = mysqli_query($conn, "SELECT SUM(jumlah_stok) as total FROM stok_ayam");
$jml_stok = mysqli_fetch_assoc($q_stok)['total'] ?? 0;

$q_pesanan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE status_pesanan='pesan'");
$jml_pesanan = mysqli_fetch_assoc($q_pesanan)['total'];

$q_pendapatan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM pesanan WHERE status_pesanan='selesai' AND MONTH(tanggal_pesan) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_pesan) = YEAR(CURRENT_DATE())");
$jml_pendapatan = mysqli_fetch_assoc($q_pendapatan)['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Peternakan</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <div class="wrapper">
        <!-- Sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Page Content  -->
        <div id="content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-custom d-flex justify-content-between align-items-center">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-hand-sparkles text-warning me-2"></i> Selamat
                    Datang, <span class="text-success"><?= $_SESSION['nama_lengkap']; ?></span>!</span>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?= date('d M Y') ?></span>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama_lengkap']) ?>&background=15803d&color=fff"
                                class="rounded-circle me-2" width="32">
                            Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 12px;">
                            <li><a class="dropdown-item" href="../proses/logout.php"><i
                                        class="fas fa-sign-out-alt text-danger me-2"></i> Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="row g-4 mb-4">
                <!-- Stats Peternak -->
                <div class="col-md-6 col-lg-3">
                    <div class="card card-stats h-100">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="stat-title">Mitra Peternak</h6>
                                <h2 class="stat-value"><?= $jml_peternak ?></h2>
                            </div>
                            <div class="icon-box blue"><i class="fas fa-users"></i></div>
                        </div>
                    </div>
                </div>
                <!-- Stats Stok -->
                <div class="col-md-6 col-lg-3">
                    <div class="card card-stats h-100">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="stat-title">Total Stok (Ekor)</h6>
                                <h2 class="stat-value text-success"><?= number_format($jml_stok, 0, ',', '.') ?></h2>
                            </div>
                            <div class="icon-box green"><i class="fas fa-boxes"></i></div>
                        </div>
                    </div>
                </div>
                <!-- Stats Pesanan Baru -->
                <div class="col-md-6 col-lg-3">
                    <div class="card card-stats h-100">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="stat-title">Pesanan Baru</h6>
                                <h2 class="stat-value text-danger"><?= $jml_pesanan ?></h2>
                            </div>
                            <div class="icon-box red"><i class="fas fa-bell"></i></div>
                        </div>
                    </div>
                </div>
                <!-- Stats Pendapatan -->
                <div class="col-md-6 col-lg-3">
                    <div class="card card-stats h-100">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="stat-title">Omzet Bulan Ini</h6>
                                <h2 class="stat-value fs-4">Rp <?= number_format($jml_pendapatan, 0, ',', '.') ?></h2>
                            </div>
                            <div class="icon-box amber"><i class="fas fa-wallet"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-md-12">
                    <div class="card card-table">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-chart-line text-success me-2"></i> Grafik Penjualan
                                Selesai (Minggu Ini)</h5>
                        </div>
                        <div class="card-body p-4">
                            <canvas id="salesChart" height="80"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chart dengan gaya modern
        const ctx = document.getElementById('salesChart').getContext('2d');

        // Gradient for Area Chart
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(34, 197, 94, 0.5)'); // success
        gradient.addColorStop(1, 'rgba(34, 197, 94, 0.0)');

        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Jumlah Ayam Terjual (Dummy)',
                    data: [120, 190, 80, 150, 220, 300, 250],
                    backgroundColor: gradient,
                    borderColor: '#16a34a',
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#16a34a',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    fill: true,
                    tension: 0.4 // Smooth curve
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#e2e8f0' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
</body>

</html>