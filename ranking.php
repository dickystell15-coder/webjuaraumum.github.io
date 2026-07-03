<?php require 'config.php'; ?>
<?php
// Ambil data hasil beserta nama alternatif, urutkan berdasarkan ranking
$query = "SELECT h.*, a.nama_alternatif
          FROM hasil h
          JOIN alternatif a ON h.id_alternatif = a.id_alternatif
          ORDER BY h.ranking ASC";
$hasil_ranking = mysqli_query($koneksi, $query);
$data_hasil = mysqli_fetch_all($hasil_ranking, MYSQLI_ASSOC);

require 'includes/header.php';
?>

<h3 class="mb-4">Hasil Ranking &amp; Juara Umum</h3>

<?php if (empty($data_hasil)): ?>
    <div class="alert alert-warning">
        Belum ada hasil perhitungan. Silakan buka menu <strong>Perhitungan SAW</strong>
        dan klik tombol <em>"Simpan Hasil & Lihat Ranking"</em> terlebih dahulu.
    </div>
<?php else: ?>

    <!-- JUARA UMUM -->
    <div class="alert alert-success text-center mb-4">
        <h5 class="mb-1">🏆 Juara Umum 🏆</h5>
        <h3 class="mb-0"><?= htmlspecialchars($data_hasil[0]['nama_alternatif']) ?></h3>
        <div>Nilai Preferensi: <strong><?= number_format($data_hasil[0]['nilai_preferensi'], 4) ?></strong></div>
    </div>

    <!-- TABEL RANKING -->
    <div class="card">
        <div class="card-header">Tabel Ranking Semua Alternatif</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Nama Alternatif</th>
                        <th>Nilai Preferensi (V)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_hasil as $row): ?>
                    <tr class="<?= $row['ranking'] == 1 ? 'table-success' : '' ?>">
                        <td><?= $row['ranking'] ?></td>
                        <td class="text-start"><?= htmlspecialchars($row['nama_alternatif']) ?></td>
                        <td><?= number_format($row['nilai_preferensi'], 4) ?></td>
                        <td><?= $row['ranking'] == 1 ? 'Juara Umum' : '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>

<?php require 'includes/footer.php'; ?>
