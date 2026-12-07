<?php
session_start();
require_once 'koneksi.php';

// Cek login dan role guru
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'guru') {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Mengambil ID guru berdasarkan akun yang login
$stmt = mysqli_prepare($koneksi, "
    SELECT id, nama
    FROM guru
    WHERE user_id = ?
");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$guru = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$guru) {
    die("Data guru tidak ditemukan.");
}

$guru_id = (int) $guru['id'];

// Mengambil daftar kelas dan mata pelajaran yang diajar guru
$sql = "SELECT
            mapel.id AS mapel_id,
            mapel.nama_mapel,
            siswa.kelas,
            COUNT(DISTINCT semua_siswa.id) AS jumlah_siswa
        FROM mengajar
        INNER JOIN siswa
            ON mengajar.siswa_id = siswa.id
        INNER JOIN mapel
            ON mengajar.mapel_id = mapel.id
        INNER JOIN siswa AS semua_siswa
            ON semua_siswa.kelas = siswa.kelas
        WHERE mapel.guru_id = ?
        GROUP BY mapel.id, mapel.nama_mapel, siswa.kelas
        ORDER BY siswa.kelas ASC";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $guru_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

require_once 'navbar.php';
?>

<div class="container">
    <div class="row align-items-start">
        <div class="col-2"></div>

        <div class="col-8">
            <br>
            <h3 class="text-center mb-4">Daftar Kelas yang Diajar</h3>

            <div class="card">

                <div class="card-body">

                <table class="table table-bordered table-striped datatable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Jumlah Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        while ($data = mysqli_fetch_assoc($hasil)) {
                        ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($data['kelas']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['nama_mapel']); ?>
                                </td>

                                <td>
                                    <?= (int) $data['jumlah_siswa']; ?> Siswa
                                </td>

                                <td>
                                    <a href="kelola_nilai.php?mapel_id=<?= (int) $data['mapel_id']; ?>&kelas=<?= urlencode($data['kelas']); ?>"
                                       class="btn btn-primary btn-sm">
                                        Lihat
                                    </a>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<?php
mysqli_stmt_close($stmt);
require_once 'footer.php';
?>
