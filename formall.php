<?php 
require_once("navbar.php"); 
?> 

<div class="container mt-5"> 
    <div class="row justify-content-center"> 
        <div class="col-md-8"> 
            <div class="card shadow-sm"> 
                <div class="card-header"> 
                    <b>Form Tambah User</b> 
                </div> 
                <div class="card-body"> 
                    <form action="aksi_tambah_user.php" method="POST"> 
                        <h5>Data Kredensial Akun (Tabel Users)</h5> 
                        <hr> 
                        <div class="mb-3"> 
                            <label class="form-label">Username</label> 
                            <input type="text" name="username" class="form-control" placeholder="Username Akun | Contoh: ujang123" required> 
                        </div> 
                        <div class="mb-3"> 
                            <label class="form-label">Password</label> 
                            <input type="password" name="password" class="form-control" placeholder="Password Akun | Contoh: password123" required> 
                        </div> 
                        <div class="mb-3"> 
                            <label class="form-label">Role</label> 
                            <select name="role" id="role" class="form-control" onchange="cekRole()" required> 
                                <option value="">-- Pilih Role --</option> 
                                <option value="admin">Admin</option> 
                                <option value="guru">Guru</option> 
                                <option value="siswa">Siswa</option> 
                            </select> 
                        </div> 
                        <div id="guru" style="display:none;"> 
                            <h5>Data Guru</h5> 
                            <hr> 
                            <div class="mb-3"> 
                                <label class="form-label">NIP</label>
                                 <input type="text" name="nip" class="form-control" placeholder="Masukkan NIP"> 
                            </div> 
                            <div class="mb-3"> 
                                <label class="form-label">Nama Lengkap</label> 
                                <input type="text" name="nama_guru" class="form-control" placeholder="Masukkan Nama Guru"> 
                            </div> 
                            <div class="mb-3"> 
                                <label class="form-label d-block">
                                    Jenis Kelamin
                                </label> 
                                <div class="form-check form-check-inline"> 
                                    <input class="form-check-input" type="radio" name="jk_guru" value="L"> 
                                    <label class="form-check-label">Laki-laki</label> 
                                </div> 
                                <div class="form-check form-check-inline"> 
                                    <input class="form-check-input" type="radio" name="jk_guru" value="P"> 
                                    <label class="form-check-label">Perempuan</label> 
                                </div> 
                            </div> 
                        </div> 
                        <div id="siswa" style="display:none;"> 
                            <h5>Data Siswa</h5> 
                            <hr> 
                            <div class="mb-3"> 
                                <label class="form-label">NIS</label> 
                                <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS"> 
                            </div> 
                            <div class="mb-3"> 
                                <label class="form-label">Nama Lengkap</label> 
                                <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan Nama Siswa"> 
                            </div> 
                            <div class="mb-3"> 
                                <label class="form-label d-block">
                                    Jenis Kelamin
                                </label> 
                                <div class="form-check form-check-inline"> 
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="L"> 
                                    <label class="form-check-label">Laki-laki</label> 
                                </div> 
                                <div class="form-check form-check-inline"> 
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="P"> 
                                    <label class="form-check-label">Perempuan</label> 
                                </div> 
                            </div> 
                            <div class="mb-3"> 
                                <label class="form-label">Kelas</label> 
                                <input type="text" name="kelas" class="form-control" placeholder="Contoh: X PPLG 4"> 
                            </div> 
                        </div> 
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button> 
                        <a href="tabel.php" class="btn btn-secondary">Kembali</a> 
                    </form> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 

<script> 
function cekRole() {
    var role = document.getElementById("role").value;
    document.getElementById("guru").style.display = "none";
    document.getElementById("siswa").style.display = "none";
    
    if (role == "guru") {
        document.getElementById("guru").style.display = "block";
    }
    if (role == "siswa") {
        document.getElementById("siswa").style.display = "block";
    }
}

</script> 

<?php 
require_once('footer.php'); 
?>