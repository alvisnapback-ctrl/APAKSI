<?php
session_start();
require '../config/database.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // Ekripsi MD5 sesuai riquest

    $query = "SELECT * FROM tbl_user WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Check if account is still pending
        if (isset($row['status']) && $row['status'] == 'pending') {
            $_SESSION['error_msg'] = "Akun Anda berstatus PENDING. Silakan tunggu persetujuan Admin Asosiasi.";
            header("Location: ../index.php");
            exit();
        }

        // Set Session
        $id_user = $row['id_user'];
        $_SESSION['user_id'] = $id_user;
        $_SESSION['username'] = $row['username'];
        $_SESSION['level'] = $row['level'];

        // Get nama_lengkap based on level
        $nama_lengkap = $row['username']; // fallback
        if ($row['level'] == 'peternak') {
            $q_nama = mysqli_query($conn, "SELECT nama_peternak FROM tbl_peternak WHERE user_id = $id_user");
            if ($r_nama = mysqli_fetch_assoc($q_nama)) {
                $nama_lengkap = $r_nama['nama_peternak'];
            }
        } elseif ($row['level'] == 'rumah_makan') {
            $q_nama = mysqli_query($conn, "SELECT nama_rum FROM tbl_rumah_makan WHERE user_id = $id_user");
            if ($r_nama = mysqli_fetch_assoc($q_nama)) {
                $nama_lengkap = $r_nama['nama_rum'];
            }
        } elseif ($row['level'] == 'kurir') {
            $q_nama = mysqli_query($conn, "SELECT nama_kurir FROM tbl_kurir WHERE user_id = $id_user");
            if ($r_nama = mysqli_fetch_assoc($q_nama)) {
                $nama_lengkap = $r_nama['nama_kurir'];
            }
        }
        $_SESSION['nama_lengkap'] = $nama_lengkap;

        // Redirect based on role
        if ($row['level'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($row['level'] == 'pimpinan') {
            header("Location: ../admin/dashboard.php"); // Atau pimpinan/dashboard.php
        } elseif ($row['level'] == 'peternak') {
            header("Location: ../peternak/dashboard.php");
        } elseif ($row['level'] == 'rumah_makan') {
            header("Location: ../rumah_makan/dashboard.php");
        } elseif ($row['level'] == 'kurir') {
            header("Location: ../kurir/dashboard.php");
        }
    } else {
        $_SESSION['error_msg'] = "Username atau Password salah!";
        header("Location: ../index.php");
    }
} else {
    header("Location: ../index.php");
}
?>