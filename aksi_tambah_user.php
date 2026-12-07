<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'koneksi.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['tambah'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah pengguna sudah login
$sudah_login = isset($_SESSION['user_id']);

// Jika belum login, hanya boleh register sebagai siswa
if (!$sudah_login) {
    $role = 'siswa';
} else {
    // Hanya admin yang boleh menambahkan user
    if (($_SESSION['role'] ?? '') !== 'admin') {
        echo "<script>
            alert('Anda tidak memiliki akses!');
            window.location='index.php';
        </script>";
        exit;
    }

    $role = $_POST['role'] ?? '';
}

// Ambil data akun
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi akun
if ($username === '' || $password === '') {
    die("Username dan password wajib diisi.");
}

if (!in_array($role, ['admin', 'guru', 'siswa'], true)) {
    die("Role tidak valid.");
}

// Validasi profil
if ($role === 'siswa') {
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama_siswa'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';

    if ($nis === '' || $nama === '' || $kelas === '') {
        die("Data siswa belum lengkap.");
    }

    if (!in_array($jk, ['L', 'P'], true)) {
        die("Jenis kelamin tidak valid.");
    }

} elseif ($role === 'guru') {
    $nip = trim($_POST['nip'] ?? '');
    $nama = trim($_POST['nama_guru'] ?? '');
    $jk = $_POST['jk_guru'] ?? '';

    if ($nip === '' || $nama === '') {
        die("Data guru belum lengkap.");
    }

    if (!in_array($jk, ['L', 'P'], true)) {
        die("Jenis kelamin tidak valid.");
    }
}

try {

    mysqli_begin_transaction($koneksi);

    // Password dienkripsi
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan akun ke tabel users
    $stmt = mysqli_prepare($koneksi, "
        INSERT INTO users (username, password, role, created_at)
        VALUES (?, ?, ?, NOW())
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $username,
        $password_hash,
        $role
    );

    mysqli_stmt_execute($stmt);

    $user_id = mysqli_insert_id($koneksi);

    // Simpan profil siswa
    if ($role === 'siswa') {

        $stmt = mysqli_prepare($koneksi, "
            INSERT INTO siswa
            (nis, nama, kelas, jenis_kelamin, user_id)
            VALUES (?, ?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $nis,
            $nama,
            $kelas,
            $jk,
            $user_id
        );

        mysqli_stmt_execute($stmt);
    }

    // Simpan profil guru
    elseif ($role === 'guru') {

        $stmt = mysqli_prepare($koneksi, "
            INSERT INTO guru
            (nip, nama, jenis_kelamin, user_id)
            VALUES (?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $nip,
            $nama,
            $jk,
            $user_id
        );

        mysqli_stmt_execute($stmt);
    }

    mysqli_commit($koneksi);

    // Jika register dari halaman login
    if (!$sudah_login) {
        echo "<script>
            alert('Registrasi berhasil! Silakan login.');
            window.location='login.php';
        </script>";
        exit;
    }

    // Jika ditambahkan oleh admin
    if ($role === 'siswa') {
        $tujuan = 'daftar_siswa.php';
    } elseif ($role === 'guru') {
        $tujuan = 'daftar_guru.php';
    } else {
        $tujuan = 'daftar_user.php';
    }

    echo "<script>
        alert('Data berhasil ditambahkan!');
        window.location='$tujuan';
    </script>";
    exit;

} catch (Throwable $e) {

    mysqli_rollback($koneksi);

    die("Data gagal ditambahkan. Pastikan username, NIS, atau NIP belum digunakan.<br>
         Detail: " . htmlspecialchars($e->getMessage()));
}
?>
