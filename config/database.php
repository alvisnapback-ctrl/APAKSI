<?php
// Koneksi ke Database db_peternakan_singaparna
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_peternakan_singaparna";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
