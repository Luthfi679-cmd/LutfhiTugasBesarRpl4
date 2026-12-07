<?php
require_once 'koneksi.php';

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $mapel_id = $_POST['mapel_id'];
    $siswa_id = $_POST['siswa_id'];

    $sql = "UPDATE mengajar SET
                mapel_id = '$mapel_id',
                siswa_id = '$siswa_id'
            WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $sql);

    if (!$hasil) {
        die(
            "Data mengajar gagal diubah.<br>" .
            "Error: " . mysqli_error($koneksi)
        );
    }
    echo "<script>
            alert('Data mengajar berhasil diubah');
            window.location='daftar_mengajar.php';
          </script>";
    exit;
} else {
    echo "<script>
            alert('Tidak boleh langsung mengakses halaman ini');
            window.location='daftar_mengajar.php';
          </script>";
    exit;
}

?>