<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';

if (isset($_POST['id_setoran'])) {
    $id_setoran = (int) $_POST['id_setoran'];

    // Ambil data setoran
    $q_setoran = mysqli_query($conn, "SELECT * FROM setoran_panen WHERE id = $id_setoran AND status = 'pending'");
    if (mysqli_num_rows($q_setoran) > 0) {
        $data = mysqli_fetch_assoc($q_setoran);
        $kategori_id = $data['kategori_id'];
        $jumlah_ekor = $data['jumlah_ekor'];

        mysqli_begin_transaction($conn);
        try {
            // Update status setoran menjadi diterima
            mysqli_query($conn, "UPDATE setoran_panen SET status = 'diterima' WHERE id = $id_setoran");

            // Cek apakah stok ayam untuk kategori ini sudah ada
            $q_cek_stok = mysqli_query($conn, "SELECT id FROM stok_ayam WHERE kategori_id = $kategori_id");
            if (mysqli_num_rows($q_cek_stok) > 0) {
                // Tambahkan jumlah stok
                mysqli_query($conn, "UPDATE stok_ayam SET jumlah_stok = jumlah_stok + $jumlah_ekor WHERE kategori_id = $kategori_id");
            } else {
                // Insert stok baru jika belum ada
                mysqli_query($conn, "INSERT INTO stok_ayam (kategori_id, jumlah_stok) VALUES ($kategori_id, $jumlah_ekor)");
            }

            mysqli_commit($conn);
            $_SESSION['msg'] = "Setoran berhasil diverifikasi dan stok gudang ayam telah bertambah!";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['err'] = "Gagal memverifikasi setoran: " . $e->getMessage();
        }
    } else {
        $_SESSION['err'] = "Data setoran tidak ditemukan atau sudah diverifikasi sebelumnya.";
    }
} else {
    $_SESSION['err'] = "Akses tidak sah.";
}

header("Location: ../admin/setoran.php");
exit();
?>