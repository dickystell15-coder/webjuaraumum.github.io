<?php require 'config.php'; ?>
<?php
$mode = 'tambah';
$data_edit = null;

// ==== Proses Simpan (Tambah / Update) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kriteria = trim($_POST['nama_kriteria']);
    $bobot         = trim($_POST['bobot']);
    $jenis         = $_POST['jenis'];
    $id_kriteria   = isset($_POST['id_kriteria']) ? intval($_POST['id_kriteria']) : 0;

    if ($id_kriteria > 0) {
        // Update data
        $stmt = mysqli_prepare($koneksi,
            "UPDATE kriteria SET nama_kriteria=?, bobot=?, jenis=? WHERE id_kriteria=?");
        mysqli_stmt_bind_param($stmt, "sdsi", $nama_kriteria, $bobot, $jenis, $id_kriteria);
        mysqli_stmt_execute($stmt);
    } else {
        // Tambah data baru
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO kriteria (nama_kriteria, bobot, jenis) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sds", $nama_kriteria, $bobot, $jenis);
        mysqli_stmt_execute($stmt);
    }

    header("Location: kriteria.php");
    exit;
}

// ==== Proses Hapus ====
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = mysqli_prepare($koneksi, "DELETE FROM kriteria WHERE id_kriteria=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: kriteria.php");
    exit;
}

// ==== Ambil Data untuk Form Edit ====
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM kriteria WHERE id_kriteria=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($result);
    if ($data_edit) {
        $mode = 'edit';
    }
}

// ==== Ambil Semua Data Kriteria ====
$list_kriteria = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");

// Total bobot (untuk info validasi, idealnya total bobot = 1)
$total_bobot = 0;
$cek_total = mysqli_query($koneksi, "SELECT SUM(bobot) AS total FROM kriteria");
if ($row_total = mysqli_fetch_assoc($cek_total)) {
    $total_bobot = $row_total['total'] ? $row_total['total'] : 0;
}

require 'includes/header.php';
?>

<h3 class="mb-4">Data Kriteria</h3>

<div class="row">
    <!-- FORM TAMBAH / EDIT -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <?= $mode === 'edit' ? 'Ubah Kriteria' : 'Tambah Kriteria' ?>
            </div>
            <div class="card-body">
                <form method="POST" action="kriteria.php">
                    <?php if ($mode === 'edit'): ?>
                        <input type="hidden" name="id_kriteria" value="<?= $data_edit['id_kriteria'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" class="form-control" required
                               value="<?= $mode === 'edit' ? htmlspecialchars($data_edit['nama_kriteria']) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bobot (0 - 1)</label>
                        <input type="number" step="0.01" min="0" max="1" name="bobot" class="form-control" required
                               value="<?= $mode === 'edit' ? $data_edit['bobot'] : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kriteria</label>
                        <select name="jenis" class="form-select" required>
                            <option value="Benefit" <?= ($mode === 'edit' && $data_edit['jenis'] === 'Benefit') ? 'selected' : '' ?>>Benefit</option>
                            <option value="Cost" <?= ($mode === 'edit' && $data_edit['jenis'] === 'Cost') ? 'selected' : '' ?>>Cost</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <?= $mode === 'edit' ? 'Simpan Perubahan' : 'Tambah' ?>
                    </button>
                    <?php if ($mode === 'edit'): ?>
                        <a href="kriteria.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- TABEL DATA KRITERIA -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Kriteria</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kriteria</th>
                            <th>Bobot</th>
                            <th>Jenis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($list_kriteria)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_kriteria']) ?></td>
                            <td><?= $row['bobot'] ?></td>
                            <td><?= $row['jenis'] ?></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="kriteria.php?edit=<?= $row['id_kriteria'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="kriteria.php?hapus=<?= $row['id_kriteria'] ?>" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <p class="mb-0">
                    Total Bobot Saat Ini: <strong><?= number_format($total_bobot, 2) ?></strong>
                    <?php if (round($total_bobot, 2) != 1): ?>
                        <span class="text-danger">(Idealnya total bobot semua kriteria = 1)</span>
                    <?php else: ?>
                        <span class="text-success">(Sudah sesuai)</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
