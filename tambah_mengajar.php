<?php
include 'koneksi.php';
include 'navbar.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h3 class="fw-bold mb-4">
                        Tambah Mengajar
                    </h3>

                    <form action="aksi_tambah_mengajar.php" method="POST">

                        <!-- MATA PELAJARAN -->
                        <div class="mb-3">
                            <label class="form-label">
                                Mata Pelajaran
                            </label>

                            <select name="mapel_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Mata Pelajaran --
                                </option>

                                <?php
                                $sql_mapel = "SELECT
                                                mapel.id,
                                                mapel.nama_mapel,
                                                mapel.kode_mapel,
                                                guru.nama AS nama_guru
                                              FROM mapel
                                              LEFT JOIN guru
                                                ON mapel.guru_id = guru.id
                                              ORDER BY mapel.nama_mapel ASC";

                                $hasil_mapel = mysqli_query($koneksi, $sql_mapel);

                                while ($mapel = mysqli_fetch_assoc($hasil_mapel)) {
                                ?>
                                    <option value="<?= $mapel['id']; ?>">
                                        <?= htmlspecialchars($mapel['nama_mapel']); ?>
                                        (<?= htmlspecialchars($mapel['kode_mapel']); ?>)
                                        - <?= htmlspecialchars($mapel['nama_guru'] ?? '-'); ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <!-- KELAS -->
                        <div class="mb-3">
                            <label class="form-label">
                                Kelas
                            </label>

                            <select name="siswa_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Kelas --
                                </option>

                                <?php
                                $sql_kelas = "SELECT MIN(id) AS id, kelas
                                              FROM siswa
                                              GROUP BY kelas
                                              ORDER BY kelas ASC";

                                $hasil_kelas = mysqli_query($koneksi, $sql_kelas);

                                while ($kelas = mysqli_fetch_assoc($hasil_kelas)) {
                                ?>
                                    <option value="<?= $kelas['id']; ?>">
                                        <?= htmlspecialchars($kelas['kelas']); ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit"
                                    name="tambah"
                                    class="btn btn-primary">
                                Tambah
                            </button>

                            <a href="daftar_mengajar.php"
                               class="btn btn-secondary">
                                Kembali
                            </a>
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
