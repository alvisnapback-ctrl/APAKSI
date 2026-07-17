<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Pengaturan Harga Pasar Dinamis";

// Handle CRUD kategori ayam
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'update_kategori') {
        $id = (int) $_POST['id_kategori'];
        $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
        $bobot = mysqli_real_escape_string($conn, $_POST['bobot']);
        $harga_beli = (float) str_replace('.', '', $_POST['harga_beli']);
        $harga_jual = (float) str_replace('.', '', $_POST['harga_jual']);

        $q_update = "UPDATE kategori_produk SET nama_kategori = '$nama_kategori', bobot = '$bobot', harga_beli = $harga_beli, harga_jual = $harga_jual WHERE id = $id";
        if (mysqli_query($conn, $q_update)) {
            $_SESSION['msg'] = "Kategori berhasil diperbarui.";
        } else {
            $_SESSION['err'] = "Gagal mengupdate kategori: " . mysqli_error($conn);
        }
    } elseif ($action == 'add_kategori') {
        $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
        $bobot = mysqli_real_escape_string($conn, $_POST['bobot']);
        $harga_beli = (float) str_replace('.', '', $_POST['harga_beli']);
        $harga_jual = (float) str_replace('.', '', $_POST['harga_jual']);

        mysqli_begin_transaction($conn);
        try {
            $q_add = "INSERT INTO kategori_produk (nama_kategori, bobot, harga_beli, harga_jual) VALUES ('$nama_kategori', '$bobot', $harga_beli, $harga_jual)";
            if (mysqli_query($conn, $q_add)) {
                $new_id = mysqli_insert_id($conn);
                // Tambahkan inisial stok 0 untuk kategori baru agar sinkron dengan sistem stok
                mysqli_query($conn, "INSERT INTO stok_ayam (kategori_id, jumlah_stok) VALUES ($new_id, 0)");
                mysqli_commit($conn);
                $_SESSION['msg'] = "Kategori ayam baru berhasil ditambahkan.";
            } else {
                throw new Exception("Gagal menambah kategori: " . mysqli_error($conn));
            }
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['err'] = $e->getMessage();
        }
    } elseif ($action == 'delete_kategori') {
        $id = (int) $_POST['id_kategori'];
        mysqli_begin_transaction($conn);
        try {
            mysqli_query($conn, "DELETE FROM stok_ayam WHERE kategori_id = $id");
            mysqli_query($conn, "DELETE FROM kategori_produk WHERE id = $id");
            mysqli_commit($conn);
            $_SESSION['msg'] = "Kategori berhasil dihapus.";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['err'] = "Gagal menghapus kategori. Pastikan tidak ada transaksi yang terkait.";
        }
    }
    header("Location: pengaturan_harga.php");
    exit();
}

$q_kategori = mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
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

            <nav class="navbar navbar-custom">
                <span class="navbar-brand mb-0 h1"><i class="fas fa-tags text-primary me-2"></i> Pengaturan Harga
                    Pasar</span>
            </nav>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-success d-flex align-items-center mb-4 shadow-sm" role="alert"
                    style="border-radius:12px;">
                    <i class="fas fa-check-circle fs-4 me-3"></i>
                    <div>
                        <?= $_SESSION['msg'];
                        unset($_SESSION['msg']); ?>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['err'])): ?>
                <div class="alert alert-danger d-flex align-items-center mb-4 shadow-sm" role="alert"
                    style="border-radius:12px;">
                    <i class="fas fa-exclamation-triangle fs-4 me-3"></i>
                    <div>
                        <?= $_SESSION['err'];
                        unset($_SESSION['err']); ?>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card card-table border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h5 class="mb-0 fw-bold">Kontrol Kategori & Harga Komoditas</h5>
                        <span class="text-muted small"><i class="fas fa-info-circle me-1"></i> Tambah, edit, atau hapus
                            jenis ayam</span>
                    </div>
                    <button class="btn btn-primary-custom rounded-pill shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#addModal">
                        <i class="fas fa-plus me-1"></i> Tambah Kategori
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern table-hover px-3 text-center align-middle">
                        <thead>
                            <tr class="align-middle">
                                <th>No</th>
                                <th class="text-start">Kategori / Jenis Ayam</th>
                                <th>Bobot Ayam (kg)</th>
                                <th>Harga Beli (Mitra Peternak)</th>
                                <th>Harga Jual (Mitra Rumah makan)</th>
                                <th>Estimasi Margin</th>
                                <th>Simpan / Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_kategori) > 0): ?>
                                <?php $no = 1;
                                while ($row = mysqli_fetch_assoc($q_kategori)):
                                    $margin = $row['harga_jual'] - $row['harga_beli'];
                                    $margin_class = $margin > 0 ? 'text-success' : 'text-danger';
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="text-muted fw-bold">
                                                <?= $no++ ?>
                                            </span>
                                            <!-- Forms for this row -->
                                            <form id="update-form-<?= $row['id'] ?>" action="pengaturan_harga.php" method="POST" class="d-none">
                                                <input type="hidden" name="action" value="update_kategori">
                                                <input type="hidden" name="id_kategori" value="<?= $row['id'] ?>">
                                            </form>
                                            <form id="delete-form-<?= $row['id'] ?>" action="pengaturan_harga.php" method="POST" class="d-none">
                                                <input type="hidden" name="action" value="delete_kategori">
                                                <input type="hidden" name="id_kategori" value="<?= $row['id'] ?>">
                                            </form>
                                        </td>

                                        <td class="text-start">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light border-0"><i
                                                        class="fas fa-feather-alt text-success"></i></span>
                                                <input type="text" name="nama_kategori"
                                                    form="update-form-<?= $row['id'] ?>"
                                                    class="form-control bg-light border-0 fw-bold"
                                                    value="<?= htmlspecialchars($row['nama_kategori']) ?>"
                                                    placeholder="Nama Kategori" required>
                                            </div>
                                        </td>

                                        <td>
                                            <input type="text" name="bobot"
                                                form="update-form-<?= $row['id'] ?>"
                                                class="form-control form-control-sm text-center fw-bold bg-light border-0"
                                                value="<?= htmlspecialchars($row['bobot'] ?? '') ?>"
                                                placeholder="Misal: 1kg">
                                        </td>

                                        <td>
                                            <div class="input-group input-group-sm w-100 mx-auto">
                                                <span class="input-group-text bg-light border-end-0">Rp</span>
                                                <input type="text" name="harga_beli"
                                                    form="update-form-<?= $row['id'] ?>"
                                                    class="form-control border-start-0 fw-bold text-danger rupiah-input"
                                                    value="<?= number_format($row['harga_beli'], 0, ',', '.') ?>" required>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="input-group input-group-sm w-100 mx-auto">
                                                <span class="input-group-text bg-light border-end-0">Rp</span>
                                                <input type="text" name="harga_jual"
                                                    form="update-form-<?= $row['id'] ?>"
                                                    class="form-control border-start-0 fw-bold text-success rupiah-input"
                                                    value="<?= number_format($row['harga_jual'], 0, ',', '.') ?>" required>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="fw-bold <?= $margin_class ?>">
                                                <?= $margin > 0 ? '+' : '' ?> Rp
                                                <?= number_format($margin, 0, ',', '.') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <button type="submit"
                                                    form="update-form-<?= $row['id'] ?>"
                                                    class="btn btn-sm btn-success shadow-sm"
                                                    style="border-radius:6px; min-width:35px;" title="Simpan Perubahan">
                                                    <i class="fas fa-save"></i>
                                                </button>
                                                <button type="submit"
                                                    form="delete-form-<?= $row['id'] ?>"
                                                    class="btn btn-sm btn-danger shadow-sm"
                                                    style="border-radius:6px; min-width:35px;"
                                                    onclick="return confirm('Kategori ini akan dihapus permanen. Lanjutkan?')"
                                                    title="Hapus Kategori">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-muted py-4">Belum ada kategori ayam.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="alert bg-success bg-opacity-10 border-success border-opacity-25 border-start border-4 mt-4"
                style="border-radius: 12px;">
                <h6 class="fw-bold text-success"><i class="fas fa-lightbulb me-2"></i> Catatan Harga Dinamis</h6>
                <p class="mb-0 text-dark small">Perubahan harga beli dan jual akan langsung berdampak pada seluruh
                    transaksi <strong>baru</strong> yang dilakukan oleh Peternak (saat setor) dan Rumah Makan (saat
                    memesan) di sistem.</p>
            </div>
        </div>
    </div>
    </div>

    <!-- Modal Add Category -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Tambah Kategori
                        Ayam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="pengaturan_harga.php" method="POST">
                        <input type="hidden" name="action" value="add_kategori">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control bg-light border-0"
                                placeholder="Misal: Ayam Ukuran Sedang" required
                                style="border-radius:10px; padding:12px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Spesifikasi Bobot</label>
                            <input type="text" name="bobot" class="form-control bg-light border-0"
                                placeholder="Misal: 1.0 - 1.2 kg" required style="border-radius:10px; padding:12px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small text-uppercase">Harga Beli
                                (Peternak)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted">Rp</span>
                                <input type="text" name="harga_beli" class="form-control bg-light border-0 rupiah-input"
                                    placeholder="0" required style="border-radius:0 10px 10px 0; padding:12px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold small text-uppercase">Harga Jual (Rumah Makan)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted">Rp</span>
                                <input type="text" name="harga_jual" class="form-control bg-light border-0 rupiah-input"
                                    placeholder="0" required style="border-radius:0 10px 10px 0; padding:12px;">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill fw-bold">Simpan
                            Kategori</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const rupiahInputs = document.querySelectorAll('.rupiah-input');
        
        function formatRupiahValue(value) {
            let clean = value.replace(/[^0-9]/g, '');
            if (clean === '') return '';
            
            // Reverse the string and add dot every 3 digits, then reverse back
            let reversed = clean.split('').reverse().join('');
            let matches = reversed.match(/\d{1,3}/g);
            let formatted = matches.join('.').split('').reverse().join('');
            return formatted;
        }

        rupiahInputs.forEach(input => {
            // Format initial value if any
            if (input.value) {
                input.value = formatRupiahValue(input.value);
            }
            
            // Format input as user types
            input.addEventListener('input', function(e) {
                let cursorPosition = this.selectionStart;
                let originalLength = this.value.length;
                
                let formattedValue = formatRupiahValue(this.value);
                this.value = formattedValue;
                
                // Adjust cursor position after formatting
                let newLength = formattedValue.length;
                let diff = newLength - originalLength;
                let newCursorPosition = cursorPosition + diff;
                this.setSelectionRange(newCursorPosition, newCursorPosition);
            });
        });

        // Strip dots before form submission
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                // Find all inputs with class .rupiah-input that belong to this form
                const formRupiahInputs = Array.from(document.querySelectorAll('.rupiah-input'))
                    .filter(input => input.form === form);
                formRupiahInputs.forEach(input => {
                    input.value = input.value.replace(/\./g, '');
                });
            });
        });
    });
    </script>
</body>

</html>