<?php
// Pastikan koneksi ke database dimuat sekali
require_once "koneksi.php";

// 1. Fungsi untuk membuat akun pendaftar baru
function buatAkun($data){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? '')));
    $password = mysqli_real_escape_string($koneksi, $data['password'] ?? '');
    $email = strtolower(trim(mysqli_real_escape_string($koneksi, $data['email'] ?? '')));
    $peran = strtolower(trim(mysqli_real_escape_string($koneksi, $data['peran'] ?? 'pelamar')));

    if ($username === '' || $password === '' || $email === '') {
        return 0;
    }

    $queryCekUser = "SELECT username FROM tbl_user WHERE username = '$username'";
    $cekUser = mysqli_query($koneksi, $queryCekUser);

    if (mysqli_num_rows($cekUser) != 0) {
        return -1;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $queryBuatAkun = "INSERT INTO tbl_user (username, password, email, peran)
                      VALUES ('$username', '$passwordHash', '$email', '$peran')";

    mysqli_query($koneksi, $queryBuatAkun);

    return mysqli_affected_rows($koneksi) > 0 ? 1 : 0;
}

// 2. Fungsi untuk mengecek status pendaftaran user
function cekRegistrasi($username){
    global $koneksi;
    
    $queryCekRegistrasi = "SELECT username FROM tbl_registrasi WHERE username = '$username'";
    $hasilCekRegistrasi = mysqli_query($koneksi, $queryCekRegistrasi);

    if (mysqli_num_rows($hasilCekRegistrasi) != 0) {
        return 1;
    } else {
        return 0;
    }
}

// 3. Fungsi untuk autentikasi login
function loginUser($data){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? '')));
    $password = $data['password'] ?? '';

    if ($username === '' || $password === '') {
        return null;
    }

    $query = "SELECT * FROM tbl_user WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }

    return null;
}

// 4. Fungsi untuk menyimpan data formulir registrasi dan orang tua
function tambahRegistrasi($data) {
    global $koneksi;

    $username = $_SESSION['username'] ?? ''; 

    $namaDepan = mysqli_real_escape_string($koneksi, $data['namaDepan'] ?? '');
    $namBelakang = mysqli_real_escape_string($koneksi, $data['namaBelakang'] ?? ''); 
    $tempatLahir = mysqli_real_escape_string($koneksi, $data['tempatLahir'] ?? '');
    $tglLahir = mysqli_real_escape_string($koneksi, $data['tglLahir'] ?? '');
    $nisn = mysqli_real_escape_string($koneksi, $data['nisn'] ?? '');
    $agama = mysqli_real_escape_string($koneksi, $data['agama'] ?? '');

    $jenisKelaminInput = $data['jenisKelamin'] ?? '';
    $jenisKelamin = ($jenisKelaminInput === 'Laki-laki') ? 'L' : (($jenisKelaminInput === 'Perempuan') ? 'P' : '');

    $alamat = mysqli_real_escape_string($koneksi, $data['alamat'] ?? '');
    $sekolahAsal = mysqli_real_escape_string($koneksi, $data['sekolahAsal'] ?? '');
    $telpon = mysqli_real_escape_string($koneksi, $data['telpon'] ?? '');

    $namaAyah = mysqli_real_escape_string($koneksi, $data['namaAyah'] ?? '');
    $pekerjaanAyah = mysqli_real_escape_string($koneksi, $data['pekerjaanAyah'] ?? '');
    $penghasilanAyah = mysqli_real_escape_string($koneksi, $data['penghasilanAyah'] ?? '');
    $namaIbu = mysqli_real_escape_string($koneksi, $data['namaIbu'] ?? '');
    $pekerjaanIbu = mysqli_real_escape_string($koneksi, $data['pekerjaanIbu'] ?? '');
    $penghasilanIbu = mysqli_real_escape_string($koneksi, $data['penghasilanIbu'] ?? '');
    $telponWali = mysqli_real_escape_string($koneksi, $data['telponWali'] ?? '');

    $queryRegistrasi = "INSERT INTO tbl_registrasi (username, namaDepan, namBelakang, tempatLahir, tglLahir, nisn, agama, jenisKelamin, alamat, sekolahAsal, telpon) 
                        VALUES ('$username', '$namaDepan', '$namBelakang', '$tempatLahir', '$tglLahir', '$nisn', '$agama', '$jenisKelamin', '$alamat', '$sekolahAsal', '$telpon')";
    
    $simpanRegistrasi = mysqli_query($koneksi, $queryRegistrasi);

    if ($simpanRegistrasi) {
        $queryWali = "INSERT INTO tbl_wali (username, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu, telponWali) 
                      VALUES ('$username', '$namaAyah', '$pekerjaanAyah', '$penghasilanAyah', '$namaIbu', '$pekerjaanIbu', '$penghasilanIbu', '$telponWali')";
        mysqli_query($koneksi, $queryWali);
    }
    
    return mysqli_affected_rows($koneksi);
}

// 5. Fungsi untuk menampilkan data pendaftar yang sudah disimpan
function tampilPendaftar($username) {
    global $koneksi;
    
    $query = "SELECT r.*, r.namBelakang AS namaBelakang, r.tglLahir AS tgl_lahir, w.namaAyah, w.pekerjaanAyah, w.penghasilanAyah, w.namaIbu, w.pekerjaanIbu, w.penghasilanIbu, w.telponWali 
              FROM tbl_registrasi r 
              LEFT JOIN tbl_wali w ON r.username = w.username 
              WHERE r.username = '$username'";
              
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    
    return $rows;
}

// 6. Fungsi Edit
function editRegistrasi($data) {
    global $koneksi;

    $username = mysqli_real_escape_string($koneksi, $data['username'] ?? '');
    
    $namaDepan = mysqli_real_escape_string($koneksi, $data['namaDepan'] ?? '');
    $namBelakang = mysqli_real_escape_string($koneksi, $data['namaBelakang'] ?? '');
    $tempatLahir = mysqli_real_escape_string($koneksi, $data['tempatLahir'] ?? '');
    $tglLahir = mysqli_real_escape_string($koneksi, $data['tgl_lahir'] ?? '');
    $namaAyah = mysqli_real_escape_string($koneksi, $data['namaAyah'] ?? '');
    $telponWali = mysqli_real_escape_string($koneksi, $data['telponWali'] ?? '');

    $queryRegistrasi = "UPDATE tbl_registrasi SET 
                        namaDepan = '$namaDepan', 
                        namBelakang = '$namBelakang', 
                        tempatLahir = '$tempatLahir', 
                        tglLahir = '$tglLahir' 
                        WHERE username = '$username'";
    
    $updateRegistrasi = mysqli_query($koneksi, $queryRegistrasi);

    $queryWali = "UPDATE tbl_wali SET 
                  namaAyah = '$namaAyah', 
                  telponWali = '$telponWali' 
                  WHERE username = '$username'";
                  
    $updateWali = mysqli_query($koneksi, $queryWali);

    return ($updateRegistrasi || $updateWali);
}
?>