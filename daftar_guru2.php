<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login dan role
if (
    !isset($_SESSION['login']) ||
    $_SESSION['login'] !== true ||
    $_SESSION['role'] !== 'guru'
) {
    header("Location: login.php");
    exit;
}

require_once 'navbar.php';

// Ambil semua data guru dan mata pelajaran
$sql = "SELECT 
            guru.id,
            users.username,
            users.role,
            guru.nama,
            GROUP_CONCAT(
                DISTINCT mapel.nama_mapel
                ORDER BY mapel.nama_mapel
                SEPARATOR ', '
            ) AS mapel
        FROM guru
        INNER JOIN users ON guru.user_id = users.id
        LEFT JOIN mapel ON guru.id = mapel.guru_id
        GROUP BY guru.id, users.username, users.role, guru.nama
        ORDER BY guru.nama ASC";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <h3 class="text-center mb-4">Daftar Guru</h3>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tabel Guru</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped datatable">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Nama</th>
                                    <th>Mapel</th>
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
                                        <td><?= htmlspecialchars($data['username']); ?></td>
                                        <td><?= htmlspecialchars($data['role']); ?></td>
                                        <td><?= htmlspecialchars($data['nama']); ?></td>
                                        <td>
                                            <?= htmlspecialchars($data['mapel'] ?? '-'); ?>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada data guru.
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>