<?php require 'config.php'; ?>
<?php
// ==== Proses Simpan Nilai ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alternatif = intval($_POST['id_alternatif']);
    $nilai_kriteria = $_POST['nilai']; // array [id_kriteria => nilai]

    foreach ($nilai_kriteria as $id_kriteria => $nilai) {
        $id_kriteria = intval($id_kriteria);
        $nilai = trim($nilai);

        if ($nilai === '') continue;

        // Simpan atau update nilai (karena ada UNIQUE KEY id_alternatif + id_kriteria)
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO penilaian (id_alternatif, id_kriteria, nilai) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");
        mysqli_stmt_bind_param($stmt, "iid", $id_alternatif, $id_kriteria, $nilai);
        mysqli_stmt_execute($stmt);
    }

    header("Location: penilaian.php");
    exit;
}

// ==== Ambil Data Kriteria & Alternatif ====
$list_kriteria = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
$semua_kriteria = mysqli_fetch_all($list_kriteria, MYSQLI_ASSOC);

$list_alternatif = mysqli_query($koneksi, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");
$semua_alternatif = mysqli_fetch_all($list_alternatif, MYSQLI_ASSOC);

// ==== Ambil Semua Nilai Penilaian, disusun sebagai matriks [id_alternatif][id_kriteria] = nilai ====
$matriks_nilai = [];
$hasil_nilai = mysqli_query($koneksi, "SELECT * FROM penilaian");
while ($row = mysqli_fetch_assoc($hasil_nilai)) {
    $matriks_nilai[$row['id_alternatif']][$row['id_kriteria']] = $row['nilai'];
}

require 'includes/header.php';
?>

<h3 class="mb-4">Data Penilaian</h3>

<?php if (empty($semua_kriteria) || empty($semua_alternatif)): ?>
    <div class="alert alert-warning">
        Silakan lengkapi <strong>Data Kriteria</strong> dan <strong>Data Alternatif</strong> terlebih dahulu
        sebelum melakukan penilaian.
    </div>
<?php else: ?>

    <!-- FORM INPUT NILAI PER ALTERNATIF -->
    <div class="card mb-4">
        <div class="card-header">Input / Ubah Nilai</div>
        <div class="card-body">
            <form method="POST" action="penilaian.php" id="formNilai">
                <div class="mb-3">
                    <label class="form-label">Pilih Alternatif</label>
                    <select name="id_alternatif" id="pilihAlternatif" class="form-select" required onchange="tampilkanNilai()">
                        <option value="">-- Pilih Alternatif --</option>
                        <?php foreach ($semua_alternatif as $alt): ?>
                            <option value="<?= $alt['id_alternatif'] ?>"><?= htmlspecialchars($alt['nama_alternatif']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Jenis</th>
                            <th style="width:200px">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($semua_kriteria as $krit): ?>
                        <tr>
                            <td><?= htmlspecialchars($krit['nama_kriteria']) ?></td>
                            <td><?= $krit['jenis'] ?></td>
                            <td>
                                <input type="number" step="0.01" class="form-control input-nilai"
                                       name="nilai[<?= $krit['id_kriteria'] ?>]"
                                       data-id-kriteria="<?= $krit['id_kriteria'] ?>">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Nilai</button>
            </form>
        </div>
    </div>

    <!-- DATA UNTUK JAVASCRIPT: nilai yang sudah tersimpan -->
    <script>
        const dataNilai = <?= json_encode($matriks_nilai) ?>;

        function tampilkanNilai() {
            const idAlternatif = document.getElementById('pilihAlternatif').value;
            const inputs = document.querySelectorAll('.input-nilai');

            inputs.forEach(function (input) {
                const idKriteria = input.getAttribute('data-id-kriteria');
                if (dataNilai[idAlternatif] && dataNilai[idAlternatif][idKriteria] !== undefined) {
                    input.value = dataNilai[idAlternatif][idKriteria];
                } else {
                    input.value = '';
                }
            });
        }
    </script>

    <!-- TABEL MATRIKS NILAI SEMUA ALTERNATIF -->
    <div class="card">
        <div class="card-header">Tabel Nilai Semua Alternatif</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <?php foreach ($semua_kriteria as $krit): ?>
                            <th><?= htmlspecialchars($krit['nama_kriteria']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semua_alternatif as $alt): ?>
                    <tr>
                        <td><?= htmlspecialchars($alt['nama_alternatif']) ?></td>
                        <?php foreach ($semua_kriteria as $krit): ?>
                            <td class="text-center">
                                <?= isset($matriks_nilai[$alt['id_alternatif']][$krit['id_kriteria']])
                                    ? $matriks_nilai[$alt['id_alternatif']][$krit['id_kriteria']]
                                    : '-' ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>

<?php require 'includes/footer.php'; ?>
