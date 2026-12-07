<?php
include 'koneksi.php';
include 'navbar.php';

$id = $_GET['id'];

$sql = "SELECT * FROM mapel WHERE id = '$id'";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Error database: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data mapel tidak ditemukan");
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <b>Edit Data Mapel</b>
                </div>
                <div class="card-body">
                    <form action="aksi_edit_mapel.php" method="POST">
                        <input type="hidden" name="id" value="<?= $data['id']; ?>">
                        <h5>Data Mata Pelajaran</h5>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">
                                Kode Mapel
                            </label>
                            <input type="text" name="kode_mapel" class="form-control" value="<?= $data['kode_mapel']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Mapel
                            </label>
                            <input type="text" name="nama_mapel" class="form-control" value="<?= $data['nama_mapel']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Guru Mapel
                            </label>
                            <select name="guru_id" class="form-control" required>
                                <option value="">
                                    -- Pilih Guru --
                                </option>

                                <?php
                                $sql_guru = "SELECT id, nama
                                             FROM guru
                                             ORDER BY nama ASC";
                                $hasil_guru = mysqli_query(
                                    $koneksi,
                                    $sql_guru
                                );
                                while ($guru = mysqli_fetch_assoc($hasil_guru)) {
                                ?>

                                    <option
                                        value="<?= $guru['id']; ?>"
                                        <?= ($guru['id'] == $data['guru_id']) ? 'selected' : ''; ?>>
                                        <?= $guru['nama']; ?>
                                    </option>

                                <?php
                                }
                                ?>

                            </select>
                        </div>
                        <button type="submit" name="update" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                        <a href="daftar_mapel.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once('footer.php');
?>