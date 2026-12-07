<?php
session_start();

require_once 'koneksi.php';

// Cek login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Pastikan hanya siswa yang bisa mengakses
if (($_SESSION['role'] ?? '') !== 'siswa') {
    header("Location: index.php");
    exit;
}

// Ambil kelas siswa yang login
$kelas = $_SESSION['kelas'] ?? '';

if ($kelas === '') {
    die("Kelas akun kamu belum terdaftar.");
}

// Query daftar siswa berdasarkan kelas
$sql = "SELECT
            users.id,
            users.username,
            users.role,
            siswa.nama,
            siswa.kelas
        FROM siswa
        INNER JOIN users ON siswa.user_id = users.id
        WHERE siswa.kelas = ?
        AND users.role = 'siswa'
        ORDER BY siswa.nama ASC";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $kelas);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);

include 'navbar.php';
?>
                
<div class="container">
    <div class="row align-items-start">
        <div class="col-2"></div>

        <div class="col-8">
            <br>
            <h3 class="text-center mb-4">Daftar Siswa Kelas <?= htmlspecialchars($kelas); ?></h3>

            <div class="card">

                <div class="card-body">

                    <table class="table table-bordered table-striped datatable">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $no = 1;

                            if (mysqli_num_rows($hasil) > 0) {
                                while ($data = mysqli_fetch_assoc($hasil)) {
                            ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($data['username']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['role']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['kelas']); ?>
                                </td>
                            </tr>

                            <?php
                                }
                            } else {
                            ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada siswa di kelas ini.
                                </td>
                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>
            </div>
        </div>

        <div class="col-2"></div>
    </div>
</div>

<?php
mysqli_stmt_close($stmt);
require_once 'footer.php';
?>
