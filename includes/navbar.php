<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pending_peternak = 0;
$pending_rm = 0;
$pending_setoran = 0;
$pending_pesanan = 0;
$total_pending = 0;

if (isset($_SESSION['level']) && ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'pimpinan')) {
    // We already require database.php in other files, but just in case we need $conn
    global $conn;
    if ($conn) {
        $q_pending_peternak = mysqli_query($conn, "SELECT COUNT(id_user) as count FROM tbl_user WHERE status = 'pending' AND level = 'peternak'");
        $pending_peternak = mysqli_fetch_assoc($q_pending_peternak)['count'] ?? 0;

        $q_pending_rm = mysqli_query($conn, "SELECT COUNT(id_user) as count FROM tbl_user WHERE status = 'pending' AND level = 'rumah_makan'");
        $pending_rm = mysqli_fetch_assoc($q_pending_rm)['count'] ?? 0;

        $q_pending_setoran = mysqli_query($conn, "SELECT COUNT(id) as count FROM setoran_panen WHERE status = 'pending'");
        $pending_setoran = mysqli_fetch_assoc($q_pending_setoran)['count'] ?? 0;

        $q_pending_pesanan = mysqli_query($conn, "SELECT COUNT(id) as count FROM pesanan WHERE status_pesanan = 'pesan'");
        $pending_pesanan = mysqli_fetch_assoc($q_pending_pesanan)['count'] ?? 0;

        $total_pending = $pending_peternak + $pending_rm + $pending_setoran + $pending_pesanan;
    }
}
?>
<nav class="navbar navbar-custom d-flex justify-content-between align-items-center mb-4 border-0">
    <div class="w-100 d-flex justify-content-between align-items-center">
        <div>
            <?php if (isset($page_title) && isset($page_icon)): ?>
                <span class="navbar-brand mb-0 h1"><i class="<?= $page_icon ?> text-primary me-2"></i>
                    <?= $page_title ?>
                </span>
            <?php else: ?>
                <span class="navbar-brand mb-0 h1"><i class="fas fa-hand-sparkles text-warning me-2"></i> Selamat Datang,
                    <span class="text-success fw-bold">
                        <?= $_SESSION['nama_lengkap'] ?? 'User'; ?>
                    </span>!</span>
            <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted d-none d-md-inline bg-white px-3 py-2 rounded-pill shadow-sm border"><i
                    class="far fa-calendar-alt text-primary me-2"></i> <span class="fw-bold">
                    <?= date('d M Y') ?>
                </span></span>

            <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'pimpinan')): ?>
                <!-- Notification Bell -->
                <div class="dropdown">
                    <button class="btn btn-light bg-white shadow-sm border position-relative" type="button"
                        data-bs-toggle="dropdown" style="border-radius: 50%; width: 42px; height: 42px; padding: 0;">
                        <i class="fas fa-bell text-muted fs-5"></i>
                        <?php if ($total_pending > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 0.7rem; padding: 4px 6px;">
                                <?= $total_pending ?>
                                <span class="visually-hidden">unread messages</span>
                            </span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2"
                        style="border-radius: 12px; min-width: 250px; overflow: hidden;">
                        <li class="bg-light px-3 py-2 border-bottom">
                            <span class="fw-bold text-dark"><i class="fas fa-bullhorn text-warning me-2"></i> Notifikasi
                                Masuk</span>
                        </li>
                        <?php if ($total_pending == 0): ?>
                            <li class="px-3 py-4 text-center text-muted">
                                <i class="fas fa-check-circle fa-2x mb-2 text-success opacity-50"></i>
                                <p class="mb-0 small">Semua beres! Tidak ada pemberitahuan baru.</p>
                            </li>
                        <?php else: ?>
                            <?php if ($pending_peternak > 0): ?>
                                <li><a class="dropdown-item py-2 border-bottom" href="../admin/peternak.php">
                                        <i class="fas fa-users text-info me-2"></i> <?= $pending_peternak ?> Peternak Baru
                                        <small class="d-block text-muted ms-4">Menunggu persetujuan</small>
                                    </a></li>
                            <?php endif; ?>
                            <?php if ($pending_rm > 0): ?>
                                <li><a class="dropdown-item py-2 border-bottom" href="../admin/rumah_makan.php">
                                        <i class="fas fa-store text-danger me-2"></i> <?= $pending_rm ?> Rumah Makan Baru
                                        <small class="d-block text-muted ms-4">Menunggu persetujuan</small>
                                    </a></li>
                            <?php endif; ?>
                            <?php if ($pending_setoran > 0): ?>
                                <li><a class="dropdown-item py-2 border-bottom" href="../admin/setoran.php">
                                        <i class="fas fa-truck-loading text-success me-2"></i> <?= $pending_setoran ?> Setoran Panen
                                        <small class="d-block text-muted ms-4">Peternak setor hasil panen</small>
                                    </a></li>
                            <?php endif; ?>
                            <?php if ($pending_pesanan > 0): ?>
                                <li><a class="dropdown-item py-2" href="../admin/pesanan.php">
                                        <i class="fas fa-shopping-cart text-warning me-2"></i> <?= $pending_pesanan ?> Pesanan Baru
                                        <small class="d-block text-muted ms-4">Pre-order dari Rumah Makan</small>
                                    </a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle bg-white shadow-sm border" type="button"
                    data-bs-toggle="dropdown" style="border-radius: 30px; padding: 4px 15px 4px 4px;">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama_lengkap'] ?? 'U') ?>&background=15803d&color=fff"
                        class="rounded-circle me-2" width="36" height="36">
                    <span class="fw-bold text-dark me-1">
                        <?= ucfirst($_SESSION['level'] ?? 'User') ?>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2"
                    style="border-radius: 15px; overflow: hidden; min-width: 200px;">
                    <li class="px-3 py-2 bg-light border-bottom mb-1">
                        <small class="text-muted d-block">Log in sebagai</small>
                        <strong class="text-dark">
                            <?= $_SESSION['nama_lengkap'] ?? 'User' ?>
                        </strong>
                    </li>
                    <li><a class="dropdown-item py-2 fw-bold text-danger exit-btn" href="../proses/logout.php"><i
                                class="fas fa-sign-out-alt me-2"></i> Keluar Sistem</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>