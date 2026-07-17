<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'peternak') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Tambah Setoran Panen";
$user_id = $_SESSION['user_id'];

// Get peternak data
$q_pt = mysqli_query($conn, "SELECT id_peternak, nama_peternak FROM tbl_peternak WHERE user_id = $user_id");
if ($q_pt && mysqli_num_rows($q_pt) > 0) {
    $peternak = mysqli_fetch_assoc($q_pt);
    $id_peternak = $peternak['id_peternak'];
    $nama_peternak = $peternak['nama_peternak'];
} else {
    $id_peternak = 0;
    $nama_peternak = $_SESSION['nama'] ?? 'Peternak';
}

// Ambil semua kategori produk
$q_kategori = mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY nama_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?> - APAKSI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
    <style>
        .form-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .form-card .card-header-custom {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 22px 28px;
        }

        .form-card .card-body-custom {
            padding: 28px;
        }

        .info-card {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1px solid #86efac;
            border-radius: 20px;
            padding: 28px;
        }

        .info-step {
            display: flex;
            gap: 16px;
            margin-bottom: 22px;
            align-items: flex-start;
        }

        .info-step:last-child {
            margin-bottom: 0;
        }

        .info-step-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .estimasi-box {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1.5px solid #86efac;
            border-radius: 16px;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .form-control,
        .form-select {
            border-radius: 12px !important;
            padding: 13px 16px !important;
            font-size: 0.95rem;
            border: 1.5px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #22c55e !important;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15) !important;
            background-color: #ffffff !important;
        }

        .form-label-custom {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 8px;
            display: block;
        }

        .btn-submit-custom {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 14px 32px;
            font-size: 1rem;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3);
        }

        .btn-submit-custom:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(22, 163, 74, 0.4);
            color: #ffffff;
        }

        .btn-submit-custom:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            transform: none;
        }

        .preview-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #dcfce7;
            border: 1px solid #86efac;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #166534;
        }

        /* ===== CUSTOM DROPDOWN ELEGANT ===== */
        .custom-select-wrapper {
            position: relative;
            user-select: none;
        }

        .custom-select-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 16px;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.25s ease;
            min-height: 50px;
            font-size: 0.95rem;
        }

        .custom-select-trigger:hover {
            border-color: #86efac;
            background: #ffffff;
            box-shadow: 0 2px 12px rgba(34, 197, 94, 0.08);
        }

        .custom-select-trigger.open {
            border-color: #22c55e;
            background: #ffffff;
            border-radius: 12px 12px 0 0;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.12);
        }

        .trigger-value {
            flex: 1;
            font-size: 0.95rem;
            font-weight: 600;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .trigger-value.placeholder {
            color: #6c757d;
            font-weight: 400;
        }

        .trigger-price-badge {
            flex-shrink: 0;
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .trigger-chevron {
            flex-shrink: 0;
            color: #94a3b8;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.85rem;
        }

        .custom-select-trigger.open .trigger-chevron {
            transform: rotate(180deg);
            color: #22c55e;
        }

        /* Dropdown panel */
        .custom-dropdown-panel {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1.5px solid #22c55e;
            border-top: none;
            border-radius: 0 0 14px 14px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12);
            z-index: 999;
            display: none;
            flex-direction: column;
            max-height: 340px;
            overflow: hidden;
        }

        .custom-dropdown-panel.open {
            display: flex;
            animation: dropSlideIn 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes dropSlideIn {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Search box inside panel */
        .dropdown-search-box {
            padding: 12px 14px;
            border-bottom: 1px solid #f0fdf4;
            position: relative;
            flex-shrink: 0;
        }

        .dropdown-search-input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.88rem;
            outline: none;
            background: #f8fafc;
            transition: all 0.2s;
            color: #334155;
        }

        .dropdown-search-input:focus {
            border-color: #22c55e;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .dropdown-search-icon {
            position: absolute;
            left: 25px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.82rem;
            pointer-events: none;
        }

        /* Items list */
        .dropdown-items-list {
            overflow-y: auto;
            flex: 1;
            padding: 6px 0;
        }

        .dropdown-items-list::-webkit-scrollbar {
            width: 5px;
        }

        .dropdown-items-list::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        .dropdown-items-list::-webkit-scrollbar-thumb {
            background: #bbf7d0;
            border-radius: 10px;
        }

        .dropdown-item-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            cursor: pointer;
            transition: all 0.15s ease;
            border-left: 3px solid transparent;
            margin: 1px 6px;
            border-radius: 10px;
        }

        .dropdown-item-custom:hover {
            background: #f0fdf4;
            border-left-color: #22c55e;
        }

        .dropdown-item-custom.selected {
            background: #dcfce7;
            border-left-color: #16a34a;
        }

        .dropdown-item-custom.hidden {
            display: none;
        }

        .item-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #16a34a;
            font-size: 0.82rem;
        }

        .dropdown-item-custom.selected .item-icon {
            background: #bbf7d0;
            border-color: #4ade80;
        }

        .item-info {
            flex: 1;
            min-width: 0;
        }

        .item-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .item-price {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 500;
            margin-top: 1px;
        }

        .item-price-badge {
            flex-shrink: 0;
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            border-radius: 16px;
            padding: 3px 10px;
            font-size: 0.77rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .dropdown-item-custom.selected .item-price-badge {
            background: #bbf7d0;
            border-color: #4ade80;
        }

        .item-check {
            flex-shrink: 0;
            color: #16a34a;
            font-size: 0.9rem;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .dropdown-item-custom.selected .item-check {
            opacity: 1;
        }

        .dropdown-no-result {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 0.88rem;
            display: none;
        }

        .dropdown-no-result i {
            font-size: 1.5rem;
            display: block;
            margin-bottom: 6px;
            opacity: 0.4;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include '../includes/sidebar.php'; ?>
        <div id="content">

            <nav class="navbar navbar-custom">
                <span class="navbar-brand mb-0 h1">
                    <i class="fas fa-plus-circle text-success me-2"></i> Tambah Setoran Panen Baru
                </span>
            </nav>

            <?php if ($id_peternak == 0): ?>
                <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 15px;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Profil Peternak Anda belum lengkap. Silakan hubungi Admin Asosiasi untuk melengkapi data.
                </div>
            <?php else: ?>

                <?php if (isset($_SESSION['msg'])): ?>
                    <div class="alert alert-success d-flex align-items-center shadow-sm" role="alert"
                        style="border-radius:14px;">
                        <i class="fas fa-check-circle me-2 fs-5"></i>
                        <div><?= $_SESSION['msg'];
                        unset($_SESSION['msg']); ?></div>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['err'])): ?>
                    <div class="alert alert-danger d-flex align-items-center shadow-sm" role="alert"
                        style="border-radius:14px;">
                        <i class="fas fa-exclamation-triangle me-2 fs-5"></i>
                        <div><?= $_SESSION['err'];
                        unset($_SESSION['err']); ?></div>
                    </div>
                <?php endif; ?>

                <div class="row g-4">

                    <!-- FORM SETORAN -->
                    <div class="col-lg-8">
                        <div class="form-card">
                            <div class="card-header-custom d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0 fw-bold">
                                        <i class="fas fa-clipboard-list text-success me-2"></i>
                                        Form Setoran Panen
                                    </h5>
                                    <small class="text-muted">Isi data panen Anda dengan lengkap dan benar</small>
                                </div>
                                <span class="preview-pill">
                                    <i class="fas fa-user"></i> <?= htmlspecialchars($nama_peternak) ?>
                                </span>
                            </div>
                            <div class="card-body-custom">
                                <form action="../proses/tambah_setoran_peternak.php" method="POST"
                                    enctype="multipart/form-data" id="formSetoran">
                                    <input type="hidden" name="id_peternak" value="<?= $id_peternak ?>">
                                    <input type="hidden" name="redirect_to" value="tambah_setoran.php">

                                    <!-- Kategori Ayam — Elegant Dropdown -->
                                    <div class="mb-4">
                                        <label class="form-label-custom">
                                            <i class="fas fa-tag me-1 text-success"></i> Kategori / Grade Ayam
                                        </label>

                                        <!-- Hidden inputs for form & kalkulasi -->
                                        <input type="hidden" name="kategori_id" id="kategori_id" value="">
                                        <input type="hidden" id="selected_harga" value="0">

                                        <div id="cswWrapper" style="position:relative; user-select:none;">

                                            <!-- TRIGGER BUTTON -->
                                            <button type="button" id="cswTrigger" onclick="cswToggle()" style="
                                                display:flex; align-items:center; justify-content:space-between;
                                                width:100%; padding:13px 16px;
                                                background-color:#ffffff !important;
                                                border:1.5px solid #e2e8f0; border-radius:12px;
                                                cursor:pointer; font-size:0.95rem;
                                                color:#6c757d; font-family:inherit;
                                                transition:border-color 0.2s, box-shadow 0.2s;
                                                text-align:left; outline:none;
                                            ">
                                                <span id="cswLabel"
                                                    style="flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                                    -- Silahkan Pilih Kategori --
                                                </span>
                                                <span id="cswBadge"
                                                    style="display:none; background:#dcfce7; color:#15803d; border:1px solid #86efac; border-radius:20px; padding:2px 10px; font-size:0.78rem; font-weight:700; margin-left:8px; white-space:nowrap;"></span>
                                                <i class="fas fa-chevron-down" id="cswChevron"
                                                    style="margin-left:10px; color:#94a3b8; font-size:0.82rem; transition:transform 0.3s;"></i>
                                            </button>

                                            <!-- DROPDOWN PANEL -->
                                            <div id="cswPanel" style="
                                                display:none; position:absolute; top:100%; left:0; right:0;
                                                background:#ffffff; border:1.5px solid #22c55e; border-top:none;
                                                border-radius:0 0 14px 14px;
                                                box-shadow:0 16px 40px rgba(0,0,0,0.12);
                                                z-index:9999; flex-direction:column; max-height:320px; overflow:hidden;
                                            ">

                                                <!-- Search -->
                                                <div
                                                    style="padding:10px 12px; border-bottom:1px solid #f0fdf4; flex-shrink:0; position:relative;">
                                                    <i class="fas fa-search"
                                                        style="position:absolute; left:22px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.8rem;"></i>
                                                    <input type="text" id="cswSearch" placeholder="Cari kategori ayam..."
                                                        oninput="cswFilter(this.value)" autocomplete="off" style="
                                                        width:100%; padding:8px 12px 8px 32px;
                                                        border:1.5px solid #e2e8f0; border-radius:10px;
                                                        font-size:0.88rem; outline:none;
                                                        background:#f8fafc; color:#334155;
                                                        font-family:inherit;
                                                    ">
                                                </div>

                                                <!-- Items -->
                                                <div id="cswItems" style="overflow-y:auto; flex:1; padding:6px 0;">
                                                    <?php
                                                    if ($q_kategori) {
                                                        while ($rk = mysqli_fetch_assoc($q_kategori)) {
                                                            $id_k = $rk['id'];
                                                            $nama_k = htmlspecialchars($rk['nama_kategori']);
                                                            $harga_k = $rk['harga_beli'];
                                                            $harga_f = 'Rp ' . number_format($harga_k, 0, ',', '.') . '/ekor';
                                                            echo "
                                                        <div class='csw-item'
                                                            data-value='$id_k' data-harga='$harga_k'
                                                            data-nama='$nama_k' data-hargafmt='$harga_f'
                                                            onclick='cswSelect(this)'
                                                            style='display:flex; align-items:center; gap:12px; padding:11px 16px; cursor:pointer; border-left:3px solid transparent; margin:1px 6px; border-radius:10px; transition:all 0.15s;'
                                                            onmouseover=\"this.style.background='#f0fdf4'; this.style.borderLeftColor='#22c55e';\"
                                                            onmouseout=\"if(!this.classList.contains('csw-selected')){this.style.background=''; this.style.borderLeftColor='transparent';}\"
                                                        >
                                                            <div style='width:34px;height:34px;border-radius:9px;background:#f0fdf4;border:1px solid #bbf7d0;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#16a34a;font-size:0.82rem;'>
                                                                <i class='fas fa-feather-alt'></i>
                                                            </div>
                                                            <div style='flex:1; min-width:0;'>
                                                                <div style='font-size:0.9rem;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;'>$nama_k</div>
                                                                <div style='font-size:0.78rem;color:#64748b;margin-top:1px;'>Harga beli per ekor</div>
                                                            </div>
                                                            <span style='flex-shrink:0;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;border-radius:16px;padding:3px 10px;font-size:0.77rem;font-weight:700;white-space:nowrap;'>$harga_f</span>
                                                            <i class='fas fa-check-circle csw-check' style='flex-shrink:0;color:#16a34a;opacity:0;font-size:0.9rem;transition:opacity 0.2s;'></i>
                                                        </div>";
                                                        }
                                                    }
                                                    ?>
                                                    <div id="cswNoResult"
                                                        style="display:none;text-align:center;padding:20px;color:#94a3b8;font-size:0.88rem;">
                                                        <i class="fas fa-search-minus"
                                                            style="font-size:1.5rem;display:block;margin-bottom:6px;opacity:0.4;"></i>
                                                        Kategori tidak ditemukan
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- /cswWrapper -->
                                    </div>

                                    <!-- Volume & Tanggal -->
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label-custom">
                                                <i class="fas fa-sort-numeric-up me-1 text-success"></i> Volume (Ekor)
                                            </label>
                                            <input type="number" name="jumlah_ekor" id="jumlah_ekor" class="form-control"
                                                required min="1" placeholder="Contoh: 100" oninput="hitungEstimasi()">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">
                                                <i class="far fa-calendar-alt me-1 text-success"></i> Tanggal Setor
                                            </label>
                                            <input type="date" name="tanggal_setor" class="form-control" required
                                                value="<?= date('Y-m-d') ?>">
                                        </div>
                                    </div>

                                    <!-- Berat Timbangan -->
                                    <div class="mb-4">
                                        <label class="form-label-custom">
                                            <i class="fas fa-weight-hanging me-1 text-success"></i>
                                            Timbangan / Berat Aktual (Kg) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" step="0.01" name="total_berat" required class="form-control"
                                            placeholder="Contoh: 95.5">
                                    </div>

                                    <!-- Foto Bukti -->
                                    <div class="mb-4">
                                        <label class="form-label-custom">
                                            <i class="fas fa-camera me-1 text-success"></i>
                                            Foto Bukti Timbangan <span class="text-danger">*</span>
                                        </label>
                                        <input type="file" name="bukti_kiloan" class="form-control" required
                                            accept="image/*" onchange="previewFoto(this)">
                                        <small class="text-muted mt-1 d-block">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Upload foto timbangan hasil panen. Format: JPG/PNG, maks. 2MB.
                                        </small>
                                        <!-- Preview foto -->
                                        <div id="previewWrapper" class="mt-3 d-none">
                                            <img id="previewImg" src="#" alt="Preview"
                                                style="max-height:160px; border-radius:12px; border:2px solid #86efac; object-fit:cover;">
                                        </div>
                                    </div>

                                    <!-- Keterangan -->
                                    <div class="mb-4">
                                        <label class="form-label-custom">
                                            <i class="fas fa-comment-dots me-1 text-success"></i> Keterangan Khusus
                                            (Opsional)
                                        </label>
                                        <textarea name="keterangan" class="form-control" rows="2"
                                            placeholder="Catatan tambahan untuk petugas asosiasi..."></textarea>
                                    </div>

                                    <!-- Estimasi Pembayaran -->
                                    <div class="estimasi-box mb-4" id="estimasiBox">
                                        <div>
                                            <h6 class="text-success fw-bold mb-0 text-uppercase"
                                                style="font-size:0.78rem; letter-spacing:0.5px;">
                                                Estimasi Pembayaran Diterima
                                            </h6>
                                            <small class="text-muted" style="font-size:0.78rem;">
                                                Berdasarkan volume × harga beli per ekor
                                            </small>
                                        </div>
                                        <h3 class="text-success fw-bold mb-0" id="estimasiDisplay">Rp 0</h3>
                                    </div>

                                    <button type="submit" name="simpan" id="btnSubmit" class="btn-submit-custom" disabled>
                                        <i class="fas fa-paper-plane me-2"></i> Kirim Setoran ke Asosiasi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- INFO PANEL -->
                    <div class="col-lg-4">
                        <div class="info-card">
                            <div class="text-center mb-4">
                                <div class="bg-success bg-opacity-15 text-success rounded-circle d-flex justify-content-center align-items-center mx-auto mb-3"
                                    style="width: 65px; height: 65px;">
                                    <i class="fas fa-info-circle fa-2x"></i>
                                </div>
                                <h5 class="fw-bold mb-1">Panduan Setoran</h5>
                                <small class="text-muted">Cara kerja sistem penyetoran panen</small>
                            </div>

                            <div class="info-step">
                                <div class="info-step-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 fs-6">Isi Formulir</h6>
                                    <p class="text-muted small mb-0">Lengkapi data kategori ayam, volume, berat aktual, dan
                                        foto bukti timbangan dengan benar.</p>
                                </div>
                            </div>

                            <div class="info-step">
                                <div class="info-step-icon bg-warning bg-opacity-10 text-warning">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 fs-6">Menunggu Verifikasi</h6>
                                    <p class="text-muted small mb-0">Setoran berstatus <span
                                            class="badge bg-warning text-dark">Pending</span> hingga Admin Gudang melakukan
                                        pemeriksaan.</p>
                                </div>
                            </div>

                            <div class="info-step">
                                <div class="info-step-icon bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-check-double"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 fs-6">Diterima & Dicatat</h6>
                                    <p class="text-muted small mb-0">Setelah diverifikasi, setoran berstatus <span
                                            class="badge bg-success">Verified</span> dan pembayaran akan diproses.</p>
                                </div>
                            </div>

                            <div class="info-step">
                                <div class="info-step-icon bg-info bg-opacity-10 text-info">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 fs-6">Pantau di Riwayat</h6>
                                    <p class="text-muted small mb-0">Cek status seluruh setoran Anda melalui menu
                                        <strong>Riwayat Setoran</strong> di sidebar.</p>
                                </div>
                            </div>

                            <hr class="border-success opacity-25 my-3">
                            <a href="setoran_saya.php" class="btn btn-outline-success rounded-pill w-100 fw-bold">
                                <i class="fas fa-history me-2"></i> Lihat Riwayat Setoran
                            </a>
                        </div>
                    </div>

                </div><!-- /.row -->
            <?php endif; ?>

        </div><!-- /#content -->
    </div><!-- /.wrapper -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* ===== CSW DROPDOWN LOGIC ===== */
        const cswPanel = document.getElementById('cswPanel');
        const cswTrigger = document.getElementById('cswTrigger');
        const cswSearch = document.getElementById('cswSearch');

        function cswToggle() {
            const isOpen = cswPanel.style.display === 'flex';
            if (isOpen) cswClose(); else cswOpen();
        }

        function cswOpen() {
            cswPanel.style.display = 'flex';
            cswTrigger.style.borderColor = '#22c55e';
            cswTrigger.style.borderRadius = '12px 12px 0 0';
            cswTrigger.style.boxShadow = '0 0 0 3px rgba(34,197,94,0.12)';
            document.getElementById('cswChevron').style.transform = 'rotate(180deg)';
            setTimeout(() => cswSearch.focus(), 50);
        }

        function cswClose() {
            cswPanel.style.display = 'none';
            cswTrigger.style.borderColor = '#e2e8f0';
            cswTrigger.style.borderRadius = '12px';
            cswTrigger.style.boxShadow = '';
            document.getElementById('cswChevron').style.transform = '';
            cswSearch.value = '';
            cswFilter('');
        }

        function cswSelect(el) {
            // Reset semua item
            document.querySelectorAll('.csw-item').forEach(i => {
                i.classList.remove('csw-selected');
                i.style.background = '';
                i.style.borderLeftColor = 'transparent';
                i.querySelector('.csw-check').style.opacity = '0';
            });
            // Tandai item terpilih
            el.classList.add('csw-selected');
            el.style.background = '#f0fdf4';
            el.style.borderLeftColor = '#22c55e';
            el.querySelector('.csw-check').style.opacity = '1';

            const val = el.getAttribute('data-value');
            const harga = el.getAttribute('data-harga');
            const nama = el.getAttribute('data-nama');
            const hargafmt = el.getAttribute('data-hargafmt');

            // Update hidden inputs
            document.getElementById('kategori_id').value = val;
            document.getElementById('selected_harga').value = harga;

            // Update trigger label
            const lbl = document.getElementById('cswLabel');
            lbl.textContent = nama;
            lbl.style.color = '#1e293b';
            lbl.style.fontWeight = '600';

            // Show price badge
            const badge = document.getElementById('cswBadge');
            badge.textContent = hargafmt;
            badge.style.display = 'inline-block';

            cswClose();
            hitungEstimasi();
        }

        function cswFilter(kw) {
            const keyword = kw.toLowerCase().trim();
            let found = 0;
            document.querySelectorAll('.csw-item').forEach(item => {
                const nama = item.getAttribute('data-nama').toLowerCase();
                if (nama.includes(keyword)) {
                    item.style.display = 'flex';
                    found++;
                } else {
                    item.style.display = 'none';
                }
            });
            document.getElementById('cswNoResult').style.display = found === 0 ? 'block' : 'none';
        }

        // Tutup saat klik di luar
        document.addEventListener('click', e => {
            const wrap = document.getElementById('cswWrapper');
            if (wrap && !wrap.contains(e.target)) cswClose();
        });

        /* ===== ESTIMASI HITUNG ===== */
        function hitungEstimasi() {
            const harga = parseFloat(document.getElementById('selected_harga').value) || 0;
            const jumlah = parseInt(document.getElementById('jumlah_ekor').value) || 0;
            const total = harga * jumlah;
            const btn = document.getElementById('btnSubmit');
            const katId = document.getElementById('kategori_id').value;

            document.getElementById('estimasiDisplay').innerText =
                'Rp ' + total.toLocaleString('id-ID');

            btn.disabled = !(jumlah > 0 && harga > 0 && katId !== '');
        }

        /* ===== PREVIEW FOTO ===== */
        function previewFoto(input) {
            const wrapper = document.getElementById('previewWrapper');
            const img = document.getElementById('previewImg');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    img.src = e.target.result;
                    wrapper.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                wrapper.classList.add('d-none');
            }
        }
    </script>
</body>

</html>