<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';

if (isset($_POST['simpan'])) {
    $id_peternak = (int) $_POST['id_peternak'];
    $kategori_id = (int) $_POST['kategori_id'];
    $tanggal_setor = mysqli_real_escape_string($conn, $_POST['tanggal_setor']);
    $jumlah_ekor = (int) $_POST['jumlah_ekor'];
    $total_berat = !empty($_POST['total_berat']) ? (float) $_POST['total_berat'] : "NULL";
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Status langsung diterima jika admin yang input
    $status = 'diterima';

    // Transaction
    mysqli_begin_transaction($conn);

    try {
        // 1. Insert Setoran
        $q_insert = "INSERT INTO setoran_panen (id_peternak, kategori_id, tanggal_setor, jumlah_ekor, total_berat, status, keterangan) 
                     VALUES ($id_peternak, $kategori_id, '$tanggal_setor', $jumlah_ekor, $total_berat, '$status', '$keterangan')";
        mysqli_query($conn, $q_insert);

        // 2. Logika Stok Otomatis (Update stok_ayam)
        $q_cek_stok = "SELECT * FROM stok_ayam WHERE kategori_id = $kategori_id";
        $r_cek = mysqli_query($conn, $q_cek_stok);

        if (mysqli_num_rows($r_cek) > 0) {
            // Update jika stok kategori sudah ada
            mysqli_query($conn, "UPDATE stok_ayam SET jumlah_stok = jumlah_stok + $jumlah_ekor WHERE kategori_id = $kategori_id");
        } else {
            // Insert baru jika kategori belum ada di stok
            mysqli_query($conn, "INSERT INTO stok_ayam (kategori_id, jumlah_stok) VALUES ($kategori_id, $jumlah_ekor)");
        }

        mysqli_commit($conn);
        $_SESSION['msg'] = "Data setoran berhasil ditambahkan dan stok ayam bertambah!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['msg'] = "Gagal menyimpan data: " . $e->getMessage();
    }

    header("Location: ../admin/setoran.php");
    exit();
}
?>