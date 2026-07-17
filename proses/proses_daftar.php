<?php
session_start();
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    // Check if username exists
    $cek = mysqli_query($conn, "SELECT id_user FROM tbl_user WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['err'] = "Username '$username' sudah terdaftar. Silakan gunakan username lain.";
        header("Location: ../daftar.php");
        exit();
    }

    mysqli_begin_transaction($conn);
    try {
        $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
        // Insert User dengan status = 'pending'
        $q_user = "INSERT INTO tbl_user (username, password, level, No_telp, Alamat, status) 
                   VALUES ('$username', '$password', '$level', '$no_hp', '$alamat', 'pending')";
        mysqli_query($conn, $q_user);
        $user_id = mysqli_insert_id($conn);

        if ($level == 'peternak') {
            $luas_kandang = mysqli_real_escape_string($conn, $_POST['luas_kandang']);
            $q_peternak = "INSERT INTO tbl_peternak (user_id, nama_peternak, nama_kandang, kapasitas_bulanan) 
                           VALUES ($user_id, '$nama_lengkap', '$luas_kandang', 0)";
            mysqli_query($conn, $q_peternak);

        } elseif ($level == 'rumah_makan') {
            $kontak_person = mysqli_real_escape_string($conn, $_POST['kontak_person']);
            $q_rm = "INSERT INTO tbl_rumah_makan (user_id, nama_rum, kontak_person) 
                     VALUES ($user_id, '$nama_lengkap', '$kontak_person')";
            mysqli_query($conn, $q_rm);
        }

        mysqli_commit($conn);
        $_SESSION['msg'] = "Pendaftaran berhasil terdistribusi. Akun Anda berstatus PENDING. Harap hubungi Admin atau tunggu persetujuan.";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['err'] = "Terjadi kesalahan sistem saat mendaftar: " . $e->getMessage();
    }

    header("Location: ../daftar.php");
    exit();
}
?>