<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Ambil data registrasi dari user yang sedang login
$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM registrations WHERE user_id = '$user_id'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Selamat datang, <?php echo $_SESSION['namalengkap']; ?>!</h2>
        <a href="logout.php" class="btn">Logout</a>

        <h3>Form Pendaftaran Mata Kuliah</h3>
        <form action="save_registration.php" method="POST" class="form">
            <label>NIM:</label>
            <input type="text" name="nim" required>

            <label>Nama Mata Kuliah:</label>
            <input type="text" name="nama_mk" required>

            <button type="submit" class="btn">Simpan</button>
        </form>

        <h3>Daftar Mata Kuliah yang Telah Didaftarkan</h3>
        <table border="1" cellpadding="8" cellspacing="0" style="margin:auto;">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mata Kuliah</th>
                <th>Tanggal Daftar</th>
            </tr>
            <?php
            if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$no}</td>
                            <td>{$row['nim']}</td>
                            <td>{$row['nama_mk']}</td>
                            <td>{$row['registered_at']}</td>
                        </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='4'>Belum ada data pendaftaran.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
