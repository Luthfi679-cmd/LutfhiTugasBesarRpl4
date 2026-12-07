<?php
include 'koneksi.php';
include 'navbar.php';

$sql = "SELECT users.*,
        COALESCE(siswa.nama, guru.nama) AS nama
        FROM users
        LEFT JOIN siswa ON users.id = siswa.user_id
        LEFT JOIN guru ON users.id = guru.user_id
        ORDER BY users.id DESC";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Error database: " . mysqli_error($koneksi));
}

?>

<div class="container">
    <div class="row align-items-start">
        <div class="col-2"></div>
        <div class="col-8">
            <br>
            <div class="card">
                <div class="card-header">
                    <h3>Tabel User</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $no = 1;
                            while ($data = mysqli_fetch_assoc($hasil)) {
                            ?>

                            <tr>
                                <td>
                                    <?= $no++; ?>
                                </td>
                                <td>
                                    <?= $data['username']; ?>
                                </td>
                                <td>
                                    <?= $data['role']; ?>
                                </td>
                                <td>
                                    <?= $data['nama'] ?? '-'; ?>
                                </td>
                                <td>
                                    <a href="edit_user.php?id=<?= $data['id']; ?>&role=<?= urlencode($data['role']); ?>"
                                    class="btn btn-warning btn-sm">Edit</a>
                                    <a href="hapus_user.php?id=<?= $data['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus user ini?')">Hapus</a>
                                </td>
                            </tr>


                            <?php
                            }
                            ?>

                        </tbody>
                    </table>
                    
                </div>
            </div>
        </div>
        <div class="col-2"></div>
    </div>
</div>

<?php
require_once('footer.php');
?>