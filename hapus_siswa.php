<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT user_id
            FROM siswa
            WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $sql);

    if (!$hasil) {
        die("Error: " . mysqli_error($koneksi));
    }

    $data = mysqli_fetch_assoc($hasil);

    if (!$data) {
        die("Data siswa tidak ditemukan");
    }

    $user_id = $data['user_id'];

    $sql_siswa = "DELETE FROM siswa
                  WHERE id = '$id'";

    $hapus_siswa = mysqli_query($koneksi, $sql_siswa);

    if (!$hapus_siswa) {
        die("Gagal menghapus siswa: " . mysqli_error($koneksi));
    }

    $sql_user = "DELETE FROM users
                 WHERE id = '$user_id'";

    $hapus_user = mysqli_query($koneksi, $sql_user);

    if (!$hapus_user) {
        die("Gagal menghapus akun user: " . mysqli_error($koneksi));
    }

    echo "<script>
            alert('Data siswa berhasil dihapus');
            window.location='daftar_siswa.php';
          </script>";
} else {
    header("Location: daftar_siswa.php");
    exit;
}
?>