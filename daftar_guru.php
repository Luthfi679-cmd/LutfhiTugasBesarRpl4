<?php
require_once 'koneksi.php';
require_once 'navbar.php';

$sql = "SELECT
            guru.id,
            guru.nip,
            guru.nama,
            guru.jenis_kelamin,
            users.username
        FROM guru
        LEFT JOIN users ON guru.user_id = users.id
        ORDER BY guru.id DESC";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Error database: " . mysqli_error($koneksi));
}

function aman($nilai) {
    return htmlspecialchars(
        (string) ($nilai ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<div class="container mt-4 mb-5">

    <div class="card">
        <div class="card-header">
            <h3 class="mb-0">Tabel Guru</h3>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-striped datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Username</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($hasil) > 0) : ?>
                            <?php $no = 1; ?>

                            <?php while ($data = mysqli_fetch_assoc($hasil)) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= aman($data['nip']); ?></td>
                                    <td><?= aman($data['nama']); ?></td>
                                    <td>
                                        <?= ($data['jenis_kelamin'] ?? '') === 'L'
                                            ? 'Laki-laki'
                                            : (($data['jenis_kelamin'] ?? '') === 'P'
                                                ? 'Perempuan'
                                                : '-'); ?>
                                    </td>
                                    <td><?= aman($data['username']); ?></td>
                                    <td>
                                        <a href="edit_user.php?id=<?= (int) $data['id']; ?>&role=guru"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <a href="hapus_user.php?id=<?= (int) $data['id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus guru ini?');">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>

                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data guru.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>

<?php require_once 'footer.php'; ?>