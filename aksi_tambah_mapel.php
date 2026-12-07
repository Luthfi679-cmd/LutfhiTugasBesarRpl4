<?php
require_once 'koneksi.php';

if (isset($_POST['tambah'])) {

    $kode_mapel = $_POST['kode_mapel'];
    $nama_mapel = $_POST['nama_mapel'];
    $guru_id = $_POST['guru_id'];


    $sql = "INSERT INTO mapel
            (kode_mapel, nama_mapel, guru_id)
            VALUES
            ('$kode_mapel', '$nama_mapel', '$guru_id')";


    $hasil = mysqli_query($koneksi, $sql);


    if ($hasil) {
        echo "<script>
                alert('Data mapel berhasil ditambahkan');
                window.location='daftar_mapel.php';
              </script>";
    } else {
        echo "Data mapel gagal ditambahkan.<br>";
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "<script>
            alert('Tidak boleh langsung mengakses halaman ini');
            window.location='tambah_mapel.php';
          </script>";
}

?>