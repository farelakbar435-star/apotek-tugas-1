<?php
// obat/tambah.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';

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

    if (!$kode || !$nama) {
        $error = 'Kode obat dan nama obat wajib diisi!';
    } else {
        $sql = "INSERT INTO obat (kode_obat,nama_obat,id_kategori,id_supplier,satuan,harga_beli,harga_jual,stok,stok_minimum,tanggal_kadaluarsa,deskripsi)
                VALUES ('$kode','$nama',$id_kat,$id_sup,'$satuan',$h_beli,$h_jual,$stok,$stok_min,'$tgl_exp','$desk')";
        if ($conn->query($sql)) {
            $_SESSION['pesan'] = "Obat <strong>$nama</strong> berhasil ditambahkan!";
            header('Location: index.php');
            exit;
        } else {
            $error = 'Gagal menyimpan: ' . $conn->error;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Tambah <span>Obat</span></h1>
        <div class="page-meta">Lengkapi identitas, harga, stok, dan tanggal kadaluarsa.</div>
    </div>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card">
    <div class="card-title">Form Tambah Data Obat</div>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Kode Obat *</label>
                <input type="text" name="kode_obat" placeholder="OBT-XXX" value="<?= htmlspecialchars($_POST['kode_obat'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Obat *</label>
                <input type="text" name="nama_obat" placeholder="Nama lengkap obat" value="<?= htmlspecialchars($_POST['nama_obat'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php $kategori->data_seek(0); while ($k = $kategori->fetch_assoc()): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= ($_POST['id_kategori'] ?? '') == $k['id_kategori'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Supplier</label>
                <select name="id_supplier" required>
                    <option value="">-- Pilih Supplier --</option>
                    <?php $supplier->data_seek(0); while ($s = $supplier->fetch_assoc()): ?>
                    <option value="<?= $s['id_supplier'] ?>" <?= ($_POST['id_supplier'] ?? '') == $s['id_supplier'] ? 'selected' : '' ?>><?= htmlspecialchars($s['nama_supplier']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Satuan</label>
                <select name="satuan" required>
                    <?php foreach (['Tablet','Kapsul','Botol','Sachet','Ampul','Tube','Strip'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($_POST['satuan'] ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" min="0" step="100" value="<?= $_POST['harga_beli'] ?? 0 ?>" required>
            </div>
            <div class="form-group">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" min="0" step="100" value="<?= $_POST['harga_jual'] ?? 0 ?>" required>
            </div>
            <div class="form-group">
                <label>Stok Awal</label>
                <input type="number" name="stok" min="0" value="<?= $_POST['stok'] ?? 0 ?>" required>
            </div>
            <div class="form-group">
                <label>Stok Minimum</label>
                <input type="number" name="stok_minimum" min="0" value="<?= $_POST['stok_minimum'] ?? 10 ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" value="<?= $_POST['tanggal_kadaluarsa'] ?? '' ?>">
            </div>
            <div class="form-group" style="grid-column:1/-1">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Keterangan tambahan obat..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
