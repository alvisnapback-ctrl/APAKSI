<?php
session_start();
require '../config/database.php';

// Cek apakah user sudah login dan memiliki akses admin atau pimpinan
if (!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'pimpinan')) {
    $_SESSION['err'] = "Akses ditolak!";
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Check if the stock category exists
    $cek = mysqli_query($conn, "SELECT id FROM stok_ayam WHERE id = $id");

    if (mysqli_num_rows($cek) > 0) {
        // Prepare delete query
        $delete = mysqli_query($conn, "DELETE FROM stok_ayam WHERE id = $id");

        if ($delete) {
            $_SESSION['msg'] = "Data stok berhasil dihapus!";
        } else {
            $_SESSION['err'] = "Gagal menghapus data stok: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['err'] = "Data stok tidak ditemukan!";
    }
} else {
    $_SESSION['err'] = "ID stok tidak diberikan!";
}

header("Location: ../admin/stok.php");
exit();
?>