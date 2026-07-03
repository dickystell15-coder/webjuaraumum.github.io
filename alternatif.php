<?php require 'config.php'; ?>
<?php
$mode = 'tambah';
$data_edit = null;

// ==== Proses Simpan (Tambah / Update) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alternatif = trim($_POST['nama_alternatif']);
    $id_alternatif    = isset($_POST['id_alternatif']) ? intval($_POST['id_alternatif']) : 0;

    if ($id_alternatif > 0) {
        $stmt = mysqli_prepare($koneksi, "UPDATE alternatif SET nama_alternatif=? WHERE id_alternatif=?");
        mysqli_stmt_bind_param($stmt, "si", $nama_alternatif, $id_alternatif);
        mysqli_stmt_execute($stmt);
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO alternatif (nama_alternatif) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama_alternatif);
        mysqli_stmt_execute($stmt);
    }

    header("Location: alternatif.php");
    exit;
}

// ==== Proses Hapus ====
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = mysqli_prepare($koneksi, "DELETE FROM alternatif WHERE id_alternatif=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: alternatif.php");
    exit;
}

// ==== Ambil Data untuk Form Edit ====
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM alternatif WHERE id_alternatif=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($result);
    if ($data_edit) {
        $mode = 'edit';
    }
}

// ==== Ambil Semua Data Alternatif ====
$list_alternatif = mysqli_query($koneksi, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");

require 'includes/header.php';
?>

<h3 class="mb-4">Data Alternatif (Peserta)</h3>

<div class="row">
    <!-- FORM TAMBAH / EDIT -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <?= $mode === 'edit' ? 'Ubah Alternatif' : 'Tambah Alternatif' ?>
            </div>
            <div class="card-body">
                <form method="POST" action="alternatif.php">
                    <?php if ($mode === 'edit'): ?>
                        <input type="hidden" name="id_alternatif" value="<?= $data_edit['id_alternatif'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Alternatif / Peserta</label>
                        <input type="text" name="nama_alternatif" class="form-control" required
                               value="<?= $mode === 'edit' ? htmlspecialchars($data_edit['nama_alternatif']) : '' ?>">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <?= $mode === 'edit' ? 'Simpan Perubahan' : 'Tambah' ?>
                    </button>
                    <?php if ($mode === 'edit'): ?>
                        <a href="alternatif.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- TABEL DATA ALTERNATIF -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Alternatif</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alternatif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($list_alternatif)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_alternatif']) ?></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="alternatif.php?edit=<?= $row['id_alternatif'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="alternatif.php?hapus=<?= $row['id_alternatif'] ?>" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
