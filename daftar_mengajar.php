<?php
include 'koneksi.php';
include 'navbar.php';

// Mengambil data mengajar, guru, mapel, dan siswa
$sql = "SELECT
            mengajar.id,
            guru.nama AS nama_guru,
            siswa.kelas,
            mapel.nama_mapel,
            mapel.kode_mapel
        FROM mengajar
        LEFT JOIN siswa
            ON mengajar.siswa_id = siswa.id
        LEFT JOIN mapel
            ON mengajar.mapel_id = mapel.id
        LEFT JOIN guru
            ON mapel.guru_id = guru.id
        ORDER BY mengajar.id DESC";

$query = mysqli_query($koneksi, $sql);
?>

<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-header">
            <h3 class="mb-0">Daftar Mengajar</h3>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped datatable">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Kelas</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Kode Mata Pelajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        while ($data = mysqli_fetch_assoc($query)) {
                        ?>

                        <tr>
                            <td>
                                <?= $no++; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_guru'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['kelas'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_mapel'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['kode_mapel'] ?? '-'); ?>
                            </td>

                            <td>
                                <a href="edit_mengajar.php?id=<?= $data['id']; ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="hapus_mengajar.php?id=<?= $data['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                        <?php } ?>

                        <?php if (mysqli_num_rows($query) == 0) { ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data mengajar.
                            </td>
                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
