<?php
include 'koneksi.php';
include 'navbar.php';

$id = $_GET['id'];

$sql = "SELECT mengajar.*, 
               mapel.guru_id,
               siswa.kelas
        FROM mengajar
        LEFT JOIN mapel ON mengajar.mapel_id = mapel.id
        LEFT JOIN siswa ON mengajar.siswa_id = siswa.id
        WHERE mengajar.id = '$id'";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Error database: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data mengajar tidak ditemukan");
}

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="fw-bold mb-4">
                        Edit Mengajar
                    </h3>
                    <form action="aksi_edit_mengajar.php" method="POST">
                        <input type="hidden"
                               name="id"
                               value="<?= $data['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Guru
                            </label>
                            <select name="guru_id" class="form-select" required>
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

                                    <option value="<?= $guru['id']; ?>"
                                        <?= ($guru['id'] == $data['guru_id']) ? 'selected' : ''; ?>>
                                        <?= $guru['nama']; ?>
                                    </option>

                                <?php 
                                }
                                 ?>

                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Kelas
                            </label>
                            <select name="kelas" class="form-select" required>
                                <option value="">
                                    -- Pilih Kelas --
                                </option>

                                <?php
                                $sql_kelas = "SELECT DISTINCT kelas
                                              FROM siswa
                                              ORDER BY kelas ASC";
                                $hasil_kelas = mysqli_query(
                                    $koneksi,
                                    $sql_kelas
                                );
                                while ($kelas = mysqli_fetch_assoc($hasil_kelas)) {
                                ?>

                                    <option value="<?= $kelas['kelas']; ?>"
                                        <?= ($kelas['kelas'] == $data['kelas']) ? 'selected' : ''; ?>>
                                        <?= $kelas['kelas']; ?>
                                    </option>

                                <?php 
                                }
                                 ?>

                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="simpan" class="btn btn-primary">
                                Simpan
                            </button>
                            <a href="daftar_mengajar.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>