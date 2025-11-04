<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pendaftaran_kelas"; // pastikan sesuai dengan nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
