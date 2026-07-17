<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'peternak') {
    header("Location: ../index.php");
    exit();
}
require '../config/database.php';

// Tentukan halaman redirect (tambah_setoran.php atau setoran_saya.php)
$redirect_page = isset($_POST['redirect_to']) && $_POST['redirect_to'] === 'tambah_setoran.php'
    ? '../peternak/tambah_setoran.php'
    : '../peternak/setoran_saya.php';

if (isset($_POST['simpan'])) {
    $id_peternak   = (int) $_POST['id_peternak'];
    $kategori_id   = (int) $_POST['kategori_id'];
    $tanggal_setor = mysqli_real_escape_string($conn, $_POST['tanggal_setor']);
    $jumlah_ekor   = (int) $_POST['jumlah_ekor'];
    $total_berat   = !empty($_POST['total_berat']) ? (float) $_POST['total_berat'] : "NULL";
    $keterangan    = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $status       = 'pending';
    $bukti_kiloan = NULL;

    // Handle Upload File Bukti Kiloan
    if (isset($_FILES['bukti_kiloan']) && $_FILES['bukti_kiloan']['error'] === UPLOAD_ERR_OK) {
        $file_tmp  = $_FILES['bukti_kiloan']['tmp_name'];
        $file_name = $_FILES['bukti_kiloan']['name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $allowed_ext)) {
            $new_filename = 'bukti_' . uniqid() . '.' . $file_ext;
            $upload_path  = '../uploads/bukti_kiloan/' . $new_filename;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $bukti_kiloan = $new_filename;
            } else {
                $_SESSION['err'] = "Gagal mengunggah foto bukti.";
                header("Location: $redirect_page");
                exit();
            }
        } else {
            $_SESSION['err'] = "Format file tidak didukung. Harap unggah format JPG, JPEG, atau PNG.";
            header("Location: $redirect_page");
            exit();
        }
    } else {
        $_SESSION['err'] = "Foto Bukti Kiloan wajib diunggah.";
        header("Location: $redirect_page");
        exit();
    }

    // Insert Setoran
    $q_insert = "INSERT INTO setoran_panen (id_peternak, kategori_id, tanggal_setor, jumlah_ekor, total_berat, status, keterangan, bukti_kiloan) 
                 VALUES ($id_peternak, $kategori_id, '$tanggal_setor', $jumlah_ekor, $total_berat, '$status', '$keterangan', '$bukti_kiloan')";

    if (mysqli_query($conn, $q_insert)) {
        $_SESSION['msg'] = "Setoran berhasil dikirim ke Asosiasi dan sedang menunggu verifikasi Administrator.";
    } else {
        $_SESSION['err'] = "Gagal menyimpan data: " . mysqli_error($conn);
    }

    header("Location: $redirect_page");
    exit();
} else {
    header("Location: ../peternak/dashboard.php");
    exit();
}
?>