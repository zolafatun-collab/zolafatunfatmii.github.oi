<?php
session_start();
require "koneksi.php";
require "fungsi.php";

if (isset($_SESSION['login'])) {
    $target = (strtolower($_SESSION['role'] ?? '') === 'pelamar') ? 'pelamar/indeks.php' : 'peran/indeks.php';
    header("Location: $target");
    exit;
}

$error = false;

if (isset($_POST['login'])) {
    $user = loginUser($_POST);

    if ($user) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = strtolower($user['peran']);

        $target = (strtolower($user['peran']) === 'pelamar') ? 'pelamar/indeks.php' : 'peran/indeks.php';
        header("Location: $target");
        exit;
    }

    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ASPMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="indeks.php">ASPMB</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="indeks.php">Beranda</a>
                <a class="nav-link" href="buatakun.php">Buat Akun</a>
                <a class="nav-link active" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="mb-3">Halaman Login</h2>
                        <p class="text-muted">Silakan masukkan username dan password.</p>

                        <?php if ($error): ?>
                            <div class="alert alert-danger">Username atau password salah.</div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kata Sandi</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
