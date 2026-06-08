<?php
// transaksi_masuk/tambah.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';

$obat     = $conn->query("SELECT id_obat, kode_obat, nama_obat FROM obat ORDER BY nama_obat");
$supplier = $conn->query("SELECT * FROM supplier ORDER BY nama_supplier");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_tr = 'TM-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $id_obat = (int)$_POST['id_obat'];
    $id_sup  = (int)$_POST['id_supplier'];
    $jumlah  = (int)$_POST['jumlah'];
    $h_beli  = (float)$_POST['harga_beli'];
    $tgl     = $conn->real_escape_string($_POST['tanggal_masuk']);
    $ket     = $conn->real_escape_string(trim($_POST['keterangan']));

    if ($jumlah <= 0) {
        $error = 'Jumlah harus lebih dari 0!';
    } else {
        $sql = "INSERT INTO transaksi_masuk (kode_transaksi,id_obat,id_supplier,jumlah,harga_beli,tanggal_masuk,keterangan)
                VALUES ('$kode_tr',$id_obat,$id_sup,$jumlah,$h_beli,'$tgl','$ket')";
        if ($conn->query($sql)) {
            $_SESSION['pesan'] = "Transaksi masuk <strong>$kode_tr</strong> berhasil disimpan! Stok otomatis bertambah.";
            header('Location: index.php');
            exit;
        } else {
            $error = 'Gagal: ' . $conn->error;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Tambah <span>Stok Masuk</span></h1>
        <div class="page-meta">Pilih obat, supplier, jumlah, dan harga beli.</div>
    </div>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card">
    <div class="card-title">Form Transaksi Stok Masuk</div>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Pilih Obat</label>
                <select name="id_obat" required>
                    <option value="">-- Pilih Obat --</option>
                    <?php while ($o = $obat->fetch_assoc()): ?>
                    <option value="<?= $o['id_obat'] ?>">[<?= $o['kode_obat'] ?>] <?= htmlspecialchars($o['nama_obat']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Supplier</label>
                <select name="id_supplier" required>
                    <option value="">-- Pilih Supplier --</option>
                    <?php while ($s = $supplier->fetch_assoc()): ?>
                    <option value="<?= $s['id_supplier'] ?>"><?= htmlspecialchars($s['nama_supplier']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" min="1" required placeholder="0">
            </div>
            <div class="form-group">
                <label>Harga Beli Per Satuan (Rp)</label>
                <input type="number" name="harga_beli" min="0" step="100" required placeholder="0">
            </div>
            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Opsional...">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
