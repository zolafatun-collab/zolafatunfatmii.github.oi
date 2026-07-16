<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - ASPMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="indeks.php">ASPMB</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="indeks.php">Beranda</a>
                <a class="nav-link" href="buatakun.php">Buat Akun</a>
                <a class="nav-link" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="jumbotron bg-white p-5 rounded shadow-sm">
            <h1 class="display-6">Sistem Penerimaan Siswa Baru</h1>
            <p class="lead">Selamat datang di portal pendaftaran siswa baru.</p>
            <hr class="my-4">
            <p>Silakan buat akun terlebih dahulu atau login untuk melanjutkan proses pendaftaran.</p>
            <a class="btn btn-primary btn-lg" href="buatakun.php">Buat Akun</a>
            <a class="btn btn-outline-primary btn-lg ms-2" href="login.php">Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>