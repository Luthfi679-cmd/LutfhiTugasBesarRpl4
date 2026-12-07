<?php
require_once("navbar.php");
?>

<div class="container">
    <div class="row align-items-start">
        <div class="col-2"></div>
        <div class="col-8">
            <br>
            <div class="card">
                <div class="card-header">
                    <h3>Form Tambah User (Siswa)</h3>
                </div>
                <div class="card-body">
                    <form action="aksi_tambah_user.php" method="POST">
                        <h4>Data Profil User</h4>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">NIS:</label>
                            <input type="text"
                                   name="nis"
                                   class="form-control"
                                   placeholder="Contoh: 1234567890"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap:</label>
                            <input type="text" name="nama_siswa" class="form-control" placeholder="Contoh: Ujang Asep" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas:</label>
                            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI RPL 1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin:</label>
                            <br>
                            <input type="radio" name="jenis_kelamin" value="L" required>
                            <label>Laki-laki</label>
                            &nbsp;&nbsp;
                            <input type="radio" name="jenis_kelamin" value="P" required>
                            <label>Perempuan</label>
                        </div>
                        <hr>
                        <h4>Data Kredensial Akun</h4>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">Username:</label>
                            <input type="text" name="username" class="form-control" placeholder="Contoh: ujang123" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password:</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role:</label>
                            <input type="text" name="role" class="form-control" value="siswa" readonly>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan Data</button>
                        <a href="daftar_user.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-2"></div>
    </div>
</div>

<?php
require_once("footer.php");
?>