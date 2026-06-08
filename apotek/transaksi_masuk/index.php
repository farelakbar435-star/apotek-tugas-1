<?php
// transaksi_masuk/index.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$result = $conn->query("SELECT tm.*, o.nama_obat, s.nama_supplier
    FROM transaksi_masuk tm
    JOIN obat o ON tm.id_obat = o.id_obat
    JOIN supplier s ON tm.id_supplier = s.id_supplier
    ORDER BY tm.tanggal_masuk DESC, tm.id_masuk DESC");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Stok <span>Masuk</span></h1>
        <div class="page-meta">Catat pembelian dan penambahan stok dari supplier.</div>
    </div>
    <a href="tambah.php" class="btn btn-success">+ Tambah Transaksi</a>
</div>

<?php if ($pesan): ?><div class="alert alert-success"><?= $pesan ?></div><?php endif; ?>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Obat</th>
                    <th>Supplier</th>
                    <th>Jumlah</th>
                    <th>Harga Beli</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><code><?= $row['kode_transaksi'] ?></code></td>
                    <td><strong><?= htmlspecialchars($row['nama_obat']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_supplier']) ?></td>
                    <td><?= number_format($row['jumlah']) ?></td>
                    <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                    <td><strong>Rp <?= number_format($row['jumlah'] * $row['harga_beli'], 0, ',', '.') ?></strong></td>
                    <td><?= $row['tanggal_masuk'] ?></td>
                    <td><a href="hapus.php?id=<?= $row['id_masuk'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
