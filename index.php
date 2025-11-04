<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Kelas Khusus</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
</head>
<body>
    <div class="container">
        <h2>Pendaftaran Kelas Khusus</h2>
        <div class="card">
            <button hx-get="login.php" hx-target="#form" class="btn">Login</button>
            <button hx-get="register.php" hx-target="#form" class="btn">Registrasi</button>
        </div>

        <div id="form" class="form-container"></div>
    </div>
</body>
</html>
