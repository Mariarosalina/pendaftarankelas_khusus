<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $tanggal = $_POST['tanggal'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO registrations (user_id, nama, kelas, tanggal) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $nama, $kelas, $tanggal]);
    echo "<p class='success'>Pendaftaran berhasil disimpan!</p>";
    exit;
}
?>

<form hx-post="form_pendaftaran.php" hx-target="#content" hx-swap="outerHTML">
    <h3>Form Pendaftaran Kelas</h3>
    <label>Nama Lengkap:</label>
    <input type="text" name="nama" required>

    <label>Pilih Kelas:</label>
    <select name="kelas" required>
        <option value="Bahasa Inggris">Bahasa Inggris</option>
        <option value="Desain Grafis">Desain Grafis</option>
        <option value="Pemrograman Web">Pemrograman Web</option>
    </select>

    <label>Tanggal:</label>
    <input type="date" name="tanggal" required>

    <button type="submit" class="btn">Daftar</button>
</form>
