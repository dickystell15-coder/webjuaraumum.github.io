<?php require 'config.php'; ?>
<?php
// ==== Ambil Data Kriteria & Alternatif ====
$hasil_kriteria = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
$semua_kriteria = mysqli_fetch_all($hasil_kriteria, MYSQLI_ASSOC);

$hasil_alternatif = mysqli_query($koneksi, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");
$semua_alternatif = mysqli_fetch_all($hasil_alternatif, MYSQLI_ASSOC);

// ==== Ambil Nilai Penilaian sebagai Matriks Keputusan ====
$matriks_x = []; // $matriks_x[id_alternatif][id_kriteria] = nilai
$hasil_nilai = mysqli_query($koneksi, "SELECT * FROM penilaian");
while ($row = mysqli_fetch_assoc($hasil_nilai)) {
    $matriks_x[$row['id_alternatif']][$row['id_kriteria']] = (float) $row['nilai'];
}

$data_lengkap = !empty($semua_kriteria) && !empty($semua_alternatif);

// Pastikan setiap alternatif punya nilai untuk setiap kriteria
if ($data_lengkap) {
    foreach ($semua_alternatif as $alt) {
        foreach ($semua_kriteria as $krit) {
            if (!isset($matriks_x[$alt['id_alternatif']][$krit['id_kriteria']])) {
                $data_lengkap = false;
                break 2;
            }
        }
    }
}

$matriks_normalisasi = [];
$nilai_preferensi = [];

if ($data_lengkap) {
    // ==== Cari Nilai Max dan Min tiap Kolom Kriteria ====
    $nilai_max = [];
    $nilai_min = [];
    foreach ($semua_kriteria as $krit) {
        $kolom = [];
        foreach ($semua_alternatif as $alt) {
            $kolom[] = $matriks_x[$alt['id_alternatif']][$krit['id_kriteria']];
        }
        $nilai_max[$krit['id_kriteria']] = max($kolom);
        $nilai_min[$krit['id_kriteria']] = min($kolom);
    }

    // ==== Proses Normalisasi ====
    foreach ($semua_alternatif as $alt) {
        foreach ($semua_kriteria as $krit) {
            $x = $matriks_x[$alt['id_alternatif']][$krit['id_kriteria']];
            $max = $nilai_max[$krit['id_kriteria']];
            $min = $nilai_min[$krit['id_kriteria']];

            if ($krit['jenis'] === 'Benefit') {
                $r = ($max == 0) ? 0 : $x / $max;
            } else { // Cost
                $r = ($x == 0) ? 0 : $min / $x;
            }
            $matriks_normalisasi[$alt['id_alternatif']][$krit['id_kriteria']] = $r;
        }
    }

    // ==== Hitung Nilai Preferensi (V) ====
    foreach ($semua_alternatif as $alt) {
        $v = 0;
        foreach ($semua_kriteria as $krit) {
            $r = $matriks_normalisasi[$alt['id_alternatif']][$krit['id_kriteria']];
            $v += $r * (float) $krit['bobot'];
        }
        $nilai_preferensi[$alt['id_alternatif']] = $v;
    }
}

// ==== Simpan Hasil ke Tabel `hasil` ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_hasil']) && $data_lengkap) {
    // Urutkan nilai preferensi dari terbesar ke terkecil untuk menentukan ranking
    arsort($nilai_preferensi);

    mysqli_query($koneksi, "DELETE FROM hasil");

    $ranking = 1;
    foreach ($nilai_preferensi as $id_alternatif => $v) {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO hasil (id_alternatif, nilai_preferensi, ranking) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "idi", $id_alternatif, $v, $ranking);
        mysqli_stmt_execute($stmt);
        $ranking++;
    }

    header("Location: ranking.php");
    exit;
}

require 'includes/header.php';
?>

<h3 class="mb-4">Perhitungan Metode SAW</h3>

<?php if (!$data_lengkap): ?>
    <div class="alert alert-warning">
        Data belum lengkap. Pastikan <strong>Data Kriteria</strong>, <strong>Data Alternatif</strong>,
        dan <strong>Data Penilaian</strong> (nilai untuk setiap alternatif pada setiap kriteria) sudah diisi semua.
    </div>
<?php else: ?>

    <!-- 1. MATRIKS KEPUTUSAN -->
    <div class="card mb-4">
        <div class="card-header">1. Matriks Keputusan (X)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center">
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
                        <td class="text-start"><?= htmlspecialchars($alt['nama_alternatif']) ?></td>
                        <?php foreach ($semua_kriteria as $krit): ?>
                            <td><?= $matriks_x[$alt['id_alternatif']][$krit['id_kriteria']] ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. MATRIKS NORMALISASI -->
    <div class="card mb-4">
        <div class="card-header">2. Matriks Ternormalisasi (R)</div>
        <div class="card-body table-responsive">
            <p class="text-muted mb-2">
                Benefit: r = x / max(x) &nbsp;|&nbsp; Cost: r = min(x) / x
            </p>
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <?php foreach ($semua_kriteria as $krit): ?>
                            <th><?= htmlspecialchars($krit['nama_kriteria']) ?> (<?= $krit['jenis'] ?>)</th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semua_alternatif as $alt): ?>
                    <tr>
                        <td class="text-start"><?= htmlspecialchars($alt['nama_alternatif']) ?></td>
                        <?php foreach ($semua_kriteria as $krit): ?>
                            <td><?= number_format($matriks_normalisasi[$alt['id_alternatif']][$krit['id_kriteria']], 4) ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. NILAI PREFERENSI -->
    <div class="card mb-4">
        <div class="card-header">3. Nilai Preferensi (V)</div>
        <div class="card-body table-responsive">
            <p class="text-muted mb-2">V = &sum; (r &times; bobot kriteria)</p>
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <th>Nilai Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semua_alternatif as $alt): ?>
                    <tr>
                        <td class="text-start"><?= htmlspecialchars($alt['nama_alternatif']) ?></td>
                        <td><?= number_format($nilai_preferensi[$alt['id_alternatif']], 4) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <form method="POST" action="perhitungan.php">
        <button type="submit" name="simpan_hasil" class="btn btn-success">
            Simpan Hasil &amp; Lihat Ranking
        </button>
    </form>

<?php endif; ?>

<?php require 'includes/footer.php'; ?>
