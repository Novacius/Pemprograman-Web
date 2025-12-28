<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penilaian Mahasiswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
<div class="container mt-4 mb-5 px-5">

<?php
$warnaCard = "primary";
$warnaBtn  = "primary";

if (isset($_POST['proses'])) {

    $nama      = $_POST['nama'];
    $nim       = $_POST['nim'];
    $absen     = $_POST['kehadiran'];
    $tugas     = $_POST['tugas'];
    $uts       = $_POST['uts'];
    $uas       = $_POST['uas'];

    // Hitung Nilai Akhir
    $nilaiAkhir =
        ($absen * 0.10) +
        ($tugas * 0.20) +
        ($uts * 0.30) +
        ($uas * 0.40);

    // Grade
    if ($nilaiAkhir >= 85) $grade = "A";
    elseif ($nilaiAkhir >= 70) $grade = "B";
    elseif ($nilaiAkhir >= 55) $grade = "C";
    elseif ($nilaiAkhir >= 40) $grade = "D";
    else $grade = "E";

    // Status Kelulusan
    if (
        $nilaiAkhir >= 60 &&
        $absen >= 70 &&
        $tugas >= 40 &&
        $uts >= 40 &&
        $uas >= 40
    ) {
        $status = "LULUS";
        $warnaCard = "success";
        $warnaBtn = "success";
    } else {
        $status = "TIDAK LULUS";
        $warnaCard = "danger";
        $warnaBtn = "danger";
    }
}
?>

<div class="card shadow-sm border-<?= $warnaCard ?>">
    <div class="card-header bg-<?= $warnaCard ?> text-white text-center">
        <h4 class="mb-0">Form Penilaian Mahasiswa</h4>
    </div>

    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">Masukkan Nama</label>
                <input type="text" name="nama" class="form-control" required
                       value="<?= $_POST['nama'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Masukkan NIM</label>
                <input type="text" name="nim" class="form-control" required
                       value="<?= $_POST['nim'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nilai Kehadiran (10%)</label>
                <input type="number" name="kehadiran" class="form-control" min="0" max="100"
                       placeholder="Untuk Lulus minimal 70%"
                       value="<?= $_POST['kehadiran'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nilai Tugas (20%)</label>
                <input type="number" name="tugas" class="form-control" min="0" max="100"
                       value="<?= $_POST['tugas'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nilai UTS (30%)</label>
                <input type="number" name="uts" class="form-control" min="0" max="100"
                       value="<?= $_POST['uts'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nilai UAS (40%)</label>
                <input type="number" name="uas" class="form-control" min="0" max="100"
                       value="<?= $_POST['uas'] ?? '' ?>" required>
            </div>

            <div class="d-grid">
                <button type="submit" name="proses" class="btn btn-<?= $warnaBtn ?>">
                    Proses
                </button>
            </div>
        </form>

        <?php if (isset($_POST['proses'])) : ?>
<hr>

<div class="card mt-4 border-<?= $warnaCard ?>">
    <div class="card-header bg-<?= $warnaCard ?> text-white fw-bold">
        Hasil Penilaian
    </div>

    <div class="card-body">

        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <strong>Nama:</strong>
                <span class="fw-bold fs-5 ms-2"><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>NIM:</strong>
                <span class="fw-bold fs-5 ms-2"><?= htmlspecialchars($nim, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>

        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item">Nilai Kehadiran: <?= $absen ?>%</li>
            <li class="list-group-item">Nilai Tugas: <?= $tugas ?></li>
            <li class="list-group-item">Nilai UTS: <?= $uts ?></li>
            <li class="list-group-item">Nilai UAS: <?= $uas ?></li>
            <li class="list-group-item">
                <strong>Nilai Akhir: <?= number_format($nilaiAkhir, 2) ?></strong>
            </li>
            <li class="list-group-item">
                <strong>Grade: <?= $grade ?></strong>
            </li>
            <li class="list-group-item">
                <strong>Status:
                    <span class="text-<?= $warnaCard ?>">
                        <?= $status ?>
                    </span>
                </strong>
            </li>
        </ul>

        <div class="d-grid">
            <a href="polosan.php" class="btn btn-<?= $warnaBtn ?>">
                Selesai
            </a>
        </div>

    </div>
</div>
<?php endif; ?>


    </div>
</div>

</div>
</body>
</html>
