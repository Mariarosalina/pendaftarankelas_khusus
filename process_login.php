<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['namalengkap'] = $user['namalengkap'];
        echo "<script>window.location='dashboard.php';</script>";
    } else {
        echo "<p>Password salah!</p>";
    }
} else {
    echo "<p>Username tidak ditemukan!</p>";
}
?>
