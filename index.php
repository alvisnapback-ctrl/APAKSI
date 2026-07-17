<?php
session_start();
if (isset($_SESSION['level'])) {
    // Redirect jika sudah login
    $level = $_SESSION['level'];
    if ($level == 'admin' || $level == 'pimpinan') {
        header("Location: admin/dashboard.php");
    } elseif ($level == 'peternak') {
        header("Location: peternak/dashboard.php");
    } elseif ($level == 'rumah_makan') {
        header("Location: rumah_makan/dashboard.php");
    } elseif ($level == 'kurir') {
        header("Location: kurir/dashboard.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Peternakan Singaparna</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time(); ?>">
</head>

<body>

    <div class="login-split">
        <!-- Left Side Banner -->
        <div class="login-banner">
            <div class="mb-4">
                <img src="uploads/img/apaksi.jpg" alt="Logo APAKSI" class="logo-apaksi">
            </div>
            <h1>Sistem Distribusi Ayam Kampung</h1>
            <p>Platform terintegrasi untuk Asosiasi Peternak Ayam Kampung Singaparna. Kelola stok panen dan pesanan
                rumah makan
                secara real-time dan akurat.</p>
        </div>

        <!-- Right Side Login Form -->
        <div class="login-form-container">
            <div class="login-brand">
                <i class="fas fa-drumstick-bite text-success"></i>
                <div>
                    <h2>Masuk Akun</h2>
                    <p class="text-muted mb-0">Silakan login untuk mengakses sistem</p>
                </div>
            </div>

            <?php
            if (isset($_SESSION['error_msg'])) {
                echo '<div class="alert alert-danger" style="border-radius:12px; font-weight:500;"><i class="fas fa-exclamation-circle me-2"></i>' . $_SESSION['error_msg'] . '</div>';
                unset($_SESSION['error_msg']);
            }
            ?>

            <form action="proses/login.php" method="POST">
                <div class="mb-4">
                    <label for="username" class="form-label fw-bold text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"
                            style="border-radius: 12px 0 0 12px; border-color: var(--border)"><i
                                class="fas fa-user text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="username" name="username"
                            placeholder="Masukkan username Anda" required autofocus
                            style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>
                <div class="mb-5">
                    <label for="password" class="form-label fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"
                            style="border-radius: 12px 0 0 12px; border-color: var(--border)"><i
                                class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0" id="password" name="password"
                            placeholder="••••••••" required style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-primary-custom w-100 btn-lg mb-3">
                    Masuk <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="text-center mt-3">
                <p class="text-muted mb-0">Belum tergabung dengan Asosiasi?</p>
                <a href="daftar.php"
                    class="text-success fw-bold text-decoration-none border-bottom border-success">Daftar Sebagai
                    Mitra</a>
            </div>

            <div class="text-center mt-5 text-muted">
                <small>&copy; <?= date('Y') ?> Asosiasi Peternak Singaparna. Hak Cipta Dilindungi.</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>