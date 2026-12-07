<?php
require_once("navbar.php");
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <b>Form Tambah Mata Pelajaran</b>
                </div>
                <div class="card-body">
                    <form action="aksi_tambah_mapel.php" method="POST">
                        <h5>Data Mata Pelajaran</h5>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">
                                Kode Mapel
                            </label>
                            <input type="text" name="kode_mapel" class="form-control" placeholder="Contoh: MP001" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Mapel
                            </label>
                            <input type="text" name="nama_mapel" class="form-control" placeholder="Contoh: Matematika" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Guru 
                            </label>
                            <select name="guru_id" class="form-select" required>
                                <option value="">
                                    -- Pilih Guru --
                                </option>

                                <?php
                                require_once("koneksi.php");
                                $sql = "SELECT id, nip, nama
                                        FROM guru
                                        ORDER BY nama ASC";
                                $hasil = mysqli_query($koneksi, $sql);
                                while ($guru = mysqli_fetch_assoc($hasil)) {
                                ?>

                                    <option value="<?= $guru['id']; ?>">
                                        <?= $guru['nama']; ?>
                                        -
                                        <?= $guru['nip']; ?>
                                    </option>

                                <?php
                                }
                                ?>

                            </select>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary">
                            Simpan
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