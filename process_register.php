<?php
include 'db.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$namalengkap = $_POST['namalengkap'];

$query = "INSERT INTO users (username, password, namalengkap) VALUES ('$username', '$password', '$namalengkap')";

if (mysqli_query($conn, $query)) {
    echo "<p>Pendaftaran berhasil! Silakan login.</p>";
    echo "<button hx-get='login.php' hx-target='#form' class='btn'>Login Sekarang</button>";
} else {
    echo "<p>Gagal mendaftar: " . mysqli_error($conn) . "</p>";
}
?>
