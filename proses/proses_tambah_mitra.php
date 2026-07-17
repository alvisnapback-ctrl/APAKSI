<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Check if username exists
    $cek = mysqli_query($conn, "SELECT id_user FROM tbl_user WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['err'] = "Username '$username' sudah terdaftar. Silakan gunakan username lain.";
        if ($level == 'peternak') {
            header("Location: ../admin/peternak.php");
        } else {
            header("Location: ../admin/rumah_makan.php");
        }
        exit();
    }

    mysqli_begin_transaction($conn);
    try {
        // Insert User dengan status = 'aktif'
        $q_user = "INSERT INTO tbl_user (username, password, level, No_telp, Alamat, status) 
                   VALUES ('$username', '$password', '$level', '$no_telp', '$alamat', 'aktif')";
        mysqli_query($conn, $q_user);
        $user_id = mysqli_insert_id($conn);

        if ($level == 'peternak') {
            $nama_peternak = mysqli_real_escape_string($conn, $_POST['nama_peternak']);
            $nama_kandang = mysqli_real_escape_string($conn, $_POST['nama_kandang']);
            $kapasitas_bulanan = (int) $_POST['kapasitas_bulanan'];
            $tanggal_bergabung = mysqli_real_escape_string($conn, $_POST['tanggal_bergabung']);
            if (empty($tanggal_bergabung)) {
                $tanggal_bergabung = date('Y-m-d');
            }

            $q_peternak = "INSERT INTO tbl_peternak (user_id, nama_peternak, nama_kandang, kapasitas_bulanan, tanggal_bergabung) 
                           VALUES ($user_id, '$nama_peternak', '$nama_kandang', $kapasitas_bulanan, '$tanggal_bergabung')";
            mysqli_query($conn, $q_peternak);

            $_SESSION['msg'] = "Berhasil menambahkan Mitra Peternak Baru!";
            header("Location: ../admin/peternak.php");

        } elseif ($level == 'rumah_makan') {
            $nama_rum = mysqli_real_escape_string($conn, $_POST['nama_rum']);
            $kontak_person = mysqli_real_escape_string($conn, $_POST['kontak_person']);

            $q_rm = "INSERT INTO tbl_rumah_makan (user_id, nama_rum, kontak_person) 
                     VALUES ($user_id, '$nama_rum', '$kontak_person')";
            mysqli_query($conn, $q_rm);

            $_SESSION['msg'] = "Berhasil menambahkan Mitra Rumah Makan Baru!";
            header("Location: ../admin/rumah_makan.php");
        }

        mysqli_commit($conn);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['err'] = "Terjadi kesalahan sistem saat menyimpan data: " . $e->getMessage();
        if ($level == 'peternak') {
            header("Location: ../admin/peternak.php");
        } else {
            header("Location: ../admin/rumah_makan.php");
        }
    }
    exit();
}
?>
