<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$nim = $_POST['nim'];
$nama_mk = $_POST['nama_mk'];

$query = "INSERT INTO registrations (user_id, nim, nama_mk) VALUES ('$user_id', '$nim', '$nama_mk')";

if (mysqli_query($conn, $query)) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>
