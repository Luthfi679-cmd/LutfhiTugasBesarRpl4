
<?php
require_once 'koneksi.php';

if (isset($_POST['tambah'])) {

    $mapel_id = (int) ($_POST['mapel_id'] ?? 0);
    $siswa_id = (int) ($_POST['siswa_id'] ?? 0);

    if ($mapel_id <= 0 || $siswa_id <= 0) {
        echo "<script>
                alert('Mata pelajaran dan siswa harus dipilih!');
                window.history.back();
              </script>";
        exit;
    }

    $sql = "INSERT INTO mengajar (mapel_id, siswa_id)
            VALUES (?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $mapel_id, $siswa_id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Data mengajar berhasil ditambahkan');
                window.location='daftar_mengajar.php';
              </script>";
    } else {
        echo "Data mengajar gagal ditambahkan.<br>";
        echo "Error: " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($stmt);

} else {
    header("Location: daftar_mengajar.php");
    exit;
}
?>
