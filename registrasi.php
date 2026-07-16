<?php 
// 1. Set session & load fungsi
session_start();
require "../fungsi.php";

// =========================================================================
// 2. PROTEKSI HALAMAN (DINONAKTIFKAN SEMENTARA UNTUK TESTING)
// =========================================================================
/*
if(!isset($_SESSION['login'])){
    header("location: ../login.php");
    exit;
} else if($_SESSION['login'] && $_SESSION['peran'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../panitia/index.php';
        </script>";
    exit;
}
*/

// Menggunakan username dari session jika ada, jika tidak ada gunakan username testing
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'pelamar_test';

// 3. Proses ketika tombol registrasi ditekan
if(isset($_POST['tbl_registrasi'])){
    if(registrasi($_POST) == 1){
        echo "<script>
            alert('Anda Berhasil Mendaftar');
            document.location.href = 'registrasi.php';
            </script>";
        exit;
    } else {
        echo "<script>
            alert('Error!!! Anda Gagal Mendaftar');
            </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa Baru</title>
    <style>
        /* --- CSS MODERN & COLORFUL --- */
        :root {
            --primary-color: #3b82f6;
            --primary-hover: #2563eb;
            --secondary-color: #10b981;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-color: #1f2937;
            --border-color: #e5e7eb;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Card Wrapper */
        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 30px;
        }

        /* Header & Welcome Text */
        h1 {
            color: var(--primary-color);
            margin-top: 0;
            font-size: 28px;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
        }

        .welcome-box {
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 16px;
        }

        /* Navigation Menu */
        .nav-menu {
            list-style: none;
            padding: 0;
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .nav-menu li a {
            text-decoration: none;
            color: #4b5563;
            background-color: #e5e7eb;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .nav-menu li a:hover, .nav-menu li a.active {
            background-color: var(--primary-color);
            color: white;
        }

        /* Form Styling */
        fieldset {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            background-color: #fafafa;
        }

        legend {
            font-weight: bold;
            color: var(--primary-color);
            padding: 0 10px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .radio-group {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-top: 5px;
        }

        .radio-group label {
            display: inline;
            margin-bottom: 0;
            font-weight: normal;
        }

        /* Buttons */
        .btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
            width: 100%;
        }

        .btn:hover {
            background-color: var(--primary-hover);
        }

        /* Alert and Info Box */
        .info-registered {
            background-color: #ecfdf5;
            border-left: 5px solid var(--secondary-color);
            color: #065f46;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        /* Output Data View */
        .data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            margin-bottom: 25px;
        }

        .data-item {
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 8px;
        }

        .data-label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
        }

        .data-value {
            font-size: 15px;
            font-weight: 500;
            color: var(--text-color);
        }

        .section-title {
            color: var(--primary-color);
            font-size: 18px;
            margin: 20px 0 10px 0;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 5px;
        }

        .edit-link {
            display: inline-block;
            background-color: #f59e0b;
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .edit-link:hover {
            background-color: #d97706;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Formulir Pendaftaran Siswa Baru</h1>

            <div class="welcome-box">
                Selamat Datang, <strong><?= htmlspecialchars($username); ?></strong>! Silakan lengkapi atau pantau status pendaftaran Anda di bawah ini.
            </div>

            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="#" class="active">Registrasi</a></li>
                    <li><a href="dokumen.php">Dokumen</a></li>
                    <li><a href="kelulusan.php">Kelulusan</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin-bottom: 25px;">
            
            <?php 
            // Cek apakah user belum melakukan registrasi
            if(cekRegistrasi($username) == 0) { 
            ?>
                <p style="font-weight: 500; color: #4b5563;">Silahkan isi biodata lengkap Anda:</p>
                <form action="" method="POST">
                    <input type="hidden" name="username" value="<?= htmlspecialchars($username); ?>">

                    <fieldset>
                        <legend>Biodata Calon Siswa</legend>

                        <div class="form-group">
                            <label for="namaDepan">Nama Depan</label>
                            <input type="text" name="namaDepan" id="namaDepan" placeholder="Masukkan nama depan" required>
                        </div>

                        <div class="form-group">
                            <label for="namaBelakang">Nama Belakang</label>
                            <input type="text" name="namaBelakang" id="namaBelakang" placeholder="Masukkan nama belakang" required>
                        </div>

                        <div class="form-group">
                            <label for="tempatLahir">Tempat Lahir</label>
                            <input type="text" name="tempatLahir" id="tempatLahir" placeholder="Kota lahir" required>
                        </div>

                        <div class="form-group">
                            <label for="tglLahir">Tanggal Lahir</label>
                            <input type="date" name="tglLahir" id="tglLahir" required>
                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <div class="radio-group">
                                <input type="radio" name="jenisKelamin" id="Laki-laki" value="Laki-laki" required>
                                <label for="Laki-laki">Laki-laki</label>
                                <input type="radio" name="jenisKelamin" id="Perempuan" value="Perempuan" required>
                                <label for="Perempuan">Perempuan</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nisn">NISN</label>
                            <input type="text" name="nisn" id="nisn" maxlength="10" placeholder="10 digit nomor NISN" required>
                        </div>

                        <div class="form-group">
                            <label for="agama">Agama</label>
                            <select name="agama" id="agama" required>
                                <option value="">Pilih salah Satu</option>
                                <option value="Islam">Islam</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Protestan">Protestan</option>
                                <option value="Katholik">Katholik</option>
                                <option value="Budha">Budha</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="asalSekolah">Asal Sekolah</label>
                            <input type="text" name="sekolahAsal" id="asalSekolah" placeholder="Nama SMP/MTs asal" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat Tinggal</label>
                            <textarea name="alamat" id="alamat" rows="3" placeholder="Alamat lengkap rumah Anda" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="telpon">No. Telepon / WA</label>
                            <input type="text" name="telpon" id="telpon" placeholder="Contoh: 08123456789" required>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Data Orang Tua / Wali</legend>

                        <div class="form-group">
                            <label for="namaAyah">Nama Lengkap Ayah</label>
                            <input type="text" name="namaAyah" id="namaAyah" placeholder="Nama ayah kandung" required>
                        </div>

                        <div class="form-group">
                            <label for="pekerjaanAyah">Pekerjaan Ayah</label>
                            <input type="text" name="pekerjaanAyah" id="pekerjaanAyah" placeholder="Pekerjaan saat ini" required>
                        </div>

                        <div class="form-group">
                            <label for="penghasilanAyah">Penghasilan Ayah (Rp)</label>
                            <input type="number" name="penghasilanAyah" id="penghasilanAyah" placeholder="Isi angka saja (contoh: 3000000)" required>
                        </div>

                        <div class="form-group">
                            <label for="namaIbu">Nama Lengkap Ibu</label>
                            <input type="text" name="namaIbu" id="namaIbu" placeholder="Nama ibu kandung" required>
                        </div>

                        <div class="form-group">
                            <label for="pekerjaanIbu">Pekerjaan Ibu</label>
                            <input type="text" name="pekerjaanIbu" id="pekerjaanIbu" placeholder="Pekerjaan saat ini" required>
                        </div>

                        <div class="form-group">
                            <label for="penghasilanIbu">Penghasilan Ibu (Rp)</label>
                            <input type="number" name="penghasilanIbu" id="penghasilanIbu" placeholder="Isi angka saja (contoh: 2000000)" required>
                        </div>
                    </fieldset>

                    <button type="submit" name="tbl_registrasi" class="btn">Kirim Pendaftaran</button>
                </form>
                
            <?php 
            } else { 
                // TAMPILKAN DATA JIKA SUDAH DAFTAR
                ?>
                <div class="info-registered">
                    ✓ Anda telah mengisi formulir pendaftaran. Di bawah ini adalah data yang Anda kirimkan ke sistem.
                </div>

                <?php
                $dataPendaftar = tampilPendaftar($username);

                if(!empty($dataPendaftar)) {
                    foreach($dataPendaftar as $pendaftar) {
                    ?>
                        <div class="section-title">Biodata Calon Siswa</div>
                        <div class="data-grid">
                            <div class="data-item">
                                <div class="data-label">Nama Lengkap</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['namaDepan'] ?? ''); ?> <?= htmlspecialchars($pendaftar['namaBelakang'] ?? $pendaftar['namBelaknag'] ?? ''); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">NISN</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['nisn'] ?? '-'); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Tempat, Tanggal Lahir</div>
                                <div class="data-value">
                                    <?= htmlspecialchars($pendaftar['tempatLahir'] ?? ''); ?>, 
                                    <?= isset($pendaftar['tglLahir']) ? date('d F Y', strtotime($pendaftar['tglLahir'])) : ''; ?>
                                </div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Jenis Kelamin</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['jenisKelamin'] ?? ''); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Agama</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['agama'] ?? '-'); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Asal Sekolah</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['sekolahAsal'] ?? ''); ?></div>
                            </div>
                            <div class="data-item" style="grid-column: span 2;">
                                <div class="data-label">Alamat Tinggal</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['alamat'] ?? ''); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Nomor Telpon / WA</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['telpon'] ?? ''); ?></div>
                            </div>
                        </div>
                        
                        <div class="section-title">Data Orang Tua / Wali</div>
                        <div class="data-grid">
                            <div class="data-item">
                                <div class="data-label">Nama Ayah</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['namaAyah'] ?? ''); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Pekerjaan Ayah</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['pekerjaanAyah'] ?? ''); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Penghasilan Ayah</div>
                                <div class="data-value">
                                    <?php 
                                    if (isset($pendaftar['penghasilanAyah']) && is_numeric($pendaftar['penghasilanAyah'])) {
                                        echo "Rp. " . number_format($pendaftar['penghasilanAyah'], 0, ',', '.');
                                    } else {
                                        echo htmlspecialchars($pendaftar['penghasilanAyah'] ?? '-');
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Nama Ibu</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['namaIbu'] ?? ''); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Pekerjaan Ibu</div>
                                <div class="data-value"><?= htmlspecialchars($pendaftar['pekerjaanIbu'] ?? ''); ?></div>
                            </div>
                            <div class="data-item">
                                <div class="data-label">Penghasilan Ibu</div>
                                <div class="data-value">
                                    <?php 
                                    if (isset($pendaftar['penghasilanIbu']) && is_numeric($pendaftar['penghasilanIbu'])) {
                                        echo "Rp. " . number_format($pendaftar['penghasilanIbu'], 0, ',', '.');
                                    } else {
                                        echo htmlspecialchars($pendaftar['penghasilanIbu'] ?? '-');
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 30px;">
                            <span style="font-size: 14px; color: #4b5563;">Apakah ada data yang keliru?</span> 
                            <a href="editregistrasi.php" class="edit-link">edit</a>
                        </div>
                    <?php 
                    }
                } else {
                    echo "<p style='color:red;'>Data pendaftaran tidak ditemukan di database.</p>";
                }
            } 
            ?>
        </div>
    </div>
</body>
</html>