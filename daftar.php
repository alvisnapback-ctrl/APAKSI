<?php
session_start();
if (isset($_SESSION['level'])) {
    header("Location: proses/login.php"); // Atau ke index.php
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mitra - Peternakan Singaparna</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time(); ?>">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="text-center mb-4">
                    <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                    <h2 class="fw-bold">Pendaftaran Kemitraan</h2>
                    <p class="text-muted">Ayo bergabung dengan Asosiasi Peternak Singaparna dan nikmati berbagai
                        kemudahan transaksi komoditas unggas.</p>
                </div>

                <?php if (isset($_SESSION['msg'])): ?>
                    <div class="alert alert-success d-flex align-items-center mb-4 shadow-sm" role="alert"
                        style="border-radius:12px;">
                        <i class="fas fa-check-circle fs-4 me-3"></i>
                        <div>
                            <strong>Pendaftaran Berhasil!</strong><br>
                            <?= $_SESSION['msg']; ?>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['msg']); endif; ?>

                <?php if (isset($_SESSION['err'])): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4 shadow-sm" role="alert"
                        style="border-radius:12px;">
                        <i class="fas fa-exclamation-triangle fs-4 me-3"></i>
                        <div>
                            <strong>Pendaftaran Gagal!</strong><br>
                            <?= $_SESSION['err']; ?>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['err']); endif; ?>

                <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-white p-0 border-bottom-0">
                        <ul class="nav nav-pills nav-fill" id="registerTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active py-3 fw-bold rounded-0" id="peternak-tab"
                                    data-bs-toggle="tab" data-bs-target="#peternak" type="button" role="tab"
                                    style="font-size: 1.1rem;">
                                    <i class="fas fa-hat-cowboy me-2"></i> Mitra Peternak
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-3 fw-bold rounded-0" id="rm-tab" data-bs-toggle="tab"
                                    data-bs-target="#rm" type="button" role="tab" style="font-size: 1.1rem;">
                                    <i class="fas fa-store me-2"></i> Rumah Makan
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div class="tab-content" id="registerTabContent">
                            <!-- Form Peternak -->
                            <div class="tab-pane fade show active" id="peternak" role="tabpanel">
                                <form action="proses/proses_daftar.php" method="POST">
                                    <input type="hidden" name="level" value="peternak">
                                    <h5 class="text-success mb-4"><i class="fas fa-info-circle me-2"></i> Informasi Akun
                                    </h5>
                                    <div class="mb-3">
                                        <label class="form-label text-muted small fw-bold">NAMA LENGKAP</label>
                                        <input type="text" name="nama_lengkap" class="form-control hover-scale" required
                                            placeholder="Sesuai KTP">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small fw-bold">USERNAME LOGIN</label>
                                            <input type="text" name="username" class="form-control hover-scale" required
                                                placeholder="Cth: peternak_asep">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small fw-bold">PASSWORD</label>
                                            <input type="password" name="password" class="form-control hover-scale"
                                                required placeholder="Minimal 6 karakter">
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label text-muted small fw-bold">NO. HANDPHONE / WA</label>
                                        <input type="text" name="no_hp" class="form-control hover-scale" required
                                            placeholder="0812xxxxxx">
                                    </div>

                                    <h5 class="text-success mb-4 mt-5"><i class="fas fa-home me-2"></i> Informasi
                                        Peternakan</h5>
                                    <div class="mb-3">
                                        <label class="form-label text-muted small fw-bold">ALAMAT KANDANG
                                            LENGKAP</label>
                                        <textarea name="alamat" class="form-control hover-scale" rows="2" required
                                            placeholder="Masukkan alamat operasional peternakan"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label text-muted small fw-bold">LUAS KANDANG</label>
                                        <input type="text" name="luas_kandang" class="form-control hover-scale" required
                                            placeholder="Cth: 200 m2 / Kapasitas 5000 Ekor">
                                    </div>

                                    <div class="alert alert-info border-0 rounded-3 small">
                                        <i class="fas fa-shield-alt me-2"></i> Data yang Anda kirim akan diverifikasi
                                        oleh Admin. Anda belum bisa login sampai akun disetujui (ACC).
                                    </div>
                                    <button type="submit"
                                        class="btn btn-success w-100 py-3 rounded-pill fw-bold mt-2 shadow-sm">Kirim
                                        Pendaftaran Peternak</button>
                                </form>
                            </div>

                            <!-- Form RM -->
                            <div class="tab-pane fade" id="rm" role="tabpanel">
                                <form action="proses/proses_daftar.php" method="POST">
                                    <input type="hidden" name="level" value="rumah_makan">
                                    <h5 class="text-warning mb-4"><i class="fas fa-info-circle me-2"></i> Didaftarkan
                                        Oleh PIC</h5>
                                    <div class="mb-3">
                                        <label class="form-label text-muted small fw-bold">NAMA RUMAH MAKAN</label>
                                        <input type="text" name="nama_lengkap" class="form-control hover-scale" required
                                            placeholder="Ex: RM Padang Sederhana">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small fw-bold">USERNAME LOGIN</label>
                                            <input type="text" name="username" class="form-control hover-scale" required
                                                placeholder="Cth: rm_sederhana">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small fw-bold">PASSWORD</label>
                                            <input type="password" name="password" class="form-control hover-scale"
                                                required placeholder="Minimal 6 karakter">
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label text-muted small fw-bold">KONTAK TELP/WA RUMAH MAKAN</label>
                                        <input type="text" name="no_hp" class="form-control hover-scale" required
                                            placeholder="No Telp Restoran">
                                    </div>

                                    <h5 class="text-warning mb-4 mt-5"><i class="fas fa-map-marked-alt me-2"></i> Detail
                                        Operasional</h5>
                                    <div class="mb-3">
                                        <label class="form-label text-muted small fw-bold">ALAMAT PENGIRIMAN
                                            (DEFAULT)</label>
                                        <textarea name="alamat" class="form-control hover-scale" rows="2" required
                                            placeholder="Alamat lengkap tujuan pengiriman unggas rutin"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label text-muted small fw-bold">NAMA PIC (Person in
                                            Charge)</label>
                                        <input type="text" name="kontak_person" class="form-control hover-scale"
                                            required placeholder="Nama pengelola / pemilik yang dapat dihubungi">
                                    </div>

                                    <div class="alert alert-warning text-dark border-0 rounded-3 small">
                                        <i class="fas fa-lock me-2"></i> Pendaftaran Rumah Makan wajib disetujui (ACC)
                                        Admin Asosiasi. Silakan menunggu setelah submit.
                                    </div>
                                    <button type="submit"
                                        class="btn btn-warning text-dark w-100 py-3 rounded-pill fw-bold mt-2 shadow-sm">Kirim
                                        Pendaftaran Rumah Makan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-secondary text-decoration-none"><i
                            class="fas fa-arrow-left me-2"></i> Kembali ke Halaman Login</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>