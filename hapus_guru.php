<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT user_id
            FROM guru
            WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $sql);

    if (!$hasil) {
        die("Error: " . mysqli_error($koneksi));
    }

    $data = mysqli_fetch_assoc($hasil);

    if (!$data) {
        die("Data guru tidak ditemukan");
    }

    $user_id = $data['user_id'];

    $sql_guru = "DELETE FROM guru
                  WHERE id = '$id'";

    $hapus_guru = mysqli_query($koneksi, $sql_guru);

    if (!$hapus_guru) {
        die("Gagal menghapus guru: " . mysqli_error($koneksi));
    }

    $sql_user = "DELETE FROM users
                 WHERE id = '$user_id'";

    $hapus_user = mysqli_query($koneksi, $sql_user);

    if (!$hapus_user) {
        die("Gagal menghapus akun user: " . mysqli_error($koneksi));
    }

    echo "<script>
            alert('Data guru berhasil dihapus');
            window.location='daftar_guru.php';
          </script>";
} else {
    header("Location: daftar_guru.php");
    exit;
}

?>