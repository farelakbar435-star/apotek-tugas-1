<?php
// obat/edit.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$obat = $conn->query("SELECT * FROM obat WHERE id_obat=$id")->fetch_assoc();
if (!$obat) {
    header('Location: index.php');
    exit;
}

$kategori = $conn->query("SELECT * FROM kategori_obat ORDER BY nama_kategori");
$supplier = $conn->query("SELECT * FROM supplier ORDER BY nama_supplier");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode    = $conn->real_escape_string(trim($_POST['kode_obat']));
    $nama    = $conn->real_escape_string(trim($_POST['nama_obat']));
    $id_kat  = (int)$_POST['id_kategori'];
    $id_sup  = (int)$_POST['id_supplier'];
    $satuan  = $conn->real_escape_string($_POST['satuan']);
    $h_beli  = (float)$_POST['harga_beli'];
    $h_jual  = (float)$_POST['harga_jual'];
    $stok    = (int)$_POST['stok'];
    $stok_min= (int)$_POST['stok_minimum'];
    $tgl_exp = $conn->real_escape_string($_POST['tanggal_kadaluarsa']);
    $desk    = $conn->real_escape_string(trim($_POST['deskripsi']));

    $sql = "UPDATE obat SET kode_obat='$kode',nama_obat='$nama',id_kategori=$id_kat,
            id_supplier=$id_sup,satuan='$satuan',harga_beli=$h_beli,harga_jual=$h_jual,
            stok=$stok,stok_minimum=$stok_min,tanggal_kadaluarsa='$tgl_exp',deskripsi='$desk'
            WHERE id_obat=$id";
    if ($conn->query($sql)) {
        $_SESSION['pesan'] = "Data obat <strong>$nama</strong> berhasil diperbarui!";
        header('Location: index.php');
        exit;
    } else {
        $error = 'Gagal memperbarui: ' . $conn->error;
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit <span>Obat</span></h1>
        <div class="page-meta"><?= htmlspecialchars($obat['nama_obat']) ?></div>
    </div>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card">
    <div class="card-title">Form Edit Data Obat</div>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Kode Obat *</label>
                <input type="text" name="kode_obat" value="<?= htmlspecialchars($obat['kode_obat']) ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Obat *</label>
                <input type="text" name="nama_obat" value="<?= htmlspecialchars($obat['nama_obat']) ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <?php while ($k = $kategori->fetch_assoc()): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= $obat['id_kategori'] == $k['id_kategori'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Supplier</label>
                <select name="id_supplier" required>
                    <?php while ($s = $supplier->fetch_assoc()): ?>
                    <option value="<?= $s['id_supplier'] ?>" <?= $obat['id_supplier'] == $s['id_supplier'] ? 'selected' : '' ?>><?= htmlspecialchars($s['nama_supplier']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Satuan</label>
                <select name="satuan">
                    <?php foreach (['Tablet','Kapsul','Botol','Sachet','Ampul','Tube','Strip'] as $s): ?>
                    <option value="<?= $s ?>" <?= $obat['satuan'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" value="<?= $obat['harga_beli'] ?>" required>
            </div>
            <div class="form-group">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" value="<?= $obat['harga_jual'] ?>" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" value="<?= $obat['stok'] ?>" required>
            </div>
            <div class="form-group">
                <label>Stok Minimum</label>
                <input type="number" name="stok_minimum" value="<?= $obat['stok_minimum'] ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" value="<?= $obat['tanggal_kadaluarsa'] ?>">
            </div>
            <div class="form-group" style="grid-column:1/-1">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"><?= htmlspecialchars($obat['deskripsi']) ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
