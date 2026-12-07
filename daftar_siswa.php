<?php
session_start();
include 'koneksi.php';

// Mengecek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Mengambil data siswa dan username
$sql = "SELECT siswa.*, users.username
        FROM siswa
        LEFT JOIN users ON siswa.user_id = users.id
        ORDER BY siswa.id DESC";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Error database: " . mysqli_error($koneksi));
}

include 'navbar.php';
?>

<div class="container mt-4">

    

    <br>

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <h3 class="mb-0">Tabel Siswa</h3>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped datatable">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Username</th>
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
                                            <?= htmlspecialchars($data['nis'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['nama'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['kelas'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <?php
                                            if ($data['jenis_kelamin'] == 'L') {
                                                echo "Laki-laki";
                                            } elseif ($data['jenis_kelamin'] == 'P') {
                                                echo "Perempuan";
                                            } else {
                                                echo "-";
                                            }
                                            ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['username'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <a href="edit_siswa.php?id=<?= $data['id']; ?>"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <a href="hapus_siswa.php?id=<?= $data['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus siswa ini?')">
                                                Hapus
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
    </div>

</div>

<?php
require_once 'footer.php';
?>
