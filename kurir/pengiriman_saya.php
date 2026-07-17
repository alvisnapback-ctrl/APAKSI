<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'kurir') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Pengiriman Saya";
$user_id = $_SESSION['user_id'];

// Proses update status
if (isset($_POST['update_status'])) {
    $id_pengiriman = (int) $_POST['id_pengiriman'];
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_pengiriman']);

    // Upload bukti foto jika ada
    $foto_bukti_query = "";
    if (isset($_FILES['foto_bukti']) && $_FILES['foto_bukti']['error'] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "png" => "image/png");
        $filename = $_FILES["foto_bukti"]["name"];
        $filetype = $_FILES["foto_bukti"]["type"];
        $filesize = $_FILES["foto_bukti"]["size"];

        // Verifikasi ekstensi file
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if (array_key_exists(strtolower($ext), $allowed)) {
            // Verifikasi ukuran file maksimal 5MB
            $maxsize = 5 * 1024 * 1024;
            if ($filesize <= $maxsize) {
                $new_filename = time() . "_" . $filename;
                // Pastikan folder uploads ada
                if (!file_exists('../uploads')) {
                    mkdir('../uploads', 0777, true);
                }
                move_uploaded_file($_FILES["foto_bukti"]["tmp_name"], "../uploads/" . $new_filename);
                $foto_bukti_query = ", foto_bukti = '$new_filename'";
            } else {
                $error = "Ukuran file lebih dari batas maksimal (5MB).";
            }
        } else {
            $error = "Ada masalah dengan ekstensi file . Harap gunakan file jpg/png.";
        }
    }

    if (!isset($error)) {
        $q_update = "UPDATE pengiriman SET status_pengiriman = '$status_baru' $foto_bukti_query WHERE id = $id_pengiriman AND id_kurir = $user_id";
        if (mysqli_query($conn, $q_update)) {
            // Jika status pengiriman sampai, update status pesanan menjadi selesai
            if ($status_baru == 'sampai') {
                $q_get_pesanan = mysqli_query($conn, "SELECT id_pesanan FROM pengiriman WHERE id = $id_pengiriman");
                if ($r_pesanan = mysqli_fetch_assoc($q_get_pesanan)) {
                    $id_pesanan = $r_pesanan['id_pesanan'];
                    mysqli_query($conn, "UPDATE pesanan SET status_pesanan = 'selesai' WHERE id = $id_pesanan");
                }
            } else if ($status_baru == 'diperjalanan') {
                $q_get_pesanan = mysqli_query($conn, "SELECT id_pesanan FROM pengiriman WHERE id = $id_pengiriman");
                if ($r_pesanan = mysqli_fetch_assoc($q_get_pesanan)) {
                    $id_pesanan = $r_pesanan['id_pesanan'];
                    // Asumsikan status_pesanan juga bisa 'dikirim' jika sedang diperjalanan
                    mysqli_query($conn, "UPDATE pesanan SET status_pesanan = 'dikirim' WHERE id = $id_pesanan");
                }
            }
            $sukses = "Status pengiriman berhasil diperbarui!";
        } else {
            $error = "Gagal memperbarui status: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $title ?> - Peternakan
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>

<body>
    <div class="wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <div id="content">
            <nav class="navbar navbar-custom d-flex justify-content-between align-items-center mb-4">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-truck-fast text-primary me-2"></i>
                    <?= $title ?>
                </span>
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

            <?php if (isset($sukses)): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $sukses ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Filter Status -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-body">
                    <ul class="nav nav-pills nav-fill" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold" id="aktif-tab" data-bs-toggle="tab"
                                data-bs-target="#aktif" type="button" role="tab" aria-selected="true">
                                <i class="fas fa-motorcycle me-2"></i> Dalam Proses
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="selesai-tab" data-bs-toggle="tab"
                                data-bs-target="#selesai" type="button" role="tab" aria-selected="false">
                                <i class="fas fa-check-circle me-2"></i> Selesai
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="tab-content" id="myTabContent">
                <!-- Tab Dalam Proses -->
                <div class="tab-pane fade show active" id="aktif" role="tabpanel">
                    <div class="row g-4">
                        <?php
                        $q_aktif = "SELECT p.*, u.Alamat as alamat_lengkap, rm.kontak_person, rm.nama_rum as nama_rm, ps.tanggal_kirim, ps.catatan 
                                     FROM pengiriman p 
                                     JOIN pesanan ps ON p.id_pesanan = ps.id 
                                     JOIN tbl_rumah_makan rm ON ps.id_rumah_makan = rm.id_rum 
                                     JOIN tbl_user u ON rm.user_id = u.id_user 
                                     WHERE p.id_kurir = $user_id AND p.status_pengiriman != 'sampai'
                                     ORDER BY p.id DESC";
                        $r_aktif = mysqli_query($conn, $q_aktif) or die(mysqli_error($conn));
                        if (mysqli_num_rows($r_aktif) > 0) {
                            while ($row = mysqli_fetch_assoc($r_aktif)) {
                                ?>
                                <div class="col-md-6">
                                    <div class="card h-100 shadow-sm border-0" style="border-radius: 15px;">
                                        <div
                                            class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0 text-primary fw-bold">#PSN-
                                                <?= str_pad($row['id_pesanan'], 4, '0', STR_PAD_LEFT) ?>
                                            </h5>
                                            <?php
                                            $badge = $row['status_pengiriman'] == 'dijemput' ? 'bg-warning text-dark' : 'bg-info text-dark';
                                            ?>
                                            <span class="badge <?= $badge ?> rounded-pill px-3 py-2">
                                                <?= ucfirst($row['status_pengiriman']) ?>
                                            </span>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex mb-3">
                                                <div class="bg-light rounded p-3 me-3 text-center" style="min-width: 80px;">
                                                    <i class="fas fa-calendar-alt text-primary mb-1 fs-5"></i>
                                                    <div class="small fw-bold">
                                                        <?= date('d M y', strtotime($row['tanggal_kirim'])) ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-1">
                                                        <?= htmlspecialchars($row['nama_rm']) ?>
                                                    </h6>
                                                    <p class="mb-1 small text-muted"><i class="fas fa-user mb-1 me-1"></i>
                                                        <?= htmlspecialchars($row['kontak_person']) ?>
                                                    </p>
                                                    <p class="mb-0 small text-muted"><i
                                                            class="fas fa-map-marker-alt mb-1 me-1"></i>
                                                        <?= nl2br(htmlspecialchars($row['alamat_lengkap'])) ?>
                                                    </p>
                                                </div>
                                            </div>

                                            <?php if (!empty($row['catatan'])): ?>
                                                <div class="alert alert-light border small p-2 mb-3">
                                                    <strong><i class="fas fa-sticky-note me-1"></i> Catatan:</strong>
                                                    <?= htmlspecialchars($row['catatan']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-footer bg-white border-top-0 pb-4 pt-0">
                                            <button class="btn btn-primary w-100 rounded-pill fw-bold" data-bs-toggle="modal"
                                                data-bs-target="#updateModal<?= $row['id'] ?>">
                                                <i class="fas fa-edit me-1"></i> Update Status
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Update Status -->
                                <div class="modal fade" id="updateModal<?= $row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
                                            <div class="modal-header bg-light border-0" style="border-radius: 15px 15px 0 0;">
                                                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-edit me-2"></i>
                                                    Update Status Pengiriman</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" enctype="multipart/form-data">
                                                <div class="modal-body p-4">
                                                    <input type="hidden" name="id_pengiriman" value="<?= $row['id'] ?>">

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold text-muted small uppercase">Status Saat
                                                            Ini</label>
                                                        <select name="status_pengiriman" class="form-select status-select"
                                                            required onchange="toggleBuktiUpload(this, <?= $row['id'] ?>)">
                                                            <option value="dijemput" <?= $row['status_pengiriman'] == 'dijemput' ? 'selected' : '' ?>>Barang Dijemput</option>
                                                            <option value="diperjalanan"
                                                                <?= $row['status_pengiriman'] == 'diperjalanan' ? 'selected' : '' ?>>Dalam Perjalanan</option>
                                                            <option value="sampai" <?= $row['status_pengiriman'] == 'sampai' ? 'selected' : '' ?>>Sampai Tujuan</option>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3 upload-bukti" id="uploadBukti<?= $row['id'] ?>"
                                                        style="display: <?= $row['status_pengiriman'] == 'sampai' ? 'block' : 'none' ?>;">
                                                        <label class="form-label fw-bold text-muted small uppercase">Foto Bukti
                                                            Pengiriman (Opsional/Wajib jika Selesai)</label>
                                                        <input type="file" name="foto_bukti" class="form-control"
                                                            accept="image/jpeg,image/png,image/jpg">
                                                        <small class="text-muted d-block mt-1">Format: JPG, PNG. Maks
                                                            5MB.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 bg-light"
                                                    style="border-radius: 0 0 15px 15px;">
                                                    <button type="button" class="btn btn-secondary rounded-pill"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" name="update_status"
                                                        class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div class="col-12"><div class="alert alert-info text-center py-4 rounded-3 border-0 shadow-sm"><i class="fas fa-info-circle fs-3 d-block mb-3 text-info"></i> Tidak ada pengiriman yang sedang diproses.</div></div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Tab Selesai -->
                <div class="tab-pane fade" id="selesai" role="tabpanel">
                    <div class="card card-table">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID Pesanan</th>
                                            <th>Tujuan RM</th>
                                            <th>Waktu Selesai</th>
                                            <th>Bukti</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q_selesai = "SELECT p.*, rm.kontak_person, rm.nama_rum as nama_rm, ps.tanggal_kirim as waktu_diperbarui 
                                                     FROM pengiriman p 
                                                     JOIN pesanan ps ON p.id_pesanan = ps.id 
                                                     JOIN tbl_rumah_makan rm ON ps.id_rumah_makan = rm.id_rum 
                                                     JOIN tbl_user u ON rm.user_id = u.id_user 
                                                     WHERE p.id_kurir = $user_id AND p.status_pengiriman = 'sampai'
                                                     ORDER BY p.id DESC";
                                        $r_selesai = mysqli_query($conn, $q_selesai) or die(mysqli_error($conn));
                                        if (mysqli_num_rows($r_selesai) > 0) {
                                            while ($row = mysqli_fetch_assoc($r_selesai)) {
                                                echo "<tr>";
                                                echo "<td class='fw-bold text-success'>#PSN-" . str_pad($row['id_pesanan'], 4, '0', STR_PAD_LEFT) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['nama_rm']) . " (" . htmlspecialchars($row['kontak_person']) . ")</td>";
                                                echo "<td class='text-muted small'><i class='far fa-clock me-1'></i>" . date('d M Y, H:i', strtotime($row['waktu_diperbarui'])) . "</td>";
                                                echo "<td>";
                                                if (!empty($row['foto_bukti'])) {
                                                    echo "<a href='../uploads/" . htmlspecialchars($row['foto_bukti']) . "' target='_blank' class='btn btn-sm btn-outline-success rounded-pill'><i class='fas fa-image me-1'></i> Lihat</a>";
                                                } else {
                                                    echo "<span class='text-muted small'>-</span>";
                                                }
                                                echo "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Belum ada riwayat pengiriman selesai.</td></tr>";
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
    <script>
        function toggleBuktiUpload(select, id) {
            var uploadDiv = document.getElementById('uploadBukti' + id);
            if (select.value === 'sampai') {
                uploadDiv.style.display = 'block';
            } else {
                uploadDiv.style.display = 'none';
            }
        }
    </script>
</body>

</html>