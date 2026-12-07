<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$role = $_SESSION['role'] ?? '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    die("Data akun tidak ditemukan.");
}

$profil = [];


if ($role === 'guru') {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM guru WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $profil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?? [];
} elseif ($role === 'siswa') {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM siswa WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $profil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?? [];
}

require_once 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">Pengaturan Akun</h5>
        </div>

        <div class="card-body">

            <form action="aksi_pengaturan.php" method="POST">

                <?php if ($role === 'admin') { ?>

                    <h5>Data Kredensial Akun</h5>
                    <hr>

                <?php } elseif ($role === 'guru') { ?>

                    <h5>Data Profil Guru</h5>
                    <hr>

                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control"
                            value="<?= htmlspecialchars($profil['nip'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($profil['nama'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label><br>

                        <div class="form-check form-check-inline">
                            <input type="radio" name="jenis_kelamin" value="L"
                                class="form-check-input"
                                <?= ($profil['jenis_kelamin'] ?? '') === 'L' ? 'checked' : '' ?>>
                            <label class="form-check-label">Laki-laki</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input type="radio" name="jenis_kelamin" value="P"
                                class="form-check-input"
                                <?= ($profil['jenis_kelamin'] ?? '') === 'P' ? 'checked' : '' ?>>
                            <label class="form-check-label">Perempuan</label>
                        </div>
                    </div>

                    <hr>
                    <h5>Data Kredensial Akun</h5>
                    <hr>

                <?php } elseif ($role === 'siswa') { ?>

                    <h5>Data Profil Siswa</h5>
                    <hr>

                    <div class="mb-3">
                        <label class="form-label">NIS</label>
                        <input type="text" name="nis" class="form-control"
                            value="<?= htmlspecialchars($profil['nis'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($profil['nama'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas" class="form-control"
                            value="<?= htmlspecialchars($profil['kelas'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label><br>

                        <div class="form-check form-check-inline">
                            <input type="radio" name="jenis_kelamin" value="L"
                                class="form-check-input"
                                <?= ($profil['jenis_kelamin'] ?? '') === 'L' ? 'checked' : '' ?>>
                            <label class="form-check-label">Laki-laki</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input type="radio" name="jenis_kelamin" value="P"
                                class="form-check-input"
                                <?= ($profil['jenis_kelamin'] ?? '') === 'P' ? 'checked' : '' ?>>
                            <label class="form-check-label">Perempuan</label>
                        </div>
                    </div>

                    <hr>
                    <h5>Data Kredensial Akun</h5>
                    <hr>

                <?php } else {
                    die("Role tidak valid.");
                } ?>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                        value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Password baru | jika tidak diubah, kosongkan">
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>