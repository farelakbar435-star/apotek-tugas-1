<?php
// transaksi_keluar/index.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$result = $conn->query("SELECT tk.*, o.nama_obat
    FROM transaksi_keluar tk
    JOIN obat o ON tk.id_obat = o.id_obat
    ORDER BY tk.tanggal_keluar DESC, tk.id_keluar DESC");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Stok <span>Keluar</span></h1>
        <div class="page-meta">Catat penjualan dan stok yang keluar dari apotek.</div>
    </div>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Penjualan</a>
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
                    <th>Pembeli</th>
                    <th>Jumlah</th>
                    <th>Harga Jual</th>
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
                    <td><?= htmlspecialchars($row['nama_pembeli'] ?: '-') ?></td>
                    <td><?= number_format($row['jumlah']) ?></td>
                    <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
                    <td><strong>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></strong></td>
                    <td><?= $row['tanggal_keluar'] ?></td>
                    <td><a href="hapus.php?id=<?= $row['id_keluar'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
