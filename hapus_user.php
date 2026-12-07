<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM siswa
                  WHERE user_id = '$id'";

    mysqli_query($koneksi, $sql);

    $sql = "DELETE FROM guru
                 WHERE user_id = '$id'";

    mysqli_query($koneksi, $sql);

    $sql = "DELETE FROM users
                 WHERE id = '$id'";

    $hasil = mysqli_query($koneksi, $sql);


    if ($hasil) {
        echo "<script>
                alert('User berhasil dihapus');
                window.location='daftar_user.php';
              </script>";
    } else {
        echo "User gagal dihapus.<br>";
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: daftar_user.php");
    exit;
}

?>