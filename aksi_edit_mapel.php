<?php
require_once 'koneksi.php';

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $kode_mapel = $_POST['kode_mapel'];
    $nama_mapel = $_POST['nama_mapel'];
    $guru_id = $_POST['guru_id'];


    $sql = "UPDATE mapel SET
            kode_mapel = '$kode_mapel',
            nama_mapel = '$nama_mapel',
            guru_id = '$guru_id'
            WHERE id = '$id'";


    $hasil = mysqli_query($koneksi, $sql);


    if ($hasil) {
        echo "<script>
                alert('Data mapel berhasil diubah');
                window.location='daftar_mapel.php';
              </script>";
    } else {
        echo "Data mapel gagal diubah.<br>";
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: daftar_mapel.php");
    exit;
}

?>