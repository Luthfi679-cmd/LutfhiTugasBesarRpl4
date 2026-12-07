<?php
session_start();
require_once 'koneksi.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Pastikan hanya guru yang dapat mengakses halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'guru') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'] ?? 0;

// Ambil data guru
$stmt = mysqli_prepare($koneksi, "SELECT id, nama FROM guru WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$data_guru = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data_guru) {
    die("Data guru tidak ditemukan.");
}

$guru_id = $data_guru['id'];

// Ambil mapel dan kelas dari URL
$mapel_id = filter_input(INPUT_GET, 'mapel_id', FILTER_VALIDATE_INT);
$kelas = trim($_GET['kelas'] ?? '');

if (!$mapel_id || $kelas === '') {
    die("Mata pelajaran atau kelas tidak valid.");
}

// Pastikan mapel memang milik guru yang login
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id, nama_mapel, kode_mapel
     FROM mapel
     WHERE id = ? AND guru_id = ?"
);
mysqli_stmt_bind_param($stmt, "ii", $mapel_id, $guru_id);
mysqli_stmt_execute($stmt);
$data_mapel = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data_mapel) {
    die("Mata pelajaran tidak ditemukan atau bukan milik Anda.");
}

$nama_mapel = $data_mapel['nama_mapel'];

// PROSES SIMPAN NILAI
if (isset($_POST['simpan_nilai'])) {
    $siswa_id = filter_input(INPUT_POST, 'siswa_id', FILTER_VALIDATE_INT);
    $nilai_kkm = filter_input(INPUT_POST, 'nilai_kkm', FILTER_VALIDATE_FLOAT);
    $nilai_pengetahuan = filter_input(INPUT_POST, 'nilai_pengetahuan', FILTER_VALIDATE_FLOAT);
    $nilai_keterampilan = filter_input(INPUT_POST, 'nilai_keterampilan', FILTER_VALIDATE_FLOAT);
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (
        !$siswa_id ||
        $nilai_kkm === false ||
        $nilai_pengetahuan === false ||
        $nilai_keterampilan === false ||
        $nilai_kkm < 0 || $nilai_kkm > 100 ||
        $nilai_pengetahuan < 0 || $nilai_pengetahuan > 100 ||
        $nilai_keterampilan < 0 || $nilai_keterampilan > 100
    ) {
        die("Data nilai tidak valid.");
    }

    // Pastikan siswa terdaftar pada mapel dan kelas tersebut
    $stmt = mysqli_prepare(
    $koneksi,
    "SELECT id FROM siswa
     WHERE id = ? AND kelas = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "is", $siswa_id, $kelas);
mysqli_stmt_execute($stmt);

$cek_siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$cek_siswa) {
    die("Siswa tidak ditemukan di kelas tersebut.");
}

    // Nilai Akhir dibulatkan ke bilangan bulat
    $nilai_akhir = round(
        ($nilai_pengetahuan + $nilai_keterampilan) / 2
    );

    // Cek apakah nilai sudah ada
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id FROM nilai_rapor
         WHERE siswa_id = ? AND mapel_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $siswa_id, $mapel_id);
    mysqli_stmt_execute($stmt);
    $nilai_lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($nilai_lama) {
        // Update nilai
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE nilai_rapor
             SET nilai_kkm = ?,
                 nilai_pengetahuan = ?,
                 nilai_keterampilan = ?,
                 keterangan = ?
             WHERE siswa_id = ? AND mapel_id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "dddsii",
            $nilai_kkm,
            $nilai_pengetahuan,
            $nilai_keterampilan,
            $keterangan,
            $siswa_id,
            $mapel_id
        );

        mysqli_stmt_execute($stmt);
        $pesan = "Nilai berhasil diperbarui.";
    } else {
        // Tambah nilai
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO nilai_rapor
             (siswa_id, mapel_id, nilai_kkm, nilai_pengetahuan,
              nilai_keterampilan, keterangan)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iiddds",
            $siswa_id,
            $mapel_id,
            $nilai_kkm,
            $nilai_pengetahuan,
            $nilai_keterampilan,
            $keterangan
        );

        mysqli_stmt_execute($stmt);
        $pesan = "Nilai berhasil ditambahkan.";
    }

    header(
        "Location: kelola_nilai.php?mapel_id=" .
        $mapel_id . "&kelas=" . urlencode($kelas) .
        "&pesan=" . urlencode($pesan)
    );
    exit;
}

// PROSES HAPUS NILAI
if (isset($_POST['hapus_nilai'])) {
    $siswa_id = filter_input(INPUT_POST, 'siswa_id', FILTER_VALIDATE_INT);

    if (!$siswa_id) {
        die("ID siswa tidak valid.");
    }

    // Pastikan siswa termasuk dalam mapel dan kelas guru
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT siswa.id
         FROM mengajar
         INNER JOIN siswa ON mengajar.siswa_id = siswa.id
         INNER JOIN mapel ON mengajar.mapel_id = mapel.id
         WHERE siswa.id = ?
           AND mapel.id = ?
           AND mapel.guru_id = ?
           AND siswa.kelas = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iiis",
        $siswa_id,
        $mapel_id,
        $guru_id,
        $kelas
    );

    mysqli_stmt_execute($stmt);
    $cek_siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$cek_siswa) {
        die("Data siswa tidak valid.");
    }

    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM nilai_rapor
         WHERE siswa_id = ? AND mapel_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $siswa_id, $mapel_id);
    mysqli_stmt_execute($stmt);

    header(
        "Location: kelola_nilai.php?mapel_id=" .
        $mapel_id . "&kelas=" . urlencode($kelas) .
        "&pesan=" . urlencode("Nilai berhasil dihapus.")
    );
    exit;
}

// AMBIL DATA SISWA DAN NILAI
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT
        siswa.id AS siswa_id,
        siswa.nama,
        siswa.kelas,
        nilai_rapor.id AS nilai_id,
        nilai_rapor.nilai_kkm,
        nilai_rapor.nilai_pengetahuan,
        nilai_rapor.nilai_keterampilan,
        nilai_rapor.keterangan
     FROM siswa
     LEFT JOIN nilai_rapor
        ON nilai_rapor.siswa_id = siswa.id
        AND nilai_rapor.mapel_id = ?
     WHERE siswa.kelas = ?
     ORDER BY siswa.nama ASC"
);

mysqli_stmt_bind_param($stmt, "is", $mapel_id, $kelas);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$daftar_siswa = [];

while ($row = mysqli_fetch_assoc($result)) {
    $daftar_siswa[] = $row;
}

require_once 'navbar.php';
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>Kelola Nilai Rapor</h3>
            <p class="text-muted mb-0">
                Kelas: <?= htmlspecialchars($kelas) ?> |
                Mata Pelajaran: <?= htmlspecialchars($nama_mapel) ?>
            </p>
        </div>

        
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_GET['pesan']) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped datatable">
                    <thead class="table">
                        <tr>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Nilai KKM</th>
                            <th>Nilai Pengetahuan</th>
                            <th>Nilai Keterampilan</th>
                            <th>Nilai Akhir</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($daftar_siswa as $siswa): ?>

                            <?php
                            $nilai_akhir = 0;

                            if ($siswa['nilai_id'] !== null) {
                                $nilai_akhir = round(
                                    (
                                        $siswa['nilai_pengetahuan'] +
                                        $siswa['nilai_keterampilan']
                                    ) / 2
                                );
                            }
                            ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($siswa['nama']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($siswa['kelas']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($nama_mapel) ?>
                                </td>

                                <td>
                                    <?= $siswa['nilai_id'] !== null
                                        ? htmlspecialchars($siswa['nilai_kkm'])
                                        : '-' ?>
                                </td>

                                <td>
                                    <?= $siswa['nilai_id'] !== null
                                        ? htmlspecialchars($siswa['nilai_pengetahuan'])
                                        : '-' ?>
                                </td>

                                <td>
                                    <?= $siswa['nilai_id'] !== null
                                        ? htmlspecialchars($siswa['nilai_keterampilan'])
                                        : '-' ?>
                                </td>

                                <td>
                                    <?= $siswa['nilai_id'] !== null
                                        ? $nilai_akhir
                                        : '-' ?>
                                </td>

                                <td>
                                    <?= $siswa['nilai_id'] !== null
                                        ? htmlspecialchars($siswa['keterangan'] ?? '')
                                        : '-' ?>
                                </td>

                                <td>
                                    <?php if ($siswa['nilai_id'] === null): ?>

                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalNilai<?= $siswa['siswa_id'] ?>">
                                            Tambah
                                        </button>

                                    <?php else: ?>

                                        <button
                                            type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalNilai<?= $siswa['siswa_id'] ?>">
                                            Edit
                                        </button>

                                        <form method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus nilai siswa ini?')">

                                            <input type="hidden" name="siswa_id"
                                                value="<?= $siswa['siswa_id'] ?>">

                                            <button
                                                type="submit"
                                                name="hapus_nilai"
                                                class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>

                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- MODAL TAMBAH DAN EDIT NILAI -->
<?php foreach ($daftar_siswa as $siswa): ?>

    <?php
    $sudah_ada = $siswa['nilai_id'] !== null;

    $pengetahuan = $sudah_ada
        ? $siswa['nilai_pengetahuan']
        : '';

    $keterampilan = $sudah_ada
        ? $siswa['nilai_keterampilan']
        : '';

    $kkm = $sudah_ada
        ? $siswa['nilai_kkm']
        : '';

    $nilai_modal = $sudah_ada
        ? round(($pengetahuan + $keterampilan) / 2)
        : '';
    ?>

    <div class="modal fade"
        id="modalNilai<?= $siswa['siswa_id'] ?>"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <form method="POST">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <?= $sudah_ada ? 'Edit Nilai' : 'Tambah Nilai' ?>
                        </h5>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden"
                            name="siswa_id"
                            value="<?= $siswa['siswa_id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($siswa['nama']) ?>"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($siswa['kelas']) ?>"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <input type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($nama_mapel) ?>"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"> KKM</label>
                            <input type="number"
                                name="nilai_kkm"
                                class="form-control"
                                min="0"
                                max="100"
                                step="any"
                                value="<?= htmlspecialchars((string)$kkm) ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"> Pengetahuan</label>
                            <input type="number"
                                name="nilai_pengetahuan"
                                class="form-control nilai-input"
                                min="0"
                                max="100"
                                step="any"
                                value="<?= htmlspecialchars((string)$pengetahuan) ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterampilan</label>
                            <input type="number"
                                name="nilai_keterampilan"
                                class="form-control nilai-input"
                                min="0"
                                max="100"
                                step="any"
                                value="<?= htmlspecialchars((string)$keterampilan) ?>"
                                required>
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea
                                name="keterangan"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan keterangan atau catatan guru"><?= htmlspecialchars($siswa['keterangan'] ?? '') ?></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                            name="simpan_nilai"
                            class="btn btn-primary">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

<?php endforeach; ?>

<script>
// Menghitung Nilai Akhir secara otomatis dan membulatkannya
document.querySelectorAll('.modal').forEach(function(modal) {

    const inputNilai = modal.querySelectorAll('.nilai-input');
    const hasilAkhir = modal.querySelector('.nilai-akhir');

    if (!hasilAkhir || inputNilai.length < 2) {
        return;
    }

    function hitungNilaiAkhir() {
        const pengetahuan = parseFloat(inputNilai[0].value);
        const keterampilan = parseFloat(inputNilai[1].value);

        if (
            inputNilai[0].value === '' ||
            inputNilai[1].value === '' ||
            isNaN(pengetahuan) ||
            isNaN(keterampilan)
        ) {
            hasilAkhir.value = '';
            return;
        }

        hasilAkhir.value = Math.round(
            (pengetahuan + keterampilan) / 2
        );
    }

    inputNilai.forEach(function(input) {
        input.addEventListener('input', hitungNilaiAkhir);
    });

    hitungNilaiAkhir();
});
</script>

<?php require_once 'footer.php'; ?>
