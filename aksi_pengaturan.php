<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Pastikan form mengirim data POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Form tidak mengirim data POST.");
}

$user_id = (int) $_SESSION['user_id'];
$role = $_SESSION['role'] ?? '';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '') {
    die("Username tidak boleh kosong.");
}

try {
    mysqli_begin_transaction($koneksi);

    // Pastikan akun tersedia
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id FROM users WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $cek_user = mysqli_fetch_assoc(
        mysqli_stmt_get_result($stmt)
    );

    mysqli_stmt_close($stmt);

    if (!$cek_user) {
        throw new Exception("Akun tidak ditemukan.");
    }

    // UPDATE DATA AKUN
    if ($password !== '') {
        $password_hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE users
             SET username = ?, password = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssi",
            $username,
            $password_hash,
            $user_id
        );
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE users
             SET username = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $username,
            $user_id
        );
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // UPDATE DATA GURU
    if ($role === 'guru') {
        $nip = trim($_POST['nip'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $jk = $_POST['jenis_kelamin'] ?? '';

        if (
            $nip === '' ||
            $nama === '' ||
            !in_array($jk, ['L', 'P'], true)
        ) {
            throw new Exception("Data guru tidak lengkap.");
        }

        // Cek profil guru
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id FROM guru WHERE user_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $cek_profil = mysqli_fetch_assoc(
            mysqli_stmt_get_result($stmt)
        );

        mysqli_stmt_close($stmt);

        if (!$cek_profil) {
            throw new Exception("Profil guru tidak ditemukan.");
        }

        // Simpan perubahan guru
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE guru
             SET nip = ?,
                 nama = ?,
                 jenis_kelamin = ?
             WHERE user_id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $nip,
            $nama,
            $jk,
            $user_id
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $_SESSION['nama'] = $nama;
    }

    // UPDATE DATA SISWA
    elseif ($role === 'siswa') {
        $nis = trim($_POST['nis'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        $jk = $_POST['jenis_kelamin'] ?? '';

        if (
            $nis === '' ||
            $nama === '' ||
            $kelas === '' ||
            !in_array($jk, ['L', 'P'], true)
        ) {
            throw new Exception("Data siswa tidak lengkap.");
        }

        // Cek profil siswa
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id FROM siswa WHERE user_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $cek_profil = mysqli_fetch_assoc(
            mysqli_stmt_get_result($stmt)
        );

        mysqli_stmt_close($stmt);

        if (!$cek_profil) {
            throw new Exception("Profil siswa tidak ditemukan.");
        }

        // Simpan perubahan siswa
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE siswa
             SET nis = ?,
                 nama = ?,
                 kelas = ?,
                 jenis_kelamin = ?
             WHERE user_id = ?"
        );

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
        mysqli_stmt_close($stmt);

        $_SESSION['nama'] = $nama;
        $_SESSION['kelas'] = $kelas;
    }

    // UPDATE ADMIN
    elseif ($role !== 'admin') {
        throw new Exception("Role tidak valid.");
    }

    // Perbarui session
    $_SESSION['username'] = $username;

    // Simpan perubahan
    mysqli_commit($koneksi);

    echo "<script>
        alert('Data berhasil diperbarui!');
        window.location='pengaturan.php';
    </script>";
    exit;

} catch (Throwable $e) {
    mysqli_rollback($koneksi);

    $pesan_error = json_encode(
        $e->getMessage(),
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_QUOT |
        JSON_HEX_AMP
    );

    echo "<script>
        alert('Gagal memperbarui data: ' + $pesan_error);
        window.location='pengaturan.php';
    </script>";
    exit;
}
?>
