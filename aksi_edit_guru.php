<?php

require_once 'koneksi.php';

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $username = $_POST['username'];
    $password = $_POST['password'];


    // CARI USER ID DARI DATA GURU
    $sql_cari = "SELECT user_id FROM guru WHERE id = '$id'";
    $hasil_cari = mysqli_query($koneksi, $sql_cari);

    if (!$hasil_cari) {
        die("Error: " . mysqli_error($koneksi));
    }

    $guru = mysqli_fetch_assoc($hasil_cari);

    if (!$guru) {
        die("Data guru tidak ditemukan");
    }

    $user_id = $guru['user_id'];


    // UPDATE DATA GURU
    $sql_guru = "UPDATE guru SET
                    nip = '$nip',
                    nama = '$nama',
                    jenis_kelamin = '$jenis_kelamin'
                 WHERE id = '$id'";

    if (!mysqli_query($koneksi, $sql_guru)) {
        die("Gagal update guru: " . mysqli_error($koneksi));
    }


    // UPDATE DATA USER
    $sql_user = "UPDATE users SET
                    username = '$username',
                    password = '$password'
                 WHERE id = '$user_id'";

    if (!mysqli_query($koneksi, $sql_user)) {
        die("Gagal update user: " . mysqli_error($koneksi));
    }


    // BERHASIL
    echo "<script>
            alert('Data guru berhasil diubah');
            window.location='daftar_guru.php';
          </script>";

    exit;

} else {

    header("Location: daftar_guru.php");
    exit;

}

?>