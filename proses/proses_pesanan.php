<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id_pesanan = (int) $_POST['id_pesanan'];

    if ($action == 'proses') {
        $kategori_id = (int) $_POST['kategori_id'];
        $jumlah_ekor = (int) $_POST['jumlah_ekor'];

        mysqli_begin_transaction($conn);
        try {
            // Cek stok apakah masih mencukupi
            $q_stok = mysqli_query($conn, "SELECT jumlah_stok FROM stok_ayam WHERE kategori_id = $kategori_id FOR UPDATE");
            $stok = mysqli_fetch_assoc($q_stok)['jumlah_stok'];

            if ($stok < $jumlah_ekor) {
                // Stok Kurang, batalkan status proses
                throw new Exception("Stok tidak mencukupi untuk memproses pesanan ini. Stok tersedia: " . $stok);
            }

            // Kurangi Stok Ayam
            mysqli_query($conn, "UPDATE stok_ayam SET jumlah_stok = jumlah_stok - $jumlah_ekor WHERE kategori_id = $kategori_id");

            // Update Status Pesanan menjadi diproses
            mysqli_query($conn, "UPDATE pesanan SET status_pesanan = 'diproses' WHERE id = $id_pesanan");

            mysqli_commit($conn);
            $_SESSION['msg'] = "Pesanan berhasil diproses. Stok ayam telah dikurangi otomatis.";

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['err'] = "Gagal memproses: " . $e->getMessage();
        }

    } elseif ($action == 'kirim') {
        $id_kurir = (int) $_POST['id_kurir'];

        // Update ke Sedang Dikirim
        mysqli_query($conn, "UPDATE pesanan SET status_pesanan = 'dikirim' WHERE id = $id_pesanan");

        // Logika untuk men-assign kurir ke tabel pengiriman
        $q_insert_pengiriman = "INSERT INTO pengiriman (id_pesanan, id_kurir, status_pengiriman) VALUES ($id_pesanan, $id_kurir, 'dijemput')";
        mysqli_query($conn, $q_insert_pengiriman);

        $_SESSION['msg'] = "Status pesanan diubah menjadi: Sedang Dikirim dan Kurir bertugas mengantarkan.";
    } elseif ($action == 'selesai') {
        // Update ke Selesai
        mysqli_query($conn, "UPDATE pesanan SET status_pesanan = 'selesai' WHERE id = $id_pesanan");
        $_SESSION['msg'] = "Pesanan telah selesai/sampai ke pelanggan.";
    }

    header("Location: ../admin/pesanan.php");
    exit();
}
?>