<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $user_id = (int) $_POST['user_id'];
    $redirect_url = $_POST['redirect_url'] ?? '../admin/dashboard.php';

    if ($action == 'approve') {
        $voucher = $_POST['voucher'];
        // Default voucher defined here (can be moved to DB later)
        $valid_voucher = 'ACC123';

        if ($voucher === $valid_voucher) {
            mysqli_query($conn, "UPDATE tbl_user SET status = 'aktif' WHERE id_user = $user_id");
            $_SESSION['msg'] = "Berhasil menyetujui akun mitra!";
        } else {
            $_SESSION['err'] = "Kode Voucher Salah! Silakan coba lagi.";
        }
    } elseif ($action == 'delete') {
        $level = $_POST['level'];
        mysqli_begin_transaction($conn);
        try {
            // Delete child rows first based on level
            if ($level == 'peternak') {
                mysqli_query($conn, "DELETE FROM tbl_peternak WHERE user_id = $user_id");
            } elseif ($level == 'rumah_makan') {
                mysqli_query($conn, "DELETE FROM tbl_rumah_makan WHERE user_id = $user_id");
            } elseif ($level == 'kurir') {
                mysqli_query($conn, "DELETE FROM tbl_kurir WHERE user_id = $user_id");
            }
            // Delete user
            mysqli_query($conn, "DELETE FROM tbl_user WHERE id_user = $user_id");
            mysqli_commit($conn);
            $_SESSION['msg'] = "Akun mitra berhasil dihapus sepenuhnya dari sistem.";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['err'] = "Gagal menghapus: " . $e->getMessage();
        }
    }

    header("Location: $redirect_url");
    exit();
}
?>