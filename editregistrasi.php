<?php 
// 1. Jalankan session
session_start();
require "../fungsi.php";

// 2. Proteksi Akses - Cek Status Login Umum
if (!isset($_SESSION['login'])) { 
    header("location: ../login.php"); 
    exit; 
} 

// 3. Proteksi Akses - Cek Peran/Role
// Mengizinkan pelamar masuk, dan menolak jika yang masuk adalah panitia.
if (isset($_SESSION['peran']) && strtolower($_SESSION['peran']) === 'panitia') {
    echo "<script>
        alert('Akun Panitia tidak diijinkan mengakses halaman pendaftaran pelamar.');
        document.location.href = '../panitia/index.php';
        </script>";
    exit;
}
// Jika session peran kosong, kita buatkan default pelamar agar tidak memicu error
if (!isset($_SESSION['peran'])) {
    $_SESSION['peran'] = 'pelamar';
}

// 4. Proses Simpan Perubahan Data
if (isset($_POST['editregistrasi'])) {
    if (editRegistrasi($_POST)) {
        echo "<script>
            alert('Data berhasil diperbarui');
            document.location.href='registrasi.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal diperbarui atau tidak ada perubahan field data');
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">PSB Online</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Beranda</a>
            <a class="nav-link active" href="registrasi.php">Registrasi</a>
            <a class="nav-link text-warning" href="../logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-user-edit"></i> Edit Data Pendaftaran</h4>
        </div>
        <div class="card-body">
            <?php 
            $username = $_SESSION['username'] ?? '';
            $dtPendaftar = tampilPendaftar($username);
            
            if (!empty($dtPendaftar)):
                foreach ($dtPendaftar as $pendaftar):
            ?>
            <form action="" method="POST" class="p-3">
                <input type="hidden" name="username" value="<?= htmlspecialchars($username); ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3 text-primary border-bottom pb-2">Biodata Calon Siswa</h5>
                        <div class="mb-3">
                            <label class="form-label">Nama Depan</label>
                            <input type="text" name="namaDepan" class="form-control" value="<?= htmlspecialchars($pendaftar['namaDepan'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Belakang</label>
                            <input type="text" name="namaBelakang" class="form-control" value="<?= htmlspecialchars($pendaftar['namaBelakang'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempatLahir" class="form-control" value="<?= htmlspecialchars($pendaftar['tempatLahir'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" value="<?= htmlspecialchars($pendaftar['tgl_lahir'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h5 class="mb-3 text-primary border-bottom pb-2">Data Orang Tua</h5>
                        <div class="mb-3">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="namaAyah" class="form-control" value="<?= htmlspecialchars($pendaftar['namaAyah'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telepon Orang Tua / Wali</label>
                            <input type="text" name="telponWali" class="form-control" value="<?= htmlspecialchars($pendaftar['telponWali'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 border-top pt-3">
                    <a href="registrasi.php" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" name="editregistrasi" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
            <?php 
                endforeach; 
            else:
                echo "<div class='alert alert-warning text-center'>Data pendaftaran untuk username <strong>".htmlspecialchars($username)."</strong> belum ditemukan atau belum diisi.</div>";
            endif;
            ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>