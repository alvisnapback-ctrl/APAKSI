<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'rumah_makan') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';
$title = "Form Order Daging Ayam";

$q_stok = mysqli_query($conn, "
    SELECT COALESCE(s.jumlah_stok, 0) AS jumlah_stok, k.id, k.nama_kategori, k.harga_jual 
    FROM kategori_produk k 
    LEFT JOIN stok_ayam s ON k.id = s.kategori_id 
    ORDER BY k.id ASC
");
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

            <nav class="navbar navbar-custom">
                <span class="navbar-brand mb-0 h1">
                    <i class="fas fa-cart-arrow-down text-success me-2"></i> Pengajuan Permintaan Suplai
                </span>
            </nav>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-info d-flex align-items-center" role="alert" style="border-radius:12px;">
                    <i class="fas fa-info-circle me-2"></i>
                    <div><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- FORM CARD -->
                <div class="col-md-7 col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius:20px;">
                        <div class="card-header bg-white py-4 border-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-clipboard-check text-primary me-2"></i> Form Detail Pemesanan
                            </h5>
                            <span class="badge bg-light text-dark border">
                                <i class="fas fa-shield-alt text-success"></i> Transaksi Aman
                            </span>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <form action="../proses/tambah_pesanan.php" method="POST">

                                <!-- ===== KATEGORI — ELEGANT CUSTOM DROPDOWN ===== -->
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-bold small text-uppercase">
                                        <i class="fas fa-tag me-1"></i> Pilih Kategori &amp; Ketersediaan Gudang
                                    </label>

                                    <input type="hidden" name="kategori_id" id="kategori_id" value="">
                                    <input type="hidden" id="selected_harga" value="0">
                                    <input type="hidden" id="selected_stok"  value="0">

                                    <div id="cswWrapper" style="position:relative; user-select:none;">

                                        <!-- TRIGGER -->
                                        <button type="button" id="cswTrigger" onclick="cswToggle()" style="
                                            display:flex; align-items:center; justify-content:space-between;
                                            width:100%; padding:14px 16px;
                                            background-color:#ffffff !important;
                                            border:1.5px solid #e2e8f0; border-radius:12px;
                                            cursor:pointer; font-size:0.95rem; color:#6c757d;
                                            font-family:inherit; text-align:left; outline:none;
                                            transition:border-color 0.2s, box-shadow 0.2s;">
                                            <span id="cswLabel" style="flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                                -- Silakan Pilih Item --
                                            </span>
                                            <span id="cswBadge" style="display:none; background:#dcfce7; color:#15803d; border:1px solid #86efac; border-radius:20px; padding:2px 10px; font-size:0.78rem; font-weight:700; margin-left:8px; white-space:nowrap;"></span>
                                            <i class="fas fa-chevron-down" id="cswChevron" style="margin-left:10px; color:#94a3b8; font-size:0.82rem; transition:transform 0.3s;"></i>
                                        </button>

                                        <!-- PANEL -->
                                        <div id="cswPanel" style="
                                            display:none; position:absolute; top:100%; left:0; right:0;
                                            background:#ffffff; border:1.5px solid #22c55e; border-top:none;
                                            border-radius:0 0 14px 14px;
                                            box-shadow:0 16px 40px rgba(0,0,0,0.12);
                                            z-index:9999; flex-direction:column; max-height:320px; overflow:hidden;">

                                            <!-- Search -->
                                            <div style="padding:10px 12px; border-bottom:1px solid #f0fdf4; flex-shrink:0; position:relative;">
                                                <i class="fas fa-search" style="position:absolute; left:22px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.8rem;"></i>
                                                <input type="text" id="cswSearch" placeholder="Cari kategori ayam..."
                                                    oninput="cswFilter(this.value)" autocomplete="off" style="
                                                    width:100%; padding:8px 12px 8px 32px;
                                                    border:1.5px solid #e2e8f0; border-radius:10px;
                                                    font-size:0.88rem; outline:none;
                                                    background:#f8fafc; color:#334155; font-family:inherit;">
                                            </div>

                                            <!-- Items -->
                                            <div id="cswItems" style="overflow-y:auto; flex:1; padding:6px 0;">
                                                <?php while ($row = mysqli_fetch_assoc($q_stok)):
                                                    $id_k       = $row['id'];
                                                    $nama_k     = htmlspecialchars($row['nama_kategori']);
                                                    $harga_k    = $row['harga_jual'];
                                                    $stok_k     = $row['jumlah_stok'];
                                                    $harga_f    = 'Rp ' . number_format($harga_k, 0, ',', '.') . '/ekor';
                                                    $stok_label = $stok_k > 0 ? "Stok: $stok_k ekor" : "Stok habis";
                                                    $sc         = $stok_k > 0 ? '#16a34a' : '#dc2626';
                                                    $sb         = $stok_k > 0 ? '#f0fdf4'  : '#fef2f2';
                                                    $sbr        = $stok_k > 0 ? '#bbf7d0'  : '#fecaca';
                                                ?>
                                                <div class="csw-item"
                                                    data-value="<?= $id_k ?>"
                                                    data-harga="<?= $harga_k ?>"
                                                    data-stok="<?= $stok_k ?>"
                                                    data-nama="<?= $nama_k ?>"
                                                    data-hargafmt="<?= $harga_f ?>"
                                                    onclick="cswSelect(this)"
                                                    style="display:flex; align-items:center; gap:12px; padding:11px 16px; cursor:pointer; border-left:3px solid transparent; margin:1px 6px; border-radius:10px; transition:all 0.15s;"
                                                    onmouseover="this.style.background='#f0fdf4'; this.style.borderLeftColor='#22c55e';"
                                                    onmouseout="if(!this.classList.contains('csw-selected')){this.style.background=''; this.style.borderLeftColor='transparent';}">
                                                    <div style="width:34px;height:34px;border-radius:9px;background:#f0fdf4;border:1px solid #bbf7d0;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#16a34a;font-size:0.82rem;">
                                                        <i class="fas fa-feather-alt"></i>
                                                    </div>
                                                    <div style="flex:1; min-width:0;">
                                                        <div style="font-size:0.9rem;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= $nama_k ?></div>
                                                        <div style="font-size:0.78rem;margin-top:2px;">
                                                            <span style="color:<?= $sc ?>;background:<?= $sb ?>;border:1px solid <?= $sbr ?>;border-radius:10px;padding:1px 7px;font-weight:600;"><?= $stok_label ?></span>
                                                        </div>
                                                    </div>
                                                    <span style="flex-shrink:0;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;border-radius:16px;padding:3px 10px;font-size:0.77rem;font-weight:700;white-space:nowrap;"><?= $harga_f ?></span>
                                                    <i class="fas fa-check-circle csw-check" style="flex-shrink:0;color:#16a34a;opacity:0;font-size:0.9rem;transition:opacity 0.2s;"></i>
                                                </div>
                                                <?php endwhile; ?>
                                                <div id="cswNoResult" style="display:none;text-align:center;padding:20px;color:#94a3b8;font-size:0.88rem;">
                                                    <i class="fas fa-search-minus" style="font-size:1.5rem;display:block;margin-bottom:6px;opacity:0.4;"></i>
                                                    Kategori tidak ditemukan
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- /cswWrapper -->
                                    <small id="stokHelp" class="text-danger fw-bold mt-1 d-block"></small>
                                </div>

                                <!-- Volume & Tanggal -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted fw-bold small text-uppercase">
                                            <i class="fas fa-balance-scale me-1"></i> Jumlah Kebutuhan (Ekor)
                                        </label>
                                        <input type="number" name="jumlah_ekor" id="jumlah_ekor"
                                            class="form-control bg-light border-0 fs-5 fw-bold text-primary"
                                            required min="1" oninput="hitungTotal()" placeholder="0"
                                            style="border-radius:12px; padding:15px;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted fw-bold small text-uppercase">
                                            <i class="far fa-calendar-alt me-1"></i> Target Tanggal Pengiriman
                                        </label>
                                        <input type="date" name="tanggal_kirim"
                                            class="form-control bg-light border-0 text-muted fw-bold"
                                            required min="<?= date('Y-m-d') ?>"
                                            style="border-radius:12px; padding:15px 15px 16px 15px;">
                                    </div>
                                </div>

                                <!-- Catatan -->
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-bold small text-uppercase">
                                        <i class="fas fa-comment-dots me-1"></i> Catatan Khusus
                                    </label>
                                    <textarea name="catatan" class="form-control bg-light border-0" rows="3"
                                        placeholder="Masukkan instruksi pemotongan atau catatan untuk kurir..."
                                        style="border-radius:12px; padding:15px;"></textarea>
                                </div>

                                <hr class="my-4 text-muted">

                                <!-- Estimasi -->
                                <div class="d-flex justify-content-between align-items-center mb-4 p-4 rounded-4 bg-success bg-opacity-10 border border-success border-opacity-25">
                                    <div>
                                        <h6 class="text-success fw-bold mb-0 text-uppercase small">Estimasi Total Pembayaran</h6>
                                        <small class="text-muted">Dibayarkan saat serah terima barang (COD)</small>
                                    </div>
                                    <h2 class="text-success fw-bold mb-0" id="totalDisplay">Rp 0</h2>
                                </div>
                                <input type="hidden" name="total_harga" id="total_harga" value="0">

                                <button type="submit" name="pesan" id="btnPesan"
                                    class="btn btn-primary-custom w-100 py-3 rounded-pill fs-5" disabled>
                                    <i class="fas fa-paper-plane me-2"></i> Ajukan Formulir Pesanan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- INFO CARD -->
                <div class="col-md-5 col-lg-4">
                    <div class="card border-0 shadow-sm" style="border-radius:20px; background:#f8fafc;">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center mx-auto mb-3" style="width:70px; height:70px;">
                                    <i class="fas fa-lightbulb fa-2x"></i>
                                </div>
                                <h5 class="fw-bold">Informasi Sistem Pre-Order</h5>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="text-primary me-3"><i class="fas fa-sync-alt fs-5"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1 fs-6">Stock Realtime Gudang</h6>
                                    <p class="text-muted small">Angka stok yang tertera adalah stok aktual yang belum direservasi oleh rumah makan lain.</p>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="text-success me-3"><i class="fas fa-check-double fs-5"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1 fs-6">Proses Validasi Admin</h6>
                                    <p class="text-muted small">Pesanan yang diajukan akan berstatus <span class="badge bg-secondary">Baru</span> hingga Tim Admin menyetujui.</p>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="text-danger me-3"><i class="fas fa-truck-moving fs-5"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1 fs-6">Pengiriman Terjadwal</h6>
                                    <p class="text-muted small">Kurir asosiasi akan mengirimkan pesanan pada tanggal yang Anda tentukan (Pagi Hari).</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        /* ===== CSW DROPDOWN ===== */
        const cswPanel   = document.getElementById('cswPanel');
        const cswTrigger = document.getElementById('cswTrigger');
        const cswSearch  = document.getElementById('cswSearch');

        function cswToggle() {
            cswPanel.style.display === 'flex' ? cswClose() : cswOpen();
        }
        function cswOpen() {
            cswPanel.style.display = 'flex';
            cswTrigger.style.borderColor  = '#22c55e';
            cswTrigger.style.borderRadius = '12px 12px 0 0';
            cswTrigger.style.boxShadow    = '0 0 0 3px rgba(34,197,94,0.12)';
            document.getElementById('cswChevron').style.transform = 'rotate(180deg)';
            setTimeout(() => cswSearch.focus(), 50);
        }
        function cswClose() {
            cswPanel.style.display = 'none';
            cswTrigger.style.borderColor  = '#e2e8f0';
            cswTrigger.style.borderRadius = '12px';
            cswTrigger.style.boxShadow    = '';
            document.getElementById('cswChevron').style.transform = '';
            cswSearch.value = '';
            cswFilter('');
        }
        function cswSelect(el) {
            document.querySelectorAll('.csw-item').forEach(i => {
                i.classList.remove('csw-selected');
                i.style.background = '';
                i.style.borderLeftColor = 'transparent';
                i.querySelector('.csw-check').style.opacity = '0';
            });
            el.classList.add('csw-selected');
            el.style.background = '#f0fdf4';
            el.style.borderLeftColor = '#22c55e';
            el.querySelector('.csw-check').style.opacity = '1';

            document.getElementById('kategori_id').value   = el.getAttribute('data-value');
            document.getElementById('selected_harga').value = el.getAttribute('data-harga');
            document.getElementById('selected_stok').value  = el.getAttribute('data-stok');

            const lbl = document.getElementById('cswLabel');
            lbl.textContent  = el.getAttribute('data-nama');
            lbl.style.color  = '#1e293b';
            lbl.style.fontWeight = '600';

            const badge = document.getElementById('cswBadge');
            badge.textContent    = el.getAttribute('data-hargafmt');
            badge.style.display  = 'inline-block';

            cswClose();
            hitungTotal();
        }
        function cswFilter(kw) {
            const keyword = kw.toLowerCase().trim();
            let found = 0;
            document.querySelectorAll('.csw-item').forEach(item => {
                const match = item.getAttribute('data-nama').toLowerCase().includes(keyword);
                item.style.display = match ? 'flex' : 'none';
                if (match) found++;
            });
            document.getElementById('cswNoResult').style.display = found === 0 ? 'block' : 'none';
        }
        document.addEventListener('click', e => {
            const wrap = document.getElementById('cswWrapper');
            if (wrap && !wrap.contains(e.target)) cswClose();
        });

        /* ===== HITUNG TOTAL ===== */
        function hitungTotal() {
            const harga  = parseFloat(document.getElementById('selected_harga').value) || 0;
            const stok   = parseInt(document.getElementById('selected_stok').value) || 0;
            const jumlah = parseInt(document.getElementById('jumlah_ekor').value) || 0;
            const total  = harga * jumlah;
            const btn    = document.getElementById('btnPesan');
            const help   = document.getElementById('stokHelp');
            const katId  = document.getElementById('kategori_id').value;

            if (jumlah > stok) {
                help.innerHTML = "<i class='fas fa-exclamation-circle me-1'></i> Volume melebihi batas! Gudang hanya memiliki " + stok + " ekor.";
                btn.disabled = true;
            } else if (jumlah > 0 && harga > 0 && katId !== '') {
                help.innerText = "";
                btn.disabled = false;
            } else {
                help.innerText = "";
                btn.disabled = true;
            }
            document.getElementById('total_harga').value = total;
            document.getElementById('totalDisplay').innerText = "Rp " + total.toLocaleString('id-ID');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>