<?php
include 'koneksi.php';
include 'navbar.php';


$sql = "SELECT mapel.*,
               guru.nama AS nama_guru
        FROM mapel
        LEFT JOIN guru
        ON mapel.guru_id = guru.id
        ORDER BY mapel.id DESC";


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
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3>
                        Tabel Mata Pelajaran
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Mapel</th>
                                <th>Nama Mapel</th>
                                <th>Guru Mapel</th>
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
                                        <?= $data['kode_mapel']; ?>
                                    </td>
                                    <td>
                                        <?= $data['nama_mapel']; ?>
                                    </td>
                                    <td>
                                        <?= $data['nama_guru'] ?? '-'; ?>
                                    </td>
                                    <td>
                                        <a href="edit_mapel.php?id=<?= $data['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus_mapel.php?id=<?= $data['id']; ?> "class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus mapel ini?')">Hapus</a>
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