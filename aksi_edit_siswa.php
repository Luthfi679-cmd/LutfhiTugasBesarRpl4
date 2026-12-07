<?php
require_once 'koneksi.php';

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql_cari = "SELECT user_id
                 FROM siswa
                 WHERE id = '$id'";

    $hasil_cari = mysqli_query($koneksi, $sql_cari);

    if (!$hasil_cari) {
        die("Error mencari siswa: " . mysqli_error($koneksi));
    }

    $data = mysqli_fetch_assoc($hasil_cari);

    if (!$data) {
        die("Data siswa tidak ditemukan");
    }

    $user_id = $data['user_id'];

    $sql_siswa = "UPDATE siswa SET
                  nis = '$nis',
                  nama = '$nama',
                  kelas = '$kelas',
                  jenis_kelamin = '$jenis_kelamin'
                  WHERE id = '$id'";

    $hasil_siswa = mysqli_query($koneksi, $sql_siswa);

    if (!$hasil_siswa) {
        die("Data siswa gagal diubah: " . mysqli_error($koneksi));
    }

    $sql_user = "UPDATE users SET
                 username = '$username',
                 password = '$password'
                 WHERE id = '$user_id'";

    $hasil_user = mysqli_query($koneksi, $sql_user);

    if (!$hasil_user) {
        die("Data akun gagal diubah: " . mysqli_error($koneksi));
    }
    echo "<script>
            alert('Data siswa berhasil diubah');
            window.location='daftar_siswa.php';
          </script>";
} else {
    header("Location: daftar_siswa.php");
    exit;
}

?>