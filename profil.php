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

$stmt = mysqli_prepare($koneksi, 
    "SELECT username, role FROM users WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    die("Akun tidak ditemukan.");
}

$username = $user['username'];
$nama = $_SESSION['nama'] ?? 'Admin';
$identitas = '';
$kelas = '';
$jenis_kelamin = '';

if ($role === 'guru') {
    $stmt = mysqli_prepare($koneksi,
        "SELECT nip, nama, jenis_kelamin FROM guru WHERE user_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($data) {
        $nama = $data['nama'];
        $identitas = $data['nip'];
        $jenis_kelamin = $data['jenis_kelamin'];
    }

} elseif ($role === 'siswa') {
    $stmt = mysqli_prepare($koneksi,
        "SELECT nis, nama, kelas, jenis_kelamin FROM siswa WHERE user_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($data) {
        $nama = $data['nama'];
        $identitas = $data['nis'];
        $kelas = $data['kelas'];
        $jenis_kelamin = $data['jenis_kelamin'];
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$inisial = strtoupper(substr($nama, 0, 1));

include 'navbar.php';
?>

<style>
.profile-page {
    max-width: 850px;
    margin: 40px auto;
}

.profile-title {
    font-size: 38px;
    font-weight: 400;
    margin-bottom: 5px;
}

.profile-subtitle {
    color: grey;
    font-size: 20px;
    margin-bottom: 35px;
}

.profile-card {
    background: white;
    border: 1px solid white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
}

.profile-top {
    text-align: center;
    padding: 45px 20px;
}

.profile-avatar {
    width: 130px;
    height: 130px;
    background: blue;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 55px;
    font-weight: 300;
    margin: 0 auto 25px;
}

.profile-name {
    font-size: 32px;
    font-weight: 400;
    margin-bottom: 12px;
}

.profile-role {
    font-size: 15px;
    padding: 8px 16px;
    border-radius: 9px;
}

.profile-section {
    padding: 28px 30px;
    border-top: 1px solid grey;
}

.profile-section h4 {
    font-size: 27px;
    font-weight: 400;
    margin-bottom: 45px;
}

.profile-label {
    color: grey;
    font-size: 19px;
    margin-bottom: 5px;
}

.profile-value {
    font-size: 20px;
    margin-bottom: 30px;
}

.profile-footer {
    padding: 25px 30px;
    border-top: 1px solid white;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.profile-footer .btn {
    padding: 12px 22px;
    font-size: 17px;
    border-radius: 9px;
}

@media (max-width: 576px) {
    .profile-page {
        margin: 30px 12px;
    }

    .profile-title {
        font-size: 30px;
    }

    .profile-subtitle {
        font-size: 17px;
    }

    .profile-top {
        padding: 35px 15px;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        font-size: 45px;
    }

    .profile-name {
        font-size: 27px;
    }

    .profile-section {
        padding: 25px 22px;
    }

    .profile-section h4 {
        font-size: 24px;
        margin-bottom: 35px;
    }

    .profile-footer {
        padding: 20px;
    }

    .profile-footer .btn {
        font-size: 15px;
        padding: 10px 15px;
    }
}
</style>

<div class="container">
    <div class="profile-page">

        <h2 class="profile-title">Profile</h2>

        <p class="profile-subtitle">
            Informasi akun yang sedang login
        </p>

        <div class="profile-card">

            <!-- BAGIAN FOTO DAN NAMA -->
            <div class="profile-top">

                <div class="profile-avatar">
                    <?= e($inisial); ?>
                </div>

                <h3 class="profile-name">
                    <?= e($nama); ?>
                </h3>

                <span class="badge bg-primary profile-role">
                    <?= e(strtoupper($role)); ?>
                </span>

            </div>

            <!-- INFORMASI AKUN -->
            <div class="profile-section">

                <h4>Informasi Akun</h4>

                <div class="profile-label">
                    Username
                </div>

                <div class="profile-value">
                    <?= e($username); ?>
                </div>

                <div class="profile-label">
                    Role
                </div>

                <div class="profile-value mb-0">
                    <span class="badge bg-danger">
                        <?= e(ucfirst($role)); ?>
                    </span>
                </div>

            </div>

            <!-- DATA SESUAI ROLE -->
            <div class="profile-section">

                <h4>
                    Data <?= e(ucfirst($role)); ?>
                </h4>

                <div class="profile-label">
                    Nama
                </div>

                <div class="profile-value">
                    <?= e($nama); ?>
                </div>

                <?php if ($role === 'guru') { ?>

                    <div class="profile-label">NIP</div>
                    <div class="profile-value">
                        <?= e($identitas); ?>
                    </div>

                    <div class="profile-label">Jenis Kelamin</div>
                    <div class="profile-value mb-0">
                        <?= $jenis_kelamin === 'L' ? 'Laki-laki' : ($jenis_kelamin === 'P' ? 'Perempuan' : '-'); ?>
                    </div>

                <?php } elseif ($role === 'siswa') { ?>

                    <div class="profile-label">NIS</div>
                    <div class="profile-value">
                        <?= e($identitas); ?>
                    </div>

                    <div class="profile-label">Kelas</div>
                    <div class="profile-value">
                        <?= e($kelas); ?>
                    </div>

                    <div class="profile-label">Jenis Kelamin</div>
                    <div class="profile-value mb-0">
                        <?= $jenis_kelamin === 'L' ? 'Laki-laki' : ($jenis_kelamin === 'P' ? 'Perempuan' : '-'); ?>
                    </div>

                <?php } ?>

            </div>

            <!-- TOMBOL -->
            <div class="profile-footer">

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

                <a href="pengaturan.php" class="btn btn-primary">
                    Edit Profile
                </a>

            </div>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
