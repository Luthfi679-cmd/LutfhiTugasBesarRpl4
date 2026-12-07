<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM mengajar
            WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $sql);

    if ($hasil) {
        echo "<script>
                alert('Data mengajar berhasil dihapus');
                window.location='daftar_mengajar.php';
              </script>";
    } else {
        echo "Data mengajar gagal dihapus.<br>";
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: daftar_mengajar.php");
    exit;
}
?>