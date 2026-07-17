<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'rumah_makan') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';

if (isset($_POST['pesan'])) {

    // Pastikan session id_rm sudah di-set
    if (!isset($_SESSION['id_rm'])) {
        $u_id = $_SESSION['user_id'];
        $q_rm = mysqli_query($conn, "SELECT id FROM rumah_makan WHERE user_id = $u_id");
        $_SESSION['id_rm'] = mysqli_fetch_assoc($q_rm)['id'];
    }

    $id_rm = $_SESSION['id_rm'];
    $kategori_id = (int) $_POST['kategori_id'];
    $jumlah_ekor = (int) $_POST['jumlah_ekor'];
    $tanggal_kirim = mysqli_real_escape_string($conn, $_POST['tanggal_kirim']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $total_harga = (float) $_POST['total_harga'];

    mysqli_begin_transaction($conn);

    try {
        // Ambil harga jual saat ini
        $q_kategori = mysqli_query($conn, "SELECT harga_jual FROM kategori_produk WHERE id = $kategori_id");
        $hk = mysqli_fetch_assoc($q_kategori);
        $harga_saat_ini = $hk['harga_jual'];

        // Cek stok apakah masih cukup (Concurrency handling)
        $q_stok = mysqli_query($conn, "SELECT jumlah_stok FROM stok_ayam WHERE kategori_id = $kategori_id FOR UPDATE");
        $stok_db = mysqli_fetch_assoc($q_stok)['jumlah_stok'];

        if ($jumlah_ekor > $stok_db) {
            throw new Exception("Maaf, stok tiba-tiba habis dipesan oleh user lain.");
        }

        // 1. Insert ke tabel pesanan (Stok BELUM dikurangi, status='pesan')
        $q_pesanan = "INSERT INTO pesanan (id_rumah_makan, tanggal_kirim, total_harga, catatan, status_pesanan)
                      VALUES ($id_rm, '$tanggal_kirim', $total_harga, '$catatan', 'pesan')";
        mysqli_query($conn, $q_pesanan);
        $id_pesanan = mysqli_insert_id($conn);

        // 2. Insert detail pesanan
        $q_detail = "INSERT INTO detail_pesanan (id_pesanan, kategori_id, jumlah_ekor, harga_saat_ini)
                     VALUES ($id_pesanan, $kategori_id, $jumlah_ekor, $harga_saat_ini)";
        mysqli_query($conn, $q_detail);

        mysqli_commit($conn);
        $_SESSION['msg'] = "Pesanan berhasil dibuat! Menunggu konfirmasi Admin.";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['msg'] = "Gagal memproses pesanan: " . $e->getMessage();
    }

    header("Location: ../rumah_makan/riwayat.php");
    exit();
}
?>