<?php
// transaksi_keluar/tambah.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';

$obat = $conn->query("SELECT id_obat, kode_obat, nama_obat, stok, harga_jual FROM obat WHERE stok > 0 ORDER BY nama_obat");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_tr  = 'TK-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $id_obat  = (int)$_POST['id_obat'];
    $jumlah   = (int)$_POST['jumlah'];
    $h_jual   = (float)$_POST['harga_jual'];
    $pembeli  = $conn->real_escape_string(trim($_POST['nama_pembeli']));
    $tgl      = $conn->real_escape_string($_POST['tanggal_keluar']);
    $ket      = $conn->real_escape_string(trim($_POST['keterangan']));

    $stok_row = $conn->query("SELECT stok FROM obat WHERE id_obat=$id_obat")->fetch_assoc();
    if ($jumlah <= 0) {
        $error = 'Jumlah harus lebih dari 0!';
    } elseif ($stok_row['stok'] < $jumlah) {
        $error = "Stok tidak cukup! Stok tersedia: {$stok_row['stok']}";
    } else {
        $sql = "INSERT INTO transaksi_keluar (kode_transaksi,id_obat,jumlah,harga_jual,nama_pembeli,tanggal_keluar,keterangan)
                VALUES ('$kode_tr',$id_obat,$jumlah,$h_jual,'$pembeli','$tgl','$ket')";
        if ($conn->query($sql)) {
            $_SESSION['pesan'] = "Penjualan <strong>$kode_tr</strong> berhasil! Stok otomatis berkurang.";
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
        <h1 class="page-title">Tambah <span>Penjualan</span></h1>
        <div class="page-meta">Harga jual akan terisi otomatis dari data obat yang dipilih.</div>
    </div>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card">
    <div class="card-title">Form Transaksi Stok Keluar / Penjualan</div>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Pilih Obat (stok > 0)</label>
                <select name="id_obat" id="sel_obat" required>
                    <option value="">-- Pilih Obat --</option>
                    <?php while ($o = $obat->fetch_assoc()): ?>
                    <option value="<?= $o['id_obat'] ?>" data-harga="<?= $o['harga_jual'] ?>" data-stok="<?= $o['stok'] ?>">
                        [<?= $o['kode_obat'] ?>] <?= htmlspecialchars($o['nama_obat']) ?> (Stok: <?= $o['stok'] ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga Jual Per Satuan (Rp)</label>
                <input type="number" name="harga_jual" id="inp_harga" min="0" step="100" required placeholder="0">
            </div>
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" min="1" required placeholder="0">
            </div>
            <div class="form-group">
                <label>Nama Pembeli</label>
                <input type="text" name="nama_pembeli" placeholder="Opsional">
            </div>
            <div class="form-group">
                <label>Tanggal Keluar</label>
                <input type="date" name="tanggal_keluar" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Opsional...">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
document.getElementById('sel_obat').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    document.getElementById('inp_harga').value = opt.dataset.harga || '';
});
</script>

<?php require_once '../includes/footer.php'; ?>
