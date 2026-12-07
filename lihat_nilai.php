<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login siswa
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'siswa') {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Mengambil data siswa
$stmt = mysqli_prepare($koneksi, "
    SELECT id, nis, nama, kelas
    FROM siswa
    WHERE user_id = ?
");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}

$siswa_id = (int) $siswa['id'];

// Mengambil data nilai siswa
$stmt = mysqli_prepare($koneksi, "
    SELECT
        mapel.nama_mapel,
        nilai_rapor.nilai_kkm,
        nilai_rapor.nilai_pengetahuan,
        nilai_rapor.nilai_keterampilan,
        nilai_rapor.keterangan,
        (
            nilai_rapor.nilai_pengetahuan +
            nilai_rapor.nilai_keterampilan
        ) / 2 AS rata_rata
    FROM nilai_rapor
    LEFT JOIN mapel ON nilai_rapor.mapel_id = mapel.id
    WHERE nilai_rapor.siswa_id = ?
    ORDER BY mapel.nama_mapel ASC
");

mysqli_stmt_bind_param($stmt, "i", $siswa_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$daftar_nilai = [];
$total_nilai = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $daftar_nilai[] = $row;
    $total_nilai += (float) $row['rata_rata'];
}

mysqli_stmt_close($stmt);

$jumlah_nilai = count($daftar_nilai);

$rata_rata_keseluruhan = $jumlah_nilai > 0
    ? $total_nilai / $jumlah_nilai
    : 0;

require_once 'navbar.php';
?>

<style>
    .nilai-wrapper {
        max-width: 1000px;
        margin: 30px auto;
        padding: 0 15px;
    }

    .nilai-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .nilai-header h2 {
        font-weight: 400;
        color: #333;
        margin-bottom: 10px;
    }

    .nilai-header h5 {
        color: #666;
        margin-bottom: 8px;
    }

    .nilai-header p {
        color: #888;
        margin-bottom: 5px;
    }

    .rata-card {
        width: 190px;
        margin: 20px auto;
        padding: 18px;
        text-align: center;
        background: white;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,.08);
    }

    .rata-card p {
        color: #888;
        margin-bottom: 5px;
    }

    .rata-card h1 {
        font-size: 40px;
        margin: 0;
        color: #222;
    }

    .nilai-table-card {
        background: white;
        border: 1px solid #ddd;
        border-radius: 7px;
        padding: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,.08);
    }

    .nilai-table-card h5 {
        color: #555;
        margin-bottom: 18px;
    }

    .nilai-table-card .table th {
        background: #f8f9fa;
        font-weight: 500;
        vertical-align: middle;
    }

    .nilai-table-card .table td {
        vertical-align: middle;
    }

    @media (max-width: 576px) {
        .nilai-wrapper {
            margin-top: 20px;
        }

        .nilai-table-card {
            padding: 12px;
        }
    }
</style>

<div class="nilai-wrapper">

    <!-- Informasi Siswa -->
    <div class="nilai-header">

        <h2>Nilai Siswa</h2>

        <h5>
            <?= htmlspecialchars($siswa['nama']) ?>
        </h5>

        <p>
            NIS:
            <strong>
                <?= htmlspecialchars($siswa['nis']) ?>
            </strong>
        </p>

        <p>
            Kelas:
            <?= htmlspecialchars($siswa['kelas']) ?>
        </p>

    </div>

    <!-- Rata-rata Nilai -->
    <div class="rata-card">

        <p>Rata-rata Nilai</p>

        <h1>
            <?= number_format($rata_rata_keseluruhan, 2) ?>
        </h1>

    </div>

    <!-- Daftar Nilai -->
    <div class="nilai-table-card">

        <h5>Daftar Nilai</h5>

        <div class="table-responsive">

            <table id="tabelNilai"
                class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>KKM</th>
                        <th>Pengetahuan</th>
                        <th>Keterampilan</th>
                        <th>Rata-rata</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php foreach ($daftar_nilai as $nilai) { ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($nilai['nama_mapel'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($nilai['nilai_kkm']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($nilai['nilai_pengetahuan']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($nilai['nilai_keterampilan']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= number_format((float) $nilai['rata_rata'], 2) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($nilai['keterangan'] ?? '-') ?>
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- DataTables CSS -->
<link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {

    $('#tabelNilai').DataTable({

        pageLength: 10,

        lengthMenu: [10, 25, 50, 100],

        language: {
            emptyTable: "Belum ada nilai yang tersedia.",
            zeroRecords: "Data tidak ditemukan.",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            search: "Cari:",
            info: "Menampilkan halaman _PAGE_ dari _PAGES_",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(difilter dari _MAX_ total data)",

            paginate: {
                previous: "Sebelumnya",
                next: "Selanjutnya"
            }
        }

    });

});
</script>

<?php require_once 'footer.php'; ?>
