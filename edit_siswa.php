<?php
include 'koneksi.php';
include 'navbar.php';

$id = $_GET['id'];

$sql = "SELECT siswa.*, 
               users.username,
               users.password
        FROM siswa LEFT JOIN users ON siswa.user_id = users.id WHERE siswa.id = '$id'";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Error database: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data siswa tidak ditemukan");
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <b>Edit Data Siswa</b>
                </div>
                <div class="card-body">
                    <form action="aksi_edit_siswa.php" method="POST">
                        <input type="hidden" name="id" value="<?= $data['id']; ?>">
                        <h5>Data Siswa</h5>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">
                                NIS
                            </label>
                            <input type="text" name="nis" class="form-control" value="<?= $data['nis']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Nama
                            </label>
                            <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Kelas
                            </label>
                            <input type="text" name="kelas" class="form-control" value="<?= $data['kelas']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">
                                Jenis Kelamin
                            </label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" value="L" <?= ($data['jenis_kelamin'] == 'L') ? 'checked' : ''; ?>>
                                <label class="form-check-label">
                                    Laki-laki
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" value="P" <?= ($data['jenis_kelamin'] == 'P') ? 'checked' : ''; ?>>
                                <label class="form-check-label">
                                    Perempuan
                                </label>
                            </div>
                        </div>
                       <h5 class="mt-4">Data Krendensial Akun</h5>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">
                                Username
                            </label>
                            <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password Baru | Kosongkan jika tidak akan di ubah">
                        </div>
                        <button type="submit" name="update" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                        <a href="daftar_siswa.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once('footer.php');
?>