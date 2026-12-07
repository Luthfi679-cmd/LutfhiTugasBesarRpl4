<?php
session_start();

// Jika belum login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil role user
$role = $_SESSION['role'] ?? '';

// Arahkan sesuai role
switch ($role) {

    case 'admin':
        header("Location: daftar_user.php");
        exit;

    case 'guru':
        header("Location: daftar_guru2.php");
        exit;

    case 'siswa':
        header("Location: daftar_siswa2.php");
        exit;

    default:
        session_destroy();
        header("Location: login.php");
        exit;
}
