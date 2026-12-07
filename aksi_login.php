<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'koneksi.php';

// Pastikan form dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

// Ambil data form
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("Location: login.php?error=gagal");
    exit;
}

// Ambil data user beserta profil guru dan siswa
$sql = "SELECT
            users.id,
            users.username,
            users.password,
            users.role,
            COALESCE(siswa.nama, guru.nama) AS nama,
            siswa.kelas
        FROM users
        LEFT JOIN siswa
            ON users.id = siswa.user_id
        LEFT JOIN guru
            ON users.id = guru.user_id
        WHERE users.username = ?
        LIMIT 1";

$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Periksa akun
if ($user) {

    $password_valid = password_verify(
        $password,
        $user['password']
    );

    // Periksa password lama yang belum di-hash
    if (!$password_valid &&
        !password_get_info($user['password'])['algo']) {

        $password_valid = hash_equals(
            $user['password'],
            $password
        );

        // Jika password lama benar, ubah menjadi hash
        if ($password_valid) {
            $hash_baru = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $update = mysqli_prepare($koneksi,
                "UPDATE users SET password = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "si",
                $hash_baru,
                $user['id']
            );

            mysqli_stmt_execute($update);
        }
    }

    // Validasi password dan role
    if (
        $password_valid &&
        in_array($user['role'], ['admin', 'guru', 'siswa'], true)
    ) {

        // Regenerasi session
        session_regenerate_id(true);

        // Simpan data session
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'] ?: $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['kelas'] = $user['kelas'] ?? '';
        $_SESSION['login'] = true;

        // Arahkan ke halaman utama
        header("Location: index.php");
        exit;
    }
}

// Jika login gagal
header("Location: login.php?error=gagal");
exit;
?>
