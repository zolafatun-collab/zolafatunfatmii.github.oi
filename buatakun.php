<?php
session_start();
require "fungsi.php";

if (isset($_POST['buatakun'])) {
    $hasil = buatAkun($_POST);

    if ($hasil === 1) {
        echo "<script>
                alert('Berhasil! Akun berhasil dibuat.');
                window.location.href = 'login.php';
              </script>";
    } else if ($hasil === -1) {
        echo "<script>
                alert('Gagal! Username sudah terdaftar.');
              </script>";
    } else {
        echo "<script>
                alert('Pembuatan akun gagal. Lengkapi semua data.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - ASPMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="indeks.php">ASPMB</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="indeks.php">Beranda</a>
                <a class="nav-link active" href="buatakun.php">Buat Akun</a>
                <a class="nav-link" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="mb-4">Formulir Pembuatan Akun</h2>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kata Sandi</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Peran</label>
                                <select class="form-select" name="peran">
                                    <option value="pelamar">Pelamar</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <button type="submit" name="buatakun" class="btn btn-primary">Buat Akun</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>