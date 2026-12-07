<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Register User (Siswa)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container">
    <div class="row align-items-start">
        <div class="col-2"></div>

        <div class="col-8">
            <br>

            <div class="card">

                <div class="card-header">
                    <h3 class="mb-0">Form Register User (Siswa)</h3>
                </div>

                <div class="card-body">

                    <form action="aksi_tambah_user.php" method="POST">

                        <h4>Data Profil User</h4>
                        <hr>

                        <div class="mb-3">
                            <label class="form-label">NIS:</label>
                            <input type="text" name="nis"
                                class="form-control"
                                placeholder="Contoh: 1234567890" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap:</label>
                            <input type="text" name="nama_siswa"
                                class="form-control"
                                placeholder="Contoh: Ujang Asep" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas:</label>
                            <input type="text" name="kelas"
                                class="form-control"
                                placeholder="Contoh: XI RPL 1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin:</label>
                            <br>

                            <input type="radio" name="jenis_kelamin"
                                value="L" required>
                            <label>Laki-laki</label>

                            &nbsp;&nbsp;

                            <input type="radio" name="jenis_kelamin"
                                value="P" required>
                            <label>Perempuan</label>
                        </div>

                        <hr>

                        <h4>Data Kredensial Akun</h4>
                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Username:</label>
                            <input type="text" name="username"
                                class="form-control"
                                placeholder="Contoh: ujang123" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password:</label>
                            <input type="password" name="password"
                                class="form-control"
                                placeholder="Masukkan password" required>
                        </div>

                        <input type="hidden" name="role" value="siswa">

                        <button type="submit" name="tambah"
                            class="btn btn-primary">
                            Simpan Data
                        </button>

                        <a href="login.php" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>
        </div>

        <div class="col-2"></div>
    </div>
</div>

</body>
</html>
