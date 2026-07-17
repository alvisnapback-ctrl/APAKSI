<?php
$level = isset($_SESSION['level']) ? $_SESSION['level'] : '';
$current_page = basename($_SERVER['PHP_SELF']);
include '../config/database.php';

// Menghitung Notifikasi Sidebar
$pending_peternak = 0;
$pending_rm = 0;
$pending_setoran = 0;
$pending_pesanan = 0;

if ($level == 'admin' || $level == 'pimpinan') {
    if (isset($conn)) {
        $q_pending_peternak = mysqli_query($conn, "SELECT COUNT(id_user) as count FROM tbl_user WHERE status = 'pending' AND level = 'peternak'");
        $pending_peternak = mysqli_fetch_assoc($q_pending_peternak)['count'] ?? 0;

        $q_pending_rm = mysqli_query($conn, "SELECT COUNT(id_user) as count FROM tbl_user WHERE status = 'pending' AND level = 'rumah_makan'");
        $pending_rm = mysqli_fetch_assoc($q_pending_rm)['count'] ?? 0;

        $q_pending_setoran = mysqli_query($conn, "SELECT COUNT(id) as count FROM setoran_panen WHERE status = 'pending'");
        $pending_setoran = mysqli_fetch_assoc($q_pending_setoran)['count'] ?? 0;

        $q_pending_pesanan = mysqli_query($conn, "SELECT COUNT(id) as count FROM pesanan WHERE status_pesanan = 'pesan'");
        $pending_pesanan = mysqli_fetch_assoc($q_pending_pesanan)['count'] ?? 0;
    }
}
?>

<nav id="sidebar" class="d-flex flex-column" style="min-height:100vh;">

    <!-- HEADER -->
    <div class="sidebar-header p-3">
        <h4 class="text-white fw-bold mb-0">APAKSI</h4>
        <small class="text-success"><?php echo strtoupper($level); ?></small>
    </div>

    <!-- MENU -->
    <ul class="list-unstyled px-3 flex-grow-1">

        <!-- MENU UTAMA -->
        <li class="text-white fw-bold mt-3 mb-2" style="font-size:12px; opacity: 0.8;">Menu Utama</li>

        <?php if ($level == 'admin' || $level == 'pimpinan'): ?>
            <li class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="../admin/dashboard.php">
                    <i class="fas fa-chart-pie"></i> Ringkasan Utama
                </a>
            </li>
        <?php elseif ($level == 'peternak'): ?>
            <li class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="../peternak/dashboard.php">
                    <i class="fas fa-chart-pie"></i> Ringkasan Utama
                </a>
            </li>
        <?php elseif ($level == 'rumah_makan'): ?>
            <li class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="../rumah_makan/dashboard.php">
                    <i class="fas fa-chart-pie"></i> Ringkasan Utama
                </a>
            </li>
        <?php elseif ($level == 'kurir'): ?>
            <li class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="../kurir/dashboard.php">
                    <i class="fas fa-chart-pie"></i> Ringkasan Utama
                </a>
            </li>
        <?php endif; ?>

        <?php if ($level == 'admin'): ?>
            <!-- MANAJEMEN DATA -->
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Manajemen Data</li>

            <li class="<?= ($current_page == 'peternak.php' || $current_page == 'mitra.php') ? 'active' : ''; ?>">
                <a href="../admin/peternak.php" class="d-flex justify-content-between align-items-center">
                    <div><i class="fas fa-users"></i> Mitra Peternak</div>
                    <?php if ($pending_peternak > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?= $pending_peternak ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="<?= ($current_page == 'rumah_makan.php') ? 'active' : ''; ?>">
                <a href="../admin/rumah_makan.php" class="d-flex justify-content-between align-items-center">
                    <div><i class="fas fa-store"></i> Rumah Makan</div>
                    <?php if ($pending_rm > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?= $pending_rm ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="<?= ($current_page == 'kurir.php') ? 'active' : ''; ?>">
                <a href="../admin/kurir.php">
                    <i class="fas fa-motorcycle"></i> Kurir
                </a>
            </li>

            <!-- OPERASIONAL -->
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Operasional</li>

            <li class="<?= ($current_page == 'pengaturan_harga.php') ? 'active' : ''; ?>">
                <a href="../admin/pengaturan_harga.php">
                    <i class="fas fa-tags"></i> Pengaturan Harga Pasar
                </a>
            </li>

            <li class="<?= ($current_page == 'stok.php') ? 'active' : ''; ?>">
                <a href="../admin/stok.php">
                    <i class="fas fa-boxes"></i> Gudang Stok
                </a>
            </li>

            <li class="<?= ($current_page == 'setoran.php') ? 'active' : ''; ?>">
                <a href="../admin/setoran.php" class="d-flex justify-content-between align-items-center">
                    <div><i class="fas fa-truck-loading"></i> Setoran Panen</div>
                    <?php if ($pending_setoran > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?= $pending_setoran ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">
                <a href="../admin/pesanan.php" class="d-flex justify-content-between align-items-center">
                    <div><i class="fas fa-shopping-cart"></i> Pesanan RM</div>
                    <?php if ($pending_pesanan > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?= $pending_pesanan ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- PELAPORAN -->
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Pelaporan</li>

            <li class="<?= ($current_page == 'laporan.php') ? 'active' : ''; ?>">
                <a href="../admin/laporan.php">
                    <i class="fas fa-print"></i> Cetak Rekap Laporan
                </a>
            </li>
        <?php elseif ($level == 'pimpinan'): ?>
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Manajemen Data</li>
            <li class="<?= ($current_page == 'kurir.php') ? 'active' : ''; ?>">
                <a href="../admin/kurir.php">
                    <i class="fas fa-motorcycle"></i> Data Kurir
                </a>
            </li>

            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Pelaporan</li>
            <li class="<?= ($current_page == 'laporan.php') ? 'active' : ''; ?>">
                <a href="../admin/laporan.php">
                    <i class="fas fa-print"></i> Cetak Rekap Laporan
                </a>
            </li>
        <?php elseif ($level == 'peternak'): ?>
            <!-- TRANSAKSI -->
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Transaksi</li>
            <li class="<?= ($current_page == 'tambah_setoran.php') ? 'active' : ''; ?>">
                <a href="../peternak/tambah_setoran.php">
                    <i class="fas fa-plus-circle"></i> Tambah Setoran
                </a>
            </li>
            <li class="<?= ($current_page == 'setoran_saya.php') ? 'active' : ''; ?>">
                <a href="../peternak/setoran_saya.php">
                    <i class="fas fa-history"></i> Riwayat Setoran
                </a>
            </li>

            <!-- PELAPORAN -->
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Pelaporan</li>
            <li class="<?= ($current_page == 'laporan_panen.php') ? 'active' : ''; ?>">
                <a href="../peternak/laporan_panen.php">
                    <i class="fas fa-print"></i> Rekap Laporan Panen
                </a>
            </li>
        <?php elseif ($level == 'rumah_makan'): ?>
            <!-- AKTIVITAS -->
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Aktivitas</li>
            <li class="<?= ($current_page == 'pesan.php') ? 'active' : ''; ?>">
                <a href="../rumah_makan/pesan.php">
                    <i class="fas fa-box-open"></i> Order Suplai
                </a>
            </li>
            <li class="<?= ($current_page == 'riwayat.php') ? 'active' : ''; ?>">
                <a href="../rumah_makan/riwayat.php">
                    <i class="fas fa-clipboard-list"></i> Riwayat Pesanan
                </a>
            </li>
        <?php elseif ($level == 'kurir'): ?>
            <!-- TUGAS -->
            <li class="text-white fw-bold mt-4 mb-2" style="font-size:12px; opacity: 0.8;">Tugas</li>
            <li class="<?= ($current_page == 'pengiriman_saya.php') ? 'active' : ''; ?>">
                <a href="../kurir/pengiriman_saya.php">
                    <i class="fas fa-motorcycle"></i> Tugas Pengiriman
                </a>
            </li>
        <?php endif; ?>

    </ul>

    <!-- BAGIAN BAWAH -->
    <div class="p-3 mt-auto">

        <a href="https://wa.me/6281315457049?text=Halo%20CS%20Asosiasi%20APAKSI,%20saya%20butuh%20bantuan."
            target="_blank" style="text-decoration:none;">

            <div class="card bg-success text-white border-0 shadow-sm mb-3" style="border-radius:12px;">
                <div class="card-body p-3 text-center">
                    <i class="fab fa-whatsapp fs-4 mb-2"></i>
                    <p class="mb-0" style="font-size:0.8rem;">Butuh Bantuan?</p>
                    <small style="font-size:0.7rem;">Hubungi CS Asosiasi</small>
                </div>
            </div>
        </a>

        <a href="../proses/logout.php" class="btn btn-danger w-100 fw-bold">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>

    </div>

</nav>